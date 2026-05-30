<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

Route::get('/', function () {
    return redirect('/notes');
});

/*
|--------------------------------------------------------------------------
| NOTES PAGE
|--------------------------------------------------------------------------
*/

Route::get('/notes', function () {

    return view('notes.index');

})->name('notes.index');

/*
|--------------------------------------------------------------------------
| OPTIONAL CREATE PAGE
|--------------------------------------------------------------------------
*/

Route::get('/notes/create', function () {

    return view('notes.create');

})->name('notes.create');

/*
|--------------------------------------------------------------------------
| OPTIONAL EDIT PAGE
|--------------------------------------------------------------------------
*/

Route::get('/notes/edit/{id}', function ($id) {

    return view('notes.edit', compact('id'));

})->name('notes.edit');