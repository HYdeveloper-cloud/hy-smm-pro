<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customerRole = Role::firstOrCreate([
            'name' => 'Customer',
            'guard_name' => 'web',
        ]);

        // Create 1 default customer so orders can be generated immediately when services are added.
        User::firstOrCreate(
            ['email' => env('DEFAULT_CUSTOMER_EMAIL', 'customer@example.com')],
            [
                'name' => env('DEFAULT_CUSTOMER_NAME', 'Customer'),
                'password' => bcrypt(env('DEFAULT_CUSTOMER_PASSWORD', 'password')),
            ]
        );

        $user = User::where('email', env('DEFAULT_CUSTOMER_EMAIL', 'customer@example.com'))->first();

        if ($user && !$user->hasRole($customerRole->name)) {
            $user->assignRole($customerRole->name);
        }

        if ($user && $user->balance === null) {
            $user->balance = 0;
            $user->save();
        }
    }
}

