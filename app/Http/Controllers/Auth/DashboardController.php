<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deal;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Période courante
        $now          = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfWeek  = $now->copy()->startOfWeek();
        $endOfWeek    = $now->copy()->endOfWeek();
        $today        = $now->copy()->startOfDay();

        /*
        |--------------------------------------------------------------------------
        | CLIENTS
        |--------------------------------------------------------------------------
        */
        $clientsQuery = Client::where('user_id', $userId);

        $clientsCount        = $clientsQuery->count();
        $newClientsThisMonth = (clone $clientsQuery)
            ->where('created_at', '>=', $startOfMonth)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DEALS / PIPELINE
        |--------------------------------------------------------------------------
        */
        $dealsQuery = Deal::where('user_id', $userId);

        $dealsCount = $dealsQuery->count();

        // Somme des deals ouverts (pipeline)
        $openDealsAmount = (clone $dealsQuery)
            ->where('status', 'open')
            ->sum('amount');

        // Deals gagnés ce mois-ci (status = closed + closed_at dans le mois)
        $wonDealsThisMonthQuery = (clone $dealsQuery)
            ->where('status', 'closed')
            ->whereNotNull('closed_at')
            ->whereBetween('closed_at', [$startOfMonth, $now]);

        $wonDealsAmountThisMonth = $wonDealsThisMonthQuery->sum('amount');
        $wonDealsCountThisMonth  = $wonDealsThisMonthQuery->count();

        // Taux de conversion global
        $totalDealsForRate = $dealsQuery->count();
        $wonDealsTotal     = (clone $dealsQuery)
            ->where('status', 'closed')
            ->count();

        $conversionRate = $totalDealsForRate > 0
            ? round(($wonDealsTotal / $totalDealsForRate) * 100)
            : 0;

        // Répartition par étape (en valeur €) -> mappée sur tes labels français
        // On suppose en BDD : lead, qualified, proposal, negotiation, closing
        $openDealsByStage = (clone $dealsQuery)
            ->where('status', 'open')
            ->select('stage', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('stage')
            ->pluck('total_amount', 'stage'); // [stage => somme]

        $stageBuckets = [
            'nouveau'    => ['lead'],
            'interesse'  => ['qualified'],
            'devis'      => ['proposal'],
            'discussion' => ['negotiation'],
            'cloture'    => ['closing'],
        ];

        $stageTotals = [
            'nouveau'    => 0,
            'interesse'  => 0,
            'devis'      => 0,
            'discussion' => 0,
            'cloture'    => 0,
        ];

        foreach ($stageBuckets as $bucketKey => $stages) {
            foreach ($stages as $stage) {
                if (isset($openDealsByStage[$stage])) {
                    $stageTotals[$bucketKey] += $openDealsByStage[$stage];
                }
            }
        }

        $totalPipelineForPercent = array_sum($stageTotals);
        $stagePercentages        = [];

        foreach ($stageTotals as $key => $value) {
            $stagePercentages[$key] = $totalPipelineForPercent > 0
                ? round(($value / $totalPipelineForPercent) * 100)
                : 0;
        }

        // Deals récents (liste courte)
        $stageLabels = [
            'lead'        => 'Nouveau contact',
            'qualified'   => 'Intéressé',
            'proposal'    => 'Devis envoyé',
            'negotiation' => 'En discussion',
            'closing'     => 'En clôture',
            'closed'      => 'Terminé',
        ];

        $recentDeals = (clone $dealsQuery)
            ->with('client')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get()
            ->map(function (Deal $deal) use ($stageLabels) {
                $stage = $deal->stage ?? 'lead';

                return [
                    'title'       => $deal->title,
                    'client_name' => optional($deal->client)->name ?? 'Sans client',
                    'stage_label' => $stageLabels[$stage] ?? ucfirst($stage),
                    'amount'      => $deal->amount,
                    'date'        => optional($deal->updated_at)->format('d/m/Y'),
                ];
            })
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | TÂCHES / PRODUCTIVITÉ
        |--------------------------------------------------------------------------
        */
        $tasksBaseQuery = Task::where('user_id', $userId);

        $tasksTodayCount = (clone $tasksBaseQuery)
            ->whereDate('due_at', $today->toDateString())
            ->count();

        $tasksWeekCount = (clone $tasksBaseQuery)
            ->whereBetween('due_at', [$startOfWeek, $endOfWeek])
            ->count();

        $tasksDoneCount = (clone $tasksBaseQuery)
            ->where('status', 'done')
            ->count();

        $overdueTasksCount = (clone $tasksBaseQuery)
            ->where('status', 'pending')
            ->whereNotNull('due_at')
            ->where('due_at', '<', $now)
            ->count();

        $totalTasks   = $tasksBaseQuery->count();
        $pendingTasks = (clone $tasksBaseQuery)
            ->where('status', 'pending')
            ->count();

        $tasksPendingPercentage = $totalTasks > 0
            ? round(($pendingTasks / $totalTasks) * 100)
            : 0;

        // Prochaines actions (tâches à venir / en retard, limitées)
        $nextTasks = Task::where('user_id', $userId)
            ->where('status', 'pending')
            ->orderBy('due_at')
            ->limit(5)
            ->with('client')
            ->get()
            ->map(function (Task $task) use ($now) {
                $isOverdue = $task->due_at && $task->due_at->lt($now);

                return [
                    'title'       => $task->title,
                    'client_name' => optional($task->client)->name ?? 'Sans client',
                    'status'      => $task->status,
                    'overdue'     => $isOverdue,
                    'due_at'      => $task->due_at
                        ? $task->due_at->format('d/m/Y H:i')
                        : 'Non définie',
                ];
            })
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | ACTIVITÉ RÉCENTE (mix clients / deals / tâches)
        |--------------------------------------------------------------------------
        */
        $recentClients = Client::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function (Client $client) {
                return [
                    'type'        => 'client',
                    'label'       => 'Nouveau client : ' . $client->name,
                    'description' => $client->company ? $client->company : ($client->email ?? ''),
                    'date'        => optional($client->created_at)->format('d/m/Y H:i'),
                    'timestamp'   => optional($client->created_at)->timestamp ?? 0,
                ];
            });

        $recentDealsActivities = Deal::where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->limit(5)
            ->with('client')
            ->get()
            ->map(function (Deal $deal) use ($stageLabels) {
                $stage = $deal->stage ?? 'lead';

                return [
                    'type'        => 'deal',
                    'label'       => 'Deal : ' . $deal->title,
                    'description' => (optional($deal->client)->name ? optional($deal->client)->name . ' · ' : '')
                        . ($stageLabels[$stage] ?? ucfirst($stage)),
                    'date'        => optional($deal->updated_at)->format('d/m/Y H:i'),
                    'timestamp'   => optional($deal->updated_at)->timestamp ?? 0,
                ];
            });

        $recentTasksActivities = Task::where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->limit(5)
            ->with('client')
            ->get()
            ->map(function (Task $task) {
                $statusLabel = $task->status === 'done' ? 'Terminée' : 'En cours';

                return [
                    'type'        => 'task',
                    'label'       => 'Tâche : ' . $task->title,
                    'description' => ($task->client ? $task->client->name . ' · ' : '') . $statusLabel,
                    'date'        => optional($task->updated_at)->format('d/m/Y H:i'),
                    'timestamp'   => optional($task->updated_at)->timestamp ?? 0,
                ];
            });

        $recentActivities = $recentClients
            ->merge($recentDealsActivities)
            ->merge($recentTasksActivities)
            ->sortByDesc('timestamp')
            ->take(10)
            ->map(function ($item) {
                unset($item['timestamp']);
                return $item;
            })
            ->values()
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Rendu de la vue
        |--------------------------------------------------------------------------
        */
        return view('dashboard', [
            'clientsCount'            => $clientsCount,
            'newClientsThisMonth'     => $newClientsThisMonth,

            'openDealsAmount'         => $openDealsAmount,
            'dealsCount'              => $dealsCount,
            'wonDealsAmountThisMonth' => $wonDealsAmountThisMonth,
            'wonDealsCountThisMonth'  => $wonDealsCountThisMonth,
            'conversionRate'          => $conversionRate,

            'stagePercentages'        => $stagePercentages,
            'recentDeals'             => $recentDeals,

            'tasksTodayCount'         => $tasksTodayCount,
            'tasksWeekCount'          => $tasksWeekCount,
            'tasksDoneCount'          => $tasksDoneCount,
            'overdueTasksCount'       => $overdueTasksCount,
            'tasksPendingPercentage'  => $tasksPendingPercentage,
            'nextTasks'               => $nextTasks,

            'recentActivities'        => $recentActivities,
        ]);
    }
}
