<?php

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->withoutVite();
});

test('index shows all books', function () {
    $books = Book::factory()->count(2)->create();

    $this->get(route('books.index'))
        ->assertOk()
        ->assertSee($books[0]->title)
        ->assertSee($books[1]->title);
});

test('show displays the book detail', function () {
    $book = Book::factory()->create();

    $this->get(route('books.show', $book))
        ->assertOk()
        ->assertSee($book->title)
        ->assertSee($book->author);
});

test('guests cannot access create, edit, update or delete', function () {
    $book = Book::factory()->create();

    $this->get(route('books.create'))->assertRedirect(route('login'));
    $this->get(route('books.edit', $book))->assertRedirect(route('login'));
    $this->put(route('books.update', $book), [])->assertRedirect(route('login'));
    $this->delete(route('books.destroy', $book))->assertRedirect(route('login'));

    expect(Book::count())->toBe(1);
});

test('authenticated user can store a book', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('books.store'), [
            'title' => 'Il nome della rosa',
            'author' => 'Umberto Eco',
            'year' => '1980',
            'plot' => 'Un giallo ambientato in un monastero.',
            'img' => UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg'),
        ])
        ->assertRedirect();

    $book = Book::firstOrFail();
    expect($book->title)->toBe('Il nome della rosa')
        ->and($book->user_id)->toBe($user->id);
    Storage::disk('public')->assertExists($book->img);
});

test('store validates required fields', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('books.store'), [])
        ->assertSessionHasErrors(['title', 'author', 'year', 'plot', 'img']);
});

test('edit shows the form filled with book data', function () {
    $book = Book::factory()->create();

    $this->actingAs($book->user)
        ->get(route('books.edit', $book))
        ->assertOk()
        ->assertSee($book->title);
});

test('authenticated user can update a book without changing the image', function () {
    $book = Book::factory()->create();
    $originalImage = $book->img;

    $this->actingAs($book->user)
        ->put(route('books.update', $book), [
            'title' => 'Titolo modificato',
            'author' => $book->author,
            'year' => $book->year,
            'plot' => $book->plot,
        ])
        ->assertRedirect(route('books.show', $book));

    $book->refresh();
    expect($book->title)->toBe('Titolo modificato')
        ->and($book->img)->toBe($originalImage);
});

test('updating with a new image replaces the old one', function () {
    $oldImage = UploadedFile::fake()->create('old.jpg', 10, 'image/jpeg')->store('images', 'public');
    $book = Book::factory()->create(['img' => $oldImage]);

    $this->actingAs($book->user)
        ->put(route('books.update', $book), [
            'title' => $book->title,
            'author' => $book->author,
            'year' => $book->year,
            'plot' => $book->plot,
            'img' => UploadedFile::fake()->create('new.jpg', 10, 'image/jpeg'),
        ]);

    $book->refresh();
    Storage::disk('public')->assertMissing($oldImage);
    Storage::disk('public')->assertExists($book->img);
});

test('authenticated user can delete a book', function () {
    $image = UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg')->store('images', 'public');
    $book = Book::factory()->create(['img' => $image]);

    $this->actingAs($book->user)
        ->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.index'));

    expect(Book::count())->toBe(0);
    Storage::disk('public')->assertMissing($image);
});

test('a user has many books and each book belongs to its user', function () {
    $user = User::factory()->create();
    Book::factory()->count(3)->for($user)->create();
    Book::factory()->create();

    expect($user->books)->toHaveCount(3)
        ->and($user->books->first()->user->is($user))->toBeTrue();
});

test('a user cannot edit, update or delete a book of another user', function () {
    $book = Book::factory()->create();

    $this->actingAs(User::factory()->create());

    $this->get(route('books.edit', $book))->assertForbidden();
    $this->put(route('books.update', $book), [
        'title' => 'Titolo rubato',
        'author' => $book->author,
        'year' => $book->year,
        'plot' => $book->plot,
    ])->assertForbidden();
    $this->delete(route('books.destroy', $book))->assertForbidden();

    expect($book->fresh()->title)->not->toBe('Titolo rubato');
});

test('books by user page shows only the books of that user', function () {
    $user = User::factory()->create();
    $ownBook = Book::factory()->for($user)->create();
    $otherBook = Book::factory()->create();

    $this->get(route('books.byUser', $user))
        ->assertOk()
        ->assertSee($user->name)
        ->assertSee($ownBook->title)
        ->assertDontSee($otherBook->title);
});
