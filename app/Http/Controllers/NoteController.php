<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function store(Request $request, Client $client)
    {
        if ($client->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'type'    => ['nullable', 'string', 'max:50'],
            'content' => ['required', 'string', 'max:5000'],
        ]);

        Note::create([
            'client_id' => $client->id,
            'user_id'   => Auth::id(),
            'type'      => $data['type'] ?: 'note',
            'content'   => $data['content'],
        ]);

        return back()->with('status', 'Note ajoutée.');
    }
}
