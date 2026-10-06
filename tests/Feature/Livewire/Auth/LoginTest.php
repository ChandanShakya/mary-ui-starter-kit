<?php

use Livewire\Livewire;

use function Pest\Laravel\get;

it('renders the login component', function () {
    $response = get('/login');
    $response->assertStatus(200);
    $response->assertSee('Enter your credentials to access your account');
});

it('validates login inputs', function () {
    Livewire::test('auth.login')
        ->set('email', '')
        ->set('password', '')
        ->call('login')
        ->assertHasErrors(['email', 'password']);
});

it('logs in with valid credentials', function () {
    $this->seed();

    Livewire::test('auth.login')
        ->set('email', 'user@example.com')
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect('/');

    $this->assertAuthenticated();
});
