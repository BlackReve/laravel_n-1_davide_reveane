<x-layout>

    <header>
        <div class="container-fluid books">
            <div class="row h-100 justify-content-center">
                <div class="row">
                    <h2 class="display-4 text-danger fw-bold text-center">Libri inseriti da {{ $user->name }}</h2>
                </div>
                @forelse ($books as $book)
                    <div class="col-12 col-md-3">
                        <x-card :book="$book" title="{{ $book->title }}" />
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="lead">{{ $user->name }} non ha ancora inserito nessun libro.</p>
                    </div>
                @endforelse
                <div class="text-center my-4">
                    <a href="{{ route('books.index') }}" class="btn btn-light">Torna a tutti i libri</a>
                </div>
            </div>
        </div>
    </header>

</x-layout>
