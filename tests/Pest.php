<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| Bind Pest test closures to your base PHPUnit test case.
| We use Tests\REST for Feature tests so helpers like getRandomAmount() exist.
|
*/

pest()->extend(Tests\REST::class)
    ->in('Feature');

// Apply RefreshDatabase to all Feature tests (optional; keep if you need it)
uses(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| Add custom expectations here.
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
| Project-specific global helpers for tests can go here.
|
*/

function something()
{
    // ..
}
