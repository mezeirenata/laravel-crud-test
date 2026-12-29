<?php

use App\Models\Book;

dataset('rossz törlési azonosítók', ['-1', '0', 'abc', '999999']);

### DELETE végpont tesztelése

#### ellenőrzi, hogy a könyv sikeresen törölhető és eltűnik az adatbázisból
test('1. Check if a book can be deleted', function () {
    $book = Book::factory()->create();
    $response = asUser()->delete("/books/{$book->id}");

    $response->assertStatus(302);
    $response->assertRedirect('/books')
        ->assertSessionHas('success', 'Book deleted successfully');
    $this->assertDatabaseMissing('books', $book->toArray());
});

#### ellenőrzi, hogy csak a kiválasztott könyv törlődik
test('2. Check if only the selected book is deleted', function () {
    $books = Book::factory()->count(3)->create();

    asUser()->delete("/books/{$books[1]->id}");

    $this->assertDatabaseCount('books', 2);
    $this->assertDatabaseMissing('books', $books[1]->toArray());
    $this->assertDatabaseHas('books', $books[0]->toArray());
    $this->assertDatabaseHas('books', $books[2]->toArray());
});

#### ellenőrzi, hogy rossz azonosítóra 404 jön, és semmi nem törlődik
test('3. Check if invalid id returns 404 on delete', function ($id) {
    $book = Book::factory()->create();

    $response = asUser()->delete("/books/{$id}");

    $response->assertStatus(404);
    $this->assertDatabaseHas('books', $book->toArray());
})->with('rossz törlési azonosítók');

#### ellenőrzi, hogy üres azonosítóval nem lehet törölni
test('4. Check if deleting without id is not allowed', function () {
    $book = Book::factory()->create();

    $response = asUser()->delete('/books');

    $response->assertStatus(405);
    $this->assertDatabaseHas('books', $book->toArray());
});

#### ellenőrzi, hogy egy könyv kétszer nem törölhető
test('5. Check if a book cannot be deleted twice', function () {
    $book = Book::factory()->create();

    asUser()->delete("/books/{$book->id}");
    $response = asUser()->delete("/books/{$book->id}");

    $response->assertStatus(404);
    $this->assertDatabaseMissing('books', $book->toArray());
});