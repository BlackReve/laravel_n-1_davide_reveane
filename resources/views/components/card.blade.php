 <div class="card mb-3" style="width: 18rem;">
    @if (!$book->img)
        <img src="https://picsum.photos/200/300" class="card-img-top cardImg img-fluid" alt="poster di {{ $title }}">
    @else
         <img src="{{Storage::url($book->img)}}" class="card-img-top cardImg img-fluid" alt="poster di '{{ $title }}'">
    @endif
     <div class="card-body">
         <h5 class="card-title">{{ $book->title }}</h5>
         <h5 class="card-title muted">{{ $book->author }} - {{ $book->year }}</h5>
         <p class="card-text">{{ Str::limit($book->plot, 100) }}</p>
         @if ($book->user)
             <p class="card-text small text-muted">
                 Inserito da: <a href="{{ route('books.byUser', $book->user) }}">{{ $book->user->name }}</a>
             </p>
         @endif
         <a href="{{ route('books.show', $book) }}" class="btn btn-primary">Leggi di più</a>
     </div>
 </div>
