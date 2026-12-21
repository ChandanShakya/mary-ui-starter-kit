<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

return new class() extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            DefaultUsersSeeder::class,
        ]);
    }
};