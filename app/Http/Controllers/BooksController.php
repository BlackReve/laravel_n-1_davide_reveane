<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BooksController extends Controller
{
    /**
     * Index: mostra tutti i libri del blog.
     */
    public function index(): View
    {
        $books = Book::with('user')->latest()->get();

        return view('books.index', ['books' => $books]);
    }

    /**
     * ByUser: mostra tutti i libri inseriti da un determinato utente.
     */
    public function byUser(User $user): View
    {
        $books = $user->books()->latest()->get();

        return view('books.by-user', ['user' => $user, 'books' => $books]);
    }

    /**
     * Create: mostra il form per inserire un nuovo libro.
     */
    public function create(): View
    {
        return view('books.create');
    }

    /**
     * Store: salva il nuovo libro nel database.
     */
    public function store(BookRequest $request): RedirectResponse
    {
        // Il libro viene creato tramite la relazione: user_id viene valorizzato in automatico
        $book = Auth::user()->books()->create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'plot' => $request->plot,
            'img' => $request->file('img')->store('images', 'public'),
        ]);

        return redirect()->route('books.show', $book)->with('successMessage', 'Hai correttamente inserito il tuo libro');
    }

    /**
     * Show: mostra il dettaglio di un libro.
     */
    public function show(Book $book): View
    {
        return view('books.show', ['book' => $book]);
    }

    /**
     * Edit: mostra il form precompilato con i dati del libro da modificare.
     */
    public function edit(Book $book): View
    {
        $this->ensureIsOwner($book);

        return view('books.edit', ['book' => $book]);
    }

    /**
     * Update: salva nel database le modifiche al libro.
     */
    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $this->ensureIsOwner($book);

        $book->fill([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'plot' => $request->plot,
        ]);

        if ($request->hasFile('img')) {
            if ($book->img) {
                Storage::disk('public')->delete($book->img);
            }
            $book->img = $request->file('img')->store('images', 'public');
        }

        $book->save();

        return redirect()->route('books.show', $book)->with('successMessage', 'Hai correttamente modificato il libro');
    }

    /**
     * Delete: elimina il libro (e la sua copertina) dal database.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $this->ensureIsOwner($book);

        if ($book->img) {
            Storage::disk('public')->delete($book->img);
        }

        $book->delete();

        return redirect()->route('books.index')->with('successMessage', 'Hai correttamente eliminato il libro');
    }

    /**
     * Solo l'utente che ha inserito il libro può modificarlo o eliminarlo.
     */
    private function ensureIsOwner(Book $book): void
    {
        abort_unless($book->user_id === Auth::id(), 403, 'Non sei autorizzato a gestire questo libro');
    }
}
