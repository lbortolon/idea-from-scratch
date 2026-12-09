<?php

declare(strict_types=1);

use App\Models\User;

it('logs in a user', function () {

    $user = User::factory()->create([
        'email' => 'jane@example.com',
        'password' => bcrypt('jane1234'),
    ]);

    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'jane1234')
        ->press('@login-button')
        ->assertPathIs('/');

    $this->assertAuthenticated();

});

it('logs out a user', function () {

    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/')
        ->click('@logout-menu-item')
        ->assertPathIs('/');

    $this->assertGuest();
});
