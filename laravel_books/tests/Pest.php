<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class) //tiszta db-ről kezd
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/
function asUser()
{
    $user = User::factory()->create();
    return test()->actingAs($user); //a teszt kérései a bejelentkezett felhasználóként futnak majd
}

//hogyan néz ki egy érvényes könyvadat + nem kell minden egyes esetben külön begépelni a könyv összes adatát
function validBookData(array $overrides = []): array
{
    return array_merge([ //az array_merge miatt az overridesban megadott értékek felülírják az alapértékeket
        'title' => 'The Little Prince',
        'author' => 'Antoine de Saint-Exupery',
        'isbn' => '9780156012195',
        'published_year' => 1943,
        'pages' => 96,
        'description' => 'A story about a young prince.',
    ], $overrides);
}

// '<eset neve>' => ['<ellenőrizendő mező neve>', <neki szánt hibás érték>]
// StoreBookRequest.php alapjan
dataset('invalidBookInput', [
    'title is required' => ['title', ''],
    'title is too short' => ['title', 'A'],
    'title is too long' => ['title', str_repeat('T', 256)],
    'author is required' => ['author', ''],
    'author is too short' => ['author', 'AB'],
    'author is too long' => ['author', str_repeat('A', 256)],
    'ISBN is required' => ['isbn', ''],
    'ISBN must contain only digits' => ['isbn', '978ABC5678901'],
    'ISBN must contain 13 digits' => ['isbn', '123456789012'],
    'ISBN must be unique' => ['isbn', '9780000000001'],
    'published year is required' => ['published_year', ''],
    'published year must be an integer' => ['published_year', 'not a year'],
    'published year is too old' => ['published_year', 1449],
    'published year cannot be in the future' => ['published_year', ((int) date('Y')) + 1],
    'page count is required' => ['pages', ''],
    'page count must be an integer' => ['pages', 'not a number'],
    'page count must be positive' => ['pages', 0],
    'page count cannot exceed 5000' => ['pages', 5001],
    'description is too long' => ['description', str_repeat('D', 1001)],
]);
