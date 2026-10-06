<?php

use App\Models\User;

use function Pest\Laravel\get;

it('renders the dashboard component', function () {
    $this->seed();

    $user = User::where('email', 'user@example.com')->firstOrFail();

    $this->actingAs($user);

    $response = get('/dashboard');

    $response->assertStatus(200);
});
