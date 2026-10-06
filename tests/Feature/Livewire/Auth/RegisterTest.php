<?php

use Livewire\Livewire;

it('validates registration inputs', function () {
    Livewire::test('auth.register')
        ->set('name', '')
        ->set('email', 'not-an-email')
        ->set('password', 'short')
        ->set('password_confirmation', 'mismatch')
        ->call('register')
        ->assertHasErrors(['name', 'email', 'password']);
});

it('registers a new user', function () {
    $this->seed();

    Livewire::test('auth.register')
        ->set('name', 'Test User')
        ->set('email', 'newuser@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertRedirect(route('verification.notice'));

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
});
