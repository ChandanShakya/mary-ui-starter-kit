<?php

use App\Models\User;

use function Pest\Laravel\get;

it('renders the profile component', function () {
    $this->seed();

    $user = User::where('email', 'user@example.com')->firstOrFail();

    $this->actingAs($user);

    $response = get('/profile');

    $response->assertStatus(200);
});
