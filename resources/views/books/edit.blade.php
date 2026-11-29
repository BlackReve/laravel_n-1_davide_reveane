<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Modifica il libro: {{ $book->title }}</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="post" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo:</label>
                        <input type="text" name="title" class="form-control" id="title"
                            value="{{ old('title', $book->title) }}">
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Autore:</label>
                        <input type="text" name="author" class="form-control" id="author"
                            value="{{ old('author', $book->author) }}">
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Anno di pubblicazione:</label>
                        <input type="text" name="year" class="form-control" id="year"
                            value="{{ old('year', $book->year) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Copertina attuale:</label>
                        @if ($book->img)
                            <img src="{{ Storage::url($book->img) }}" alt="copertina di {{ $book->title }}"
                                class="img-thumbnail mb-2" style="max-width: 150px;">
                        @endif
                        <label for="img" class="form-label d-block">Sostituisci la copertina (facoltativo):</label>
                        <input type="file" name="img" class="form-control" id="img">
                    </div>
                    <div class="mb-3">
                        <label for="plot" class="form-label">Trama</label>
                        <textarea name="plot" id="plot" cols="30" rows="10" class="form-control">{{ old('plot', $book->plot) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">Salva le modifiche</button>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-secondary">Annulla</a>
                </form>
            </div>
        </div>
    </div>
</x-layout>
