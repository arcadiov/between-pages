<?php

use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ReadingListController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReadingGoalController;
use App\Http\Controllers\ReadingStatisticsController;
use App\Http\Controllers\FavoriteQuoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Discover Books
    |--------------------------------------------------------------------------
    */

    Route::get('/discover', [DiscoverController::class, 'index'])
        ->name('discover.index');

    /*
    |--------------------------------------------------------------------------
    | My Library
    |--------------------------------------------------------------------------
    */

    Route::get('/library/create', [LibraryController::class, 'createManual'])
        ->name('library.manual.create');

    Route::post('/library/manual', [LibraryController::class, 'storeManual'])
        ->name('library.manual.store');

    Route::get('/library/{id}/details/edit', [LibraryController::class, 'editDetails'])
        ->whereNumber('id')
        ->name('library.details.edit');

    Route::patch('/library/{id}/details', [LibraryController::class, 'updateDetails'])
        ->whereNumber('id')
        ->name('library.details.update');

    Route::resource('library', LibraryController::class)
        ->parameters(['library' => 'id'])
        ->except(['create']);

    /*
    |--------------------------------------------------------------------------
    | Reading Lists
    |--------------------------------------------------------------------------
    */

    Route::post('/reading-lists/{id}/books', [ReadingListController::class, 'addBook'])
        ->whereNumber('id')
        ->name('reading-lists.books.store');

    Route::delete('/reading-lists/{id}/books/{bookId}', [ReadingListController::class, 'removeBook'])
        ->whereNumber(['id', 'bookId'])
        ->name('reading-lists.books.destroy');

    Route::resource('reading-lists', ReadingListController::class)
        ->parameters(['reading-lists' => 'id']);

    /*
    |--------------------------------------------------------------------------
    | Reading Journal
    |--------------------------------------------------------------------------
    */

    Route::get('/journal', [JournalController::class, 'index'])
        ->name('journal.index');

    Route::get('/journal/{id}/edit', [JournalController::class, 'edit'])
        ->whereNumber('id')
        ->name('journal.edit');

    Route::patch('/journal/{id}', [JournalController::class, 'update'])
        ->whereNumber('id')
        ->name('journal.update');

    Route::delete('/journal/{id}', [JournalController::class, 'destroy'])
        ->whereNumber('id')
        ->name('journal.destroy');

    /*
    |--------------------------------------------------------------------------
    | Favorites
    |--------------------------------------------------------------------------
    */

    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::patch('/favorites/{id}/toggle', [FavoriteController::class, 'toggle'])
        ->whereNumber('id')
        ->name('favorites.toggle');

    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy'])
        ->whereNumber('id')
        ->name('favorites.destroy');

    /*
    |--------------------------------------------------------------------------
    | Reading Goals
    |--------------------------------------------------------------------------
    */

    Route::get('/goals', [ReadingGoalController::class, 'index'])
        ->name('goals.index');

    Route::get('/goals/create', [ReadingGoalController::class, 'create'])
        ->name('goals.create');

    Route::post('/goals', [ReadingGoalController::class, 'store'])
        ->name('goals.store');

    Route::get('/goals/{id}/edit', [ReadingGoalController::class, 'edit'])
        ->whereNumber('id')
        ->name('goals.edit');

    Route::patch('/goals/{id}', [ReadingGoalController::class, 'update'])
        ->whereNumber('id')
        ->name('goals.update');

    Route::delete('/goals/{id}', [ReadingGoalController::class, 'destroy'])
        ->whereNumber('id')
        ->name('goals.destroy');

    /*
    |--------------------------------------------------------------------------
    | Reading Statistics
    |--------------------------------------------------------------------------
    */

    Route::get('/statistics', [ReadingStatisticsController::class, 'index'])
        ->name('statistics.index');

    /*
    |--------------------------------------------------------------------------
    | Favorite Quotes
    |--------------------------------------------------------------------------
    */

    Route::get('/quotes', [FavoriteQuoteController::class, 'index'])
        ->name('quotes.index');

    Route::get('/quotes/create', [FavoriteQuoteController::class, 'create'])
        ->name('quotes.create');

    Route::post('/quotes', [FavoriteQuoteController::class, 'store'])
        ->name('quotes.store');

    Route::get('/quotes/{id}/edit', [FavoriteQuoteController::class, 'edit'])
        ->whereNumber('id')
        ->name('quotes.edit');

    Route::patch('/quotes/{id}', [FavoriteQuoteController::class, 'update'])
        ->whereNumber('id')
        ->name('quotes.update');

    Route::delete('/quotes/{id}', [FavoriteQuoteController::class, 'destroy'])
        ->whereNumber('id')
        ->name('quotes.destroy');

    /*
    |--------------------------------------------------------------------------
    | User Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';