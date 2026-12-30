<?php

use App\Models\Book;
use App\Models\User;

test('an authenticated user can update a book without changing its ISBN', function () {
    $book = Book::factory()->create(validBookData());
    $bookData = validBookData([
        'title' => 'The Little Prince: Updated Edition',
        'pages' => 100,
    ]);

    asUser()
        ->patch(route('books.update', $book), $bookData) //route elkesziti a frissito utvonalat az adott konyvvel, a patch küldi el
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success', 'Book updated successfully');

    $this->assertDatabaseHas('books', [
        'id' => $book->getKey(),
        'title' => 'The Little Prince: Updated Edition',
        'isbn' => $book->isbn,
        'pages' => 100,
    ]);
});

test('a book is not updated when the submitted data is invalid', function (string $field, mixed $value) {
    $book = Book::factory()->create(validBookData()); //ez az amit frissiteni akarunk
    Book::factory()->create(['isbn' => '9780000000001']); //hogy legyen egy masik konyv ugyanolyan isbn-el hogy ütközzenek

    $response = $this->from(route('books.edit', $book)) //az adott könyv szerkesztőoldlaa a visszairányítási cél
        ->actingAs(User::factory()->create())
        ->patch(route('books.update', $book), validBookData([$field => $value]));

    $response->assertRedirect(route('books.edit', $book))
        ->assertSessionHasErrors($field);

    $this->assertDatabaseHas('books', [ //megmaradt-e, nem írta-e felül
        'id' => $book->getKey(),
        'title' => $book->title,
        'isbn' => $book->isbn,
    ]);
})->with([
    'PATCH requires the title' => ['title', ''],
    'PATCH rejects a page count below one' => ['pages', 0],
    'PATCH rejects a description that is too long' => ['description', str_repeat('D', 1001)],
    'PATCH rejects an ISBN already used by another book' => ['isbn', '9780000000001'],
]);
