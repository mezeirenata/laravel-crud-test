<?php

use App\Models\Book;

dataset('books_routes', [
    ['books.index', false],
    ['books.create', false],
    ['books.show', true],
    ['books.edit', true],
]);

test('1. Check if guests cannot access books routes', function ($route, $requiresBook) {
    $parameter = $requiresBook ? Book::factory()->create() : null;

    $response = $this->get(route($route, $parameter));

    $response->assertStatus(302);
    $response->assertRedirect(route('login'));
})->with('books_routes');

test('2. Check if guests cannot create new book', function () {
    $book = Book::factory()->make();

    $response = $this->post(route('books.store'), $book->toArray());

    $response->assertStatus(302);
    $response->assertRedirect(route('login'));
    $this->assertDatabaseCount('books', 0);
});

test('3. Check if guests cannot update book', function () {
    $book = Book::factory()->create();          // create: mentve van, így van ID-ja
    $updatedBook = Book::factory()->make();     // make: csak az új adatok

    $response = $this->patch(route('books.update', $book->id), $updatedBook->toArray());

    $response->assertStatus(302);
    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('books', $book->toArray());
});

test('4. Check if guests cannot delete book', function () {
    $book = Book::factory()->create();

    $response = $this->delete(route('books.destroy', $book->id));

    $response->assertStatus(302);
    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('books', $book->toArray());
});