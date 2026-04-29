<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (FIXED TO MATCH EXISTING BLADES)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['admin.auth'])
    ->group(function () {

        Route::get('/', fn () => redirect()->route('dashboard'));

        // Dashboard (already correct)
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | ARTWORKS (using existing blade: admin.artworks)
        |--------------------------------------------------------------------------
        */
        Route::get('/artworks', fn () => view('admin.artworks'))->name('artworks.index');
        Route::get('/artworks/create', fn () => view('admin.artworks'))->name('artworks.create');
        Route::post('/artworks', fn () => back()->with('success', 'Artwork saved'))->name('artworks.store');
        Route::get('/artworks/{id}', fn () => view('admin.artworks'))->name('artworks.show');
        Route::get('/artworks/{id}/edit', fn () => view('admin.artworks'))->name('artworks.edit');
        Route::put('/artworks/{id}', fn () => back()->with('success', 'Artwork updated'))->name('artworks.update');
        Route::delete('/artworks/{id}', fn () => back()->with('success', 'Artwork deleted'))->name('artworks.destroy');


        /*
        |--------------------------------------------------------------------------
        | STORYWORKS (blade: admin.storyworks)
        |--------------------------------------------------------------------------
        */
        Route::get('/storyworks', fn () => view('admin.storyworks'))->name('storyworks.index');
        Route::get('/storyworks/create', fn () => view('admin.storyworks'))->name('storyworks.create');
        Route::post('/storyworks', fn () => back()->with('success', 'Story saved'))->name('storyworks.store');
        Route::get('/storyworks/{id}/edit', fn () => view('admin.storyworks'))->name('storyworks.edit');
        Route::put('/storyworks/{id}', fn () => back()->with('success', 'Story updated'))->name('storyworks.update');
        Route::delete('/storyworks/{id}', fn () => back()->with('success', 'Story deleted'))->name('storyworks.destroy');


        /*
        |--------------------------------------------------------------------------
        | COMMISSIONS (blade: admin.commission)
        |--------------------------------------------------------------------------
        */
        Route::get('/commissions', fn () => view('admin.commission'))->name('commissions.index');
        Route::get('/commissions/{id}', fn () => view('admin.commission'))->name('commissions.show');
        Route::post('/commissions', fn () => back()->with('success', 'Commission submitted'))->name('commissions.store');
        Route::put('/commissions/{id}', fn () => back()->with('success', 'Commission updated'))->name('commissions.update');
        Route::delete('/commissions/{id}', fn () => back()->with('success', 'Commission deleted'))->name('commissions.destroy');
    });


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('home.home'))->name('home');
Route::get('/gallery', fn () => view('home.gallery'))->name('gallery');
Route::get('/stories', fn () => view('home.stories'))->name('stories');
Route::get('/commissions', fn () => view('home.commissions'))->name('commissions');

Route::post('/register', function (Request $request) {
    return back()->with('success', 'Registration coming soon!');
})->name('register.post');