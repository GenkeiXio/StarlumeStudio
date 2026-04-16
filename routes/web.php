<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (UI ONLY)
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('home.home');
})->name('home');

// Gallery
Route::get('/gallery', function () {
    return view('home.gallery');
})->name('gallery');

// Stories
Route::get('/stories', function () {
    return view('home.stories');
})->name('stories');

// (Optional placeholders for future dynamic pages)
Route::get('/stories/{id}', function ($id) {
    return view('home.stories', compact('id'));
})->name('stories.show');

Route::get('/stories/{id}/chapter/{chapterId}', function ($id, $chapterId) {
    return view('home.stories', compact('id', 'chapterId'));
})->name('stories.chapter');

// Commissions
Route::get('/commissions', function () {
    return view('home.commissions');
})->name('commissions');

Route::post('/commissions', function () {
    return back()->with('success', 'Submitted!');
})->name('commissions.store');

// Auth
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return redirect('/');
})->name('login.post');

Route::post('/logout', function () {
    return redirect('/');
})->name('logout');