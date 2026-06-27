<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;


class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('DEFAULT_ADMIN_EMAIL', 'admin@example.com');
        $adminName = env('DEFAULT_ADMIN_NAME', 'Admin');
        $adminPassword = env('DEFAULT_ADMIN_PASSWORD', 'password');

        // Ensure roles exist
        $adminRole = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        // Ensure balance exists if column was added by migration
        // (avoid relying on undefined property)
        if (!property_exists($user = new User(), 'balance')) {
            // no-op
        }


        $user = User::firstOrCreate([
            'email' => $adminEmail,
        ], [
            'name' => $adminName,
            'password' => bcrypt($adminPassword),
        ]);

        if (!$user->hasRole($adminRole->name)) {
            $user->assignRole($adminRole->name);
        }

        // Ensure balance exists if column was added by migration
        if ($user->balance === null) {
            $user->balance = 0;
            $user->save();
        }
    }
}

