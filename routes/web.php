<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BoardListController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ReorderController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('boards.index')
        : view('welcome');
})->name('home');

// opzionale: per compatibilità Breeze
Route::get('/dashboard', function () {
    return redirect()->route('boards.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('boards', BoardController::class);

    Route::post('boards/{board}/lists', [BoardListController::class, 'store'])->name('lists.store');
    Route::patch('lists/{list}', [BoardListController::class, 'update'])->name('lists.update');
    Route::delete('lists/{list}', [BoardListController::class, 'destroy'])->name('lists.destroy');

    Route::post('lists/{list}/cards', [CardController::class, 'store'])->name('cards.store');
    Route::patch('cards/{card}', [CardController::class, 'update'])->name('cards.update');
    Route::delete('cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');

    Route::patch('boards/{board}/reorder-lists', [ReorderController::class, 'lists'])->name('reorder.lists');
    Route::patch('boards/{board}/reorder-cards', [ReorderController::class, 'cards'])->name('reorder.cards');
});

require __DIR__.'/auth.php';