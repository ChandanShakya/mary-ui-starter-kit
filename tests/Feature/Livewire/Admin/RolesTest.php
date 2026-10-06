<?php

use App\Models\User;

use function Pest\Laravel\get;

it('renders the roles component', function () {
    $this->seed();

    $admin = User::where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($admin);

    $response = get('/admin/roles');

    $response->assertStatus(200);
});
