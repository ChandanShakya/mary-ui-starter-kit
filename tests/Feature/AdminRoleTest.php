<?php

use App\Models\User;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

it('uses the configured admin role for routes and seeded users', function () {
    config()->set('mary.roles.admin', 'superadmin');

    app('router')->setRoutes(new RouteCollection);
    require base_path('routes/web.php');
    app('router')->getRoutes()->refreshNameLookups();

    $middleware = Route::getRoutes()->getByName('admin.users.index')->gatherMiddleware();

    expect($middleware)->toContain('role:superadmin');

    $this->seed();

    expect(Role::where('name', 'superadmin')->exists())->toBeTrue();
    expect(Role::where('name', 'admin')->exists())->toBeFalse();

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    $user = User::where('email', 'user@example.com')->firstOrFail();

    expect($admin->hasRole('superadmin'))->toBeTrue();
    expect($user->hasRole('superadmin'))->toBeFalse();
});
