<?php

use App\Models\Book;
use App\Models\User;

test('an authenticated user can create a book', function () {
    $bookData = validBookData(); //ARRANGE

    asUser()
        ->post(route('books.store'), $bookData) //ACT
        ->assertRedirect(route('books.index')) //mentés után visszaíráníyt-e a könyvlista oldalra
        ->assertSessionHas('success', 'Book created successfully'); 

    $this->assertDatabaseHas('books', $bookData); //ASSERT
});

test('a book is not created when the submitted data is invalid', function (string $field, mixed $value) {
    Book::factory()->create(['isbn' => '9780000000001']); //viszont ilyen ISBN-ű már van

    $response = $this->from(route('books.create')) //honnan érkezik a kérés | validation errornál a laravel vissza tud irányítni ide
        ->actingAs(User::factory()->create())
        ->post(route('books.store'), validBookData([$field => $value])); //minden más mezőre érvényes adatot ad, csak a vizsgált lesz hibás

    $response->assertRedirect(route('books.create')) //visszairanyit-e
        ->assertSessionHasErrors($field); //megfelelo-e a hibauzenet

    $this->assertDatabaseCount('books', 1); //csak egy (az eredeti) van-e, és az új (rossz) nem-e került bele
})->with('invalidBookInput'); //Így a pest minden dataset-sorra külön testet futtat
