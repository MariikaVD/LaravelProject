<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;
use App\Notifications\NotePublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Note::class);

        $notes = auth()->user()->notes()->latest()->get();

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        Gate::authorize('create', Note::class);

        return view('notes.create');
    }

    public function store(StoreNoteRequest $request)
    {
        Gate::authorize('create', Note::class);

        $note = $request->user()->notes()->create($request->validated());

        $request->user()->notify(new NotePublished($note));

        return redirect()->route('notes.index')
            ->with('success', 'Note successfully created!');
    }

    public function show(Note $note)
    {
        Gate::authorize('view', $note);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        Gate::authorize('update', $note);

        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        Gate::authorize('update', $note);

        $validated = $request->validate([
            'description' => 'required|min:3',
            'state' => 'required|string',
        ]);

        $note->update($validated);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Note successfully updated!');
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Note successfully deleted!');
    }
}
