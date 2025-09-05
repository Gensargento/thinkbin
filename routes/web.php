<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\NotesController;
use App\Models\Note;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    $notes = Note::select('*')->where('user_id', Auth::user()->id)->get();
    return Inertia::render('Dashboard')->with('notes', $notes);
})->middleware(['auth', 'verified'])->name('dashboard');

//Notes

Route::post('/notes', [NotesController::class, 'saveNotes']);
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
