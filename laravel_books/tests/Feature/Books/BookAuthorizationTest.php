<?php

use App\Models\Book;

//<HTTP metódus>, <útvonal neve>, <kell-e könyv az útvonal elkészítéséhez>
test('book routes require authentication', function (string $method, string $routeName, bool $needsBook) {
    $book = Book::factory()->create();
    $parameters = $needsBook ? ['book' => $book] : []; //ha az útvonalhoz kell könyv, megkapja a könyvet paraméterként

    $this->call($method, route($routeName, $parameters)) //mivel nem loginolt senki, ezért oda kell vinnie
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('books', 1); //a post vagy delete nem babrált-e a db-vel
})->with([
    'book list' => ['GET', 'books.index', false],
    'create form' => ['GET', 'books.create', false],
    'store action' => ['POST', 'books.store', false],
    'book details' => ['GET', 'books.show', true],
    'edit form' => ['GET', 'books.edit', true],
    'update action' => ['PATCH', 'books.update', true],
    'delete action' => ['DELETE', 'books.destroy', true],
]);
