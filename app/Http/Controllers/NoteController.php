<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;


class NoteController
{
    public function home(){
        return view('home');
    }
    public function newNote(Request $request)
    {
        //validates the data type of each input
        $validated = $request->validate([
            'order_number' => 'required|string',
            'message' => 'required|string',
            'author' => 'required|string'
        ]);
        return Note::create($validated);
    }

    public function getAllNotes()
    {
        return Note::get();
    }
}
