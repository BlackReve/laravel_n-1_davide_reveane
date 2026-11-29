<x-layout>

    <div class="container my-5">
        @if (session()->has('successMessage'))
            <div class="alert alert-success">{{ session('successMessage') }}</div>
        @endif
        <div class="row">
            <h2 class="display-5 text-center mb-4">Dettaglio del libro: {{ $book->title }}</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-4 d-flex justify-content-center mb-3">
                @if ($book->img)
                    <img src="{{ Storage::url($book->img) }}" class="img-fluid" alt="copertina di {{ $book->title }}">
                @else
                    <img src="https://picsum.photos/300/450" class="img-fluid" alt="copertina di {{ $book->title }}">
                @endif
            </div>
            <div class="col-12 col-md-6">
                <h3>Titolo: {{ $book->title }}</h3>
                <h4>Autore: {{ $book->author }}</h4>
                <p class="text-muted">Anno di pubblicazione: {{ $book->year }}</p>
                <p class="text-muted">
                    Inserito da:
                    @if ($book->user)
                        <a href="{{ route('books.byUser', $book->user) }}">{{ $book->user->name }}</a>
                    @else
                        utente non disponibile
                    @endif
                </p>
                <p>{{ $book->plot }}</p>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Torna ai libri</a>
                    @if (Auth::check() && Auth::id() === $book->user_id)
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Modifica</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST"
                            onsubmit="return confirm('Sei sicuro di voler eliminare questo libro?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Elimina</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

</x-layout>
