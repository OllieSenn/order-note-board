<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

Route::post('notes', [NoteController::class, 'newNote']);
Route::get('notes', [NoteController::class, 'getAllNotes']);