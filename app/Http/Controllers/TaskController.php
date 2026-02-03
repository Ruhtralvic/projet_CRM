<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Task::with('client')->where('user_id', $userId);

        $status = $request->input('status', 'open');
        $scope  = $request->input('scope', 'today');

        // Filtre statut
        if ($status === 'open') {
            $query->where('status', 'pending');
        } elseif ($status === 'done') {
            $query->where('status', 'done');
        }

        // Filtre période
        if ($scope === 'today') {
            $query->whereDate('due_at', today());
        } elseif ($scope === 'week') {
            $query->whereBetween('due_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($scope === 'late') {
            $query->where('status', 'pending')
                  ->whereDate('due_at', '<', today());
        }

        $tasks = $query
            ->orderBy('due_at', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', [
            'tasks'  => $tasks,
            'status' => $status,
            'scope'  => $scope,
        ]);
    }

    public function create(Request $request)
    {
        $clients = Client::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedClientId = $request->input('client_id');

        return view('tasks.create', [
            'task'             => new Task(),
            'clients'          => $clients,
            'selectedClientId' => $selectedClientId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'   => ['nullable', 'exists:clients,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_at'      => ['nullable', 'date'],
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        $data['completed_at'] = null;

        Task::create($data);

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tâche créée avec succès.');
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);

        $clients = Client::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('tasks.edit', [
            'task'    => $task,
            'clients' => $clients,
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'client_id'   => ['nullable', 'exists:clients,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_at'      => ['nullable', 'date'],
            'status'      => ['required', 'string'],
        ]);

        if ($data['status'] === 'done' && $task->completed_at === null) {
            $data['completed_at'] = now();
        } elseif ($data['status'] === 'pending') {
            $data['completed_at'] = null;
        }

        $task->update($data);

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tâche mise à jour.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('status', 'Tâche supprimée.');
    }


    public function show(Task $task)
    {
        // On sécurise : la tâche doit appartenir à l'utilisateur connecté
        $task = Task::with('client')
            ->where('user_id', Auth::id())
            ->where('id', $task->id)
            ->firstOrFail();

        return view('tasks.show', compact('task'));
    }

    protected function authorizeTask(Task $task): void
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
