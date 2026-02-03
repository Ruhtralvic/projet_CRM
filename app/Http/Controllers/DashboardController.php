<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deal;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $now          = Carbon::now();
        $today        = $now->copy()->startOfDay();
        $startOfWeek  = $now->copy()->startOfWeek();
        $endOfWeek    = $now->copy()->endOfWeek();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth   = $now->copy()->endOfMonth();

        /*
        |--------------------------------------------------------------------------
        | CLIENTS
        |--------------------------------------------------------------------------
        */
        $clientsCount = Client::where('user_id', $userId)->count();

        $newClientsThisMonth = Client::where('user_id', $userId)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DEALS : pipeline + deals gagnés (mois) + répartition
        |--------------------------------------------------------------------------
        */

        // Deals ouverts (pipeline)
        $openDealsQuery = Deal::where('user_id', $userId)
            ->where('status', 'open');

        $openDealsAmount = (int) $openDealsQuery->sum('amount');
        $dealsCount      = (int) $openDealsQuery->count();

        // Deals gagnés ce mois-ci
        // Deals gagnés ce mois-ci : étape = 'won', basé sur updated_at
        $wonDealsThisMonthQuery = Deal::where('user_id', $userId)
            ->where('stage', 'won')
            ->whereBetween('updated_at', [$startOfMonth, $endOfMonth]);

        $wonDealsAmountThisMonth = (int) $wonDealsThisMonthQuery->sum('amount');
        $wonDealsCountThisMonth  = (int) $wonDealsThisMonthQuery->count();

        // Taux de conversion : deals gagnés ou perdus mis à jour ce mois-ci
        $closedThisMonthCount = Deal::where('user_id', $userId)
            ->whereIn('stage', ['won', 'lost'])
            ->whereBetween('updated_at', [$startOfMonth, $endOfMonth])
            ->count();

        $conversionRate = $closedThisMonthCount > 0
            ? round(($wonDealsCountThisMonth / $closedThisMonthCount) * 100)
            : null;

        // Répartition de la valeur par étape (pour la barre segmentée)
        $amountsByStage = Deal::where('user_id', $userId)
            ->where('status', 'open') // pipeline uniquement
            ->selectRaw('stage, SUM(amount) as total_amount')
            ->groupBy('stage')
            ->pluck('total_amount', 'stage');

        $totalAmountForStages = max(1, $amountsByStage->sum()); // éviter division par 0

        // mapping des codes de stage -> segments de la jauge
        $stageMap = [
            'lead'        => 'nouveau',
            'qualified'   => 'interesse',
            'proposal'    => 'devis',        
            'negotiation' => 'discussion',
        ];

        $stagePercentages = [
            'nouveau'    => 0,
            'interesse'  => 0,
            'devis'      => 0,
            'discussion' => 0,
        ];


        foreach ($amountsByStage as $stageCode => $amount) {
            if (! isset($stageMap[$stageCode])) {
                continue;
            }
            $key = $stageMap[$stageCode];
            $stagePercentages[$key] = round(($amount / $totalAmountForStages) * 100);
        }

        // Derniers deals créés / mis à jour (transformés pour la vue)
        $stageLabels = [
            'lead'        => 'Nouveau contact',
            'qualified'   => 'Intéressé',
            'proposal' => 'Devis envoyé',
            'negotiation' => 'En discussion',
            'won'         => 'Gagné',
            'lost'        => 'Perdu',
        ];

        $recentDeals = Deal::where('user_id', $userId)
        ->latest('updated_at')
        ->take(5)
        ->get()
        ->map(function (Deal $deal) use ($stageLabels) {
            return [
                'id'          => $deal->id, // ← ajouté
                'title'       => $deal->title,
                'client_name' => optional($deal->client)->name ?? 'Sans client',
                'stage_label' => $stageLabels[$deal->stage] ?? ucfirst($deal->stage),
                'amount'      => $deal->amount,
                'date'        => optional($deal->updated_at)->diffForHumans(),
            ];
        })
        ->toArray();


        /*
        |--------------------------------------------------------------------------
        | TÂCHES : productivité, retard, prochaines actions
        |--------------------------------------------------------------------------
        */

        // Tâches en retard (card rouge)
        $overdueTasksCount = Task::where('user_id', $userId)
            ->where('status', 'pending')
            ->whereNotNull('due_at')
            ->where('due_at', '<', $now)
            ->count();

        // Aujourd’hui / semaine / terminées
        $tasksTodayCount = Task::where('user_id', $userId)
            ->whereDate('due_at', $today)
            ->count();

        $tasksWeekCount = Task::where('user_id', $userId)
            ->whereBetween('due_at', [$startOfWeek, $endOfWeek])
            ->count();

        $tasksDoneCount = Task::where('user_id', $userId)
            ->where('status', 'done')
            ->count();

        $tasksPendingCount = Task::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        // Pour la jauge "en cours / terminées"
        $totalForGauge = $tasksPendingCount + $tasksDoneCount;
        $tasksPendingPercentage = $totalForGauge > 0
            ? round(($tasksPendingCount / $totalForGauge) * 100)
            : 50; // neutre

        // Prochaines actions (liste en bas à droite)
        $nextTasks = Task::where('user_id', $userId)
            ->whereNotNull('due_at')
            ->where('status', 'pending')
            ->orderBy('due_at')
            ->take(5)
            ->get()
            ->map(function (Task $task) use ($now) {
                $overdue = $task->status === 'pending'
                    && $task->due_at
                    && $task->due_at->lt($now);

                return [
                    'id'          => $task->id, // ← ajouté
                    'title'       => $task->title,
                    'client_name' => optional($task->client)->name ?? 'Sans client',
                    'status'      => $task->status,
                    'overdue'     => $overdue,
                    'due_at'      => $task->due_at
                        ? $task->due_at->format('d/m/Y H:i')
                        : 'Non définie',
                ];
            })
            ->toArray();


        /*
        |--------------------------------------------------------------------------
        | Activité récente (simple : dernières tâches modifiées)
        |--------------------------------------------------------------------------
        */
        $recentActivities = Task::where('user_id', $userId)
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function (Task $task) {
                return [
                    'type'        => 'task',
                    'label'       => $task->title,
                    'description' => optional($task->client)->name
                        ? 'Tâche liée à ' . $task->client->name
                        : 'Tâche sans client associé',
                    'date'        => optional($task->updated_at)->diffForHumans(),
                ];
            })
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Envoi à la vue (NOMS ALIGNÉS SUR TA BLADE)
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

            'overdueTasksCount'       => $overdueTasksCount,
            'tasksTodayCount'         => $tasksTodayCount,
            'tasksWeekCount'          => $tasksWeekCount,
            'tasksDoneCount'          => $tasksDoneCount,
            'tasksPendingPercentage'  => $tasksPendingPercentage,

            'stagePercentages'        => $stagePercentages,
            'recentDeals'             => $recentDeals,
            'nextTasks'               => $nextTasks,
            'recentActivities'        => $recentActivities,
        ]);
    }
}
