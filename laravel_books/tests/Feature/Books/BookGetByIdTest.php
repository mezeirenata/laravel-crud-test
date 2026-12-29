<?php

use App\Models\Book;

dataset('rossz azonosítók', ['-1', '0', 'abc', '999999']);

### GET (by id) végpont tesztelése

#### ellenőrzi, hogy a részletek oldal sikeresen betölt-e
test('1. Check if book details page loads without issue', function () {
    $book = Book::factory()->create();
    $response = asUser()->get("/books/{$book->id}");

    $response->assertStatus(200);
    expect($response->original->getName())->toBe('books.show');
    expect($response->getContent())->not->toBeEmpty();
});

#### ellenőrzi, hogy a nézet a lekért könyvet kapja meg
test('2. Check if the view receives the requested book', function () {
    $books = Book::factory()->count(3)->create();
    $response = asUser()->get("/books/{$books[1]->id}");

    $response->assertStatus(200);
    expect($response->viewData('book')->id)->toBe($books[1]->id);
});

#### ellenőrzi, hogy a könyv minden adata megjelenik
test('3. Check if all data of the book is displayed', function () {
    $book = Book::factory()->create();
    $response = asUser()->get("/books/{$book->id}");

    $response->assertStatus(200);
    $response->assertSee($book->title)
        ->assertSee($book->author)
        ->assertSee($book->isbn)
        ->assertSee($book->published_year)
        ->assertSee($book->pages)
        ->assertSee($book->description);
});

#### ellenőrzi, hogy másik könyv adatai nem jelennek meg
test('4. Check if other books are not displayed', function () {
    $book = Book::factory()->create(['isbn' => '0123456789012']);
    Book::factory()->create(['isbn' => '9876543210987']);

    $response = asUser()->get("/books/{$book->id}");

    $response->assertStatus(200);
    $response->assertSee('0123456789012')
        ->assertDontSee('9876543210987');
});

#### ellenőrzi, hogy rossz azonosítóra a 404-es hibaoldal jelenik meg
test('5. Check if the 404 page is returned for invalid id', function ($id) {
    Book::factory()->create();

    $response = asUser()->get("/books/{$id}");

    $response->assertStatus(404);
    expect($response->getContent())->toContain('Not Found');
})->with('rossz azonosítók');

#### ellenőrzi, hogy üres azonosítóval a lista nyílik meg
test('6. Check if empty id opens the list page', function () {
    $response = asUser()->get('/books/');

    $response->assertStatus(200);
    expect($response->original->getName())->toBe('books.index');
});