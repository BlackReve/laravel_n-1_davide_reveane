<x-layout>

    <header>
        <div class="container-fluid books">
            <div class="row h-100 justify-content-center">
                <div class="row">
                    <h2 class="display-4 text-danger fw-bold text-center">Tutti i nostri Libri</h2>
                </div>
                @if (session()->has('successMessage'))
                    <div class="col-12 col-md-8">
                        <div class="alert alert-success">{{ session('successMessage') }}</div>
                    </div>
                @endif
                <div class="text-center mb-4">
                    <a href="{{ route('books.create') }}" class="btn btn-light">Aggiungi un libro</a>
                </div>
                @forelse ($books as $book)
                    <div class="col-12 col-md-3">
                        <x-card :book="$book" title="{{ $book->title }}" />
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="lead">Non ci sono ancora libri. Inserisci il primo!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </header>

</x-layout>
