<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            "user-list",
            "user-create",
            "user-delete",
            "user-edit",

        ];

        foreach ($permissions as $key => $permission) {
            Permission::create(['name' => $permission]);
        }

    }
}
