<?php

declare(strict_types=1);

use App\Models\User;

it('registers a user', function () {

    visit('/register')
        ->fill('name', 'Jane Doe')
        ->fill('email', 'jane@example.com')
        ->fill('password', 'jane1234')
        ->fill('password_confirmation', 'jane1234')
        ->press('@register-button')
        ->assertPathIs('/');

    expect(User::where('email', 'jane@example.com'))->exists()->toBe(true);

    $this->assertAuthenticated();

});

it('requires a valid email address', function () {

    $page = visit('/register');

    $page->script("() => document.querySelector('form').setAttribute('novalidate', '')");

    $page->fill('name', 'Jane Doe')
        ->fill('email', 'not-a-valid-email')
        ->fill('password', 'jane1234')
        ->fill('password_confirmation', 'jane1234')
        ->press('@register-button')
        ->assertPathIs('/register')
        ->assertSee('The email field must be a valid email address.');

    expect(User::where('email', 'not-a-valid-email'))->doesntExist()->toBeTrue();

    $this->assertGuest();

});
