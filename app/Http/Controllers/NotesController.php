<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class NotesController extends Controller
{
    public function saveNotes(Request $request) {


        $note = new Note();
        $randomString = Str::random(10);
        if(Note::select('*')->where('link', $randomString)->exists()) {
                $randomString = Str::random(10);
        }
        $note->link = $randomString;
        $note->title =  $request->title;
        $note->content = $request->content;
        $note->user_id = Auth::user()->id;
        $note->save();
        return redirect()->route('notes.show');

    }

    public function showNotes() {
        $notes = Note::select('*')->where('user_id', Auth::user()->id)->get();
        return Inertia::render('Notes')->with('notes', $notes);
    }
}
