<?php

use App\Http\Controllers\BooksController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Pagine pubbliche
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/chi-siamo', [PublicController::class, 'chiSiamo'])->name('chiSiamo');
Route::get('/chi-siamo-detail/{name}', [PublicController::class, 'chiSiamoDetail'])->name('chiSiamoDetail');
Route::get('/contatti', [PublicController::class, 'contatti'])->name('contacts');

// Invio mail
Route::post('/contattaci', [PublicController::class, 'contattaci'])->name('contattaci');

// CRUD libri (articoli del blog)
Route::get('/books', [BooksController::class, 'index'])->name('books.index');

Route::middleware('auth')->group(function () {
    Route::get('/books/create', [BooksController::class, 'create'])->name('books.create');
    Route::post('/books', [BooksController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BooksController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BooksController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BooksController::class, 'destroy'])->name('books.destroy');
});

Route::get('/books/{book}', [BooksController::class, 'show'])->name('books.show');

// Libri inseriti da un singolo utente (relazione One-to-Many)
Route::get('/users/{user}/books', [BooksController::class, 'byUser'])->name('books.byUser');
