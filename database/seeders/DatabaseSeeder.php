<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed a complete demo marketplace: categories, sellers with stores, the
     * catalogue, buyers with addresses, and a history of orders.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@souqna.test'],
            [
                'name' => 'إدارة سوقنا',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'phone' => '01000000000',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $this->call([
            CategorySeeder::class,
            StoreSeeder::class,
            ProductSeeder::class,
            BuyerSeeder::class,
            DemoOrderSeeder::class,
        ]);

        $this->command?->info('Demo data ready. Logins: admin@souqna.test / seller@souqna.test / buyer@souqna.test (password: password)');
    }
}
