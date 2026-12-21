<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('seeds no duplicates when run twice', function () {
    $this->seed();
    $this->seed();

    expect(User::count())->toBe(2);
    expect(Role::count())->toBe(2);
    expect(Permission::count())->toBe(13);
    expect(DB::table('model_has_roles')->count())->toBe(2);
    expect(DB::table('role_has_permissions')->count())->toBe(14);
});
