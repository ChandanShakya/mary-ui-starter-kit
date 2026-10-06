<?php

use App\Models\User;

use function Pest\Laravel\get;

it('renders the users component', function () {
    $this->seed();

    $admin = User::where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($admin);

    $response = get('/admin/users');

    $response->assertStatus(200);
});
