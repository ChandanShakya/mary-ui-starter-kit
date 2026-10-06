<?php

use App\Models\User;

use function Pest\Laravel\get;

it('logs the user out', function () {
    $this->seed();

    $user = User::where('email', 'user@example.com')->firstOrFail();

    $this->actingAs($user);

    $response = get('/logout');

    $response->assertRedirect('/');
    $this->assertGuest();
});
