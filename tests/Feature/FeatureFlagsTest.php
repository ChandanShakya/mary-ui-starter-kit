<?php

use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;

function loadWebRoutesWithConfig(array $config): void
{
    config()->set($config);

    app('router')->setRoutes(new RouteCollection);

    require base_path('routes/web.php');

    app('router')->getRoutes()->refreshNameLookups();
}

it('disables email verification and admin routes when flags are off', function () {
    loadWebRoutesWithConfig([
        'mary.features.email_verification' => false,
        'mary.features.admin_panel' => false,
    ]);

    expect(Route::has('verification.notice'))->toBeFalse();
    expect(Route::has('verification.verify'))->toBeFalse();
    expect(Route::has('admin.users.index'))->toBeFalse();
    expect(Route::has('dashboard'))->toBeTrue();
});

it('keeps admin routes without verification when only email verification is off', function () {
    loadWebRoutesWithConfig([
        'mary.features.email_verification' => false,
        'mary.features.admin_panel' => true,
    ]);

    expect(Route::has('verification.notice'))->toBeFalse();

    $middleware = Route::getRoutes()->getByName('admin.users.index')->gatherMiddleware();

    expect($middleware)->toContain('role:admin')->not->toContain('verified');
});
