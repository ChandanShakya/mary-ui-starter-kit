<?php

use App\Models\User;

use function Pest\Laravel\get;

it('renders the permissions component', function () {
    $this->seed();

    $admin = User::where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($admin);

    $response = get('/admin/permissions');

    $response->assertStatus(200);
});
