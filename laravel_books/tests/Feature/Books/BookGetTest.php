<?php

use App\Models\Book;

dataset('érvénytelen oldalszámok', ['abc', '-1', '0']);

### GET (all) végpont tesztelése

#### ellenőrzi, hogy az oldal sikeresen betölt-e
test('1. Check if books page loads without issue', function () {
    $response = asUser()->get('/books'); /// User::factory() -> create(), majd ActingAs($user) rövidítése

    $response->assertStatus(200);
    expect($response->original->getName())->toBe('books.index');
    expect($response->getContent())->toContain('Books');
});

#### ellenőrzi, hogy az oldal tartalmazza-e az összes adatot
test('2. Check if books page contains all data', function(){
    $books = Book::factory()->count(5)->create();
    $response = asUser()->get('/books');

    $response->assertStatus(200);
    expect($response->getContent())->toContain('Books');

    foreach($books as $book){
        expect($response->getContent())->toContain($book->title);
    }
});

#### ellenőrzi, hogy a lapozás hibátlanul működik, elvárásoknak megfelelően
test('3. Check if pagination works correctly', function(){
    Book::factory()->count(15)->create();
    $response = asUser()->get('/books');

    $response->assertStatus(200);
    expect($response->getContent())->toContain('Books');

    // 10-et jelenít meg oldalanként -> 10-et kellett átadnia a nézetnek első oldalon
    expect($response->viewData('books'))->toHaveCount(10);

    $response = asUser()->get('/books?page=2');

    $response->assertStatus(200);
    expect($response->getContent())->toContain('Books');

    // maradék 5-öt kapja meg a nézet
    expect($response->viewData('books'))->toHaveCount(5);

});

#### ellenőrzi, hogy a megfelelő adatok jelennek meg az oldalon
test('4. Check if the data being displayed on the books page is correct', function (){
    $book = Book::factory()->create();
    $response = asUser()->get('/books');

    $response->assertStatus(200);
    expect($response->getContent())->toContain($book->title);
});

#### ellenőrzi, hogy üres adatbázisnál is sikeresen betöltődik a lista
test('5. Check if books page loads correctly in case of no records', function () {
    // Book::query()->delete(); // teszt adatbázis alapővetően is üresen indul
    
    $response = asUser()->get('/books');

    $response->assertStatus(200);
    expect($response->viewData('books'))
    ->toHaveCount(0) // nincs elem az oldalon
    ->total()->toBe(0); // összesen sincs
    $response->assertSee('No books found');
});

#### ellenőrzi, hogy nem létező oldalszámnál üres oldal nyílik meg
test('6. Check if empty page is returned if page does not exists', function () {
    Book::factory(15)->create();

    $response = asUser()->get('/books?page=99');

    $response->assertStatus(200);
    expect($response->viewData('books'))->toHaveCount(0);
});

#### ellenőrzi, hogy érvénytelen oldalszám esetén az első oldal nyílik meg
test('7. Check if the first page is returned in response to incorrect page value', function ($page) {
    Book::factory(15)->create();

    $response = asUser()->get("/books?page={$page}");
    
    $response->assertStatus(200);
    expect($response->viewData('books')->currentPage())->toBe(1);
})->with('érvénytelen oldalszámok');


