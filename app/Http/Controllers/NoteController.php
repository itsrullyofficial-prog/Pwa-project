<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::latest()->get();

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        Note::create($request->all());

        return redirect('/notes')
            ->with('success', 'Note Created');
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $note->update($request->all());

        return redirect('/notes')
            ->with('success', 'Note Updated');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return redirect('/notes')
            ->with('success', 'Note Deleted');
    }
}