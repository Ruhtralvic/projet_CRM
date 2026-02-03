<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Toujours défini, même si la requête n’a pas de ?q=
        $search = $request->input('q');

        $query = Client::where('user_id', $userId);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('company', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $clients = $query
            ->orderBy('updated_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('clients.index', [
            'clients' => $clients,
            'search'  => $search,   // toujours présent
        ]);
    }


    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['nullable', 'email', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:50'],
            'company'          => ['nullable', 'string', 'max:255'],
            'sector'           => ['nullable', 'string', 'max:255'],
            'origin'           => ['nullable', 'string', 'max:255'],
            'estimated_budget' => ['nullable', 'integer', 'min:0'],
            'internal_notes'   => ['nullable', 'string'],
        ]);

        $data['user_id'] = Auth::id();

        Client::create($data);

        return redirect()
            ->route('clients.index')
            ->with('status', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        $this->authorizeClient($client);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $this->authorizeClient($client);

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorizeClient($client);

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['nullable', 'email', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:50'],
            'company'          => ['nullable', 'string', 'max:255'],
            'sector'           => ['nullable', 'string', 'max:255'],
            'origin'           => ['nullable', 'string', 'max:255'],
            'estimated_budget' => ['nullable', 'integer', 'min:0'],
            'internal_notes'   => ['nullable', 'string'],
        ]);

        $client->update($data);

        return redirect()
            ->route('clients.index')
            ->with('status', 'Client mis à jour.');
    }

    public function destroy(Client $client)
    {
        $this->authorizeClient($client);

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('status', 'Client supprimé.');
    }

    protected function authorizeClient(Client $client): void
    {
        if ($client->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
