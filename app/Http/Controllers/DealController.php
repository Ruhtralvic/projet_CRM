<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealController extends Controller
{
    protected array $stages = [
        'lead'        => 'Lead',
        'qualified'   => 'Qualifié',
        'proposal'    => 'Proposition',
        'negotiation' => 'Négociation',
        'won'         => 'Gagné',
        'lost'        => 'Perdu',
    ];

    public function index()
    {
        $userId = Auth::id();

        $deals = Deal::with('client')
            ->where('user_id', $userId)
            ->orderBy('updated_at', 'desc')
            ->get();

        $grouped = $deals->groupBy('stage');

        return view('deals.index', [
            'stages'  => $this->stages,
            'grouped' => $grouped,
        ]);
    }

    public function create(Request $request)
    {
        $clients = Client::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedClientId = $request->input('client_id');

        return view('deals.create', [
            'deal'             => new Deal(),
            'clients'          => $clients,
            'stages'           => $this->stages,
            'selectedClientId' => $selectedClientId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'title'     => ['required', 'string', 'max:255'],
            'amount'    => ['nullable', 'integer', 'min:0'],
            'stage'     => ['required', 'string'],
            'notes'     => ['nullable', 'string'],
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'open';

        $deal = Deal::create($data);

        return redirect()
            ->route('deals.show', $deal)
            ->with('status', 'Deal créé avec succès.');
    }

    public function show(Deal $deal)
    {
        $this->authorizeDeal($deal);

        $deal->load('client');

        return view('deals.show', [
            'deal'   => $deal,
            'stages' => $this->stages,
        ]);
    }

    public function edit(Deal $deal)
    {
        $this->authorizeDeal($deal);

        $clients = Client::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('deals.edit', [
            'deal'    => $deal,
            'clients' => $clients,
            'stages'  => $this->stages,
        ]);
    }

    public function update(Request $request, Deal $deal)
    {
        $this->authorizeDeal($deal);

        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'title'     => ['required', 'string', 'max:255'],
            'amount'    => ['nullable', 'integer', 'min:0'],
            'stage'     => ['required', 'string'],
            'status'    => ['required', 'string'],
            'notes'     => ['nullable', 'string'],
        ]);

        if ($data['status'] === 'closed' && $deal->closed_at === null) {
            $data['closed_at'] = now();
        }

        $deal->update($data);

        return redirect()
            ->route('deals.show', $deal)
            ->with('status', 'Deal mis à jour.');
    }

    public function destroy(Deal $deal)
    {
        $this->authorizeDeal($deal);

        $deal->delete();

        return redirect()
            ->route('deals.index')
            ->with('status', 'Deal supprimé.');
    }

    protected function authorizeDeal(Deal $deal): void
    {
        if ($deal->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
