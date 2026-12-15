<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BuyerSeeder extends Seeder
{
    public static function data(): array
    {
        return [
            ['name' => 'محمود عبد الرحمن', 'email' => 'buyer@souqna.test', 'city' => 'القاهرة', 'area' => 'المعادي', 'street' => 'شارع 9', 'building' => '12'],
            ['name' => 'هند مصطفى', 'email' => 'hend.mostafa@souqna.test', 'city' => 'الإسكندرية', 'area' => 'سموحة', 'street' => 'شارع فوزي معاذ', 'building' => '8'],
            ['name' => 'عمر خالد', 'email' => 'omar.khaled@souqna.test', 'city' => 'الجيزة', 'area' => 'الدقي', 'street' => 'شارع التحرير', 'building' => '31'],
            ['name' => 'ياسمين طارق', 'email' => 'yasmin.tarek@souqna.test', 'city' => 'القاهرة', 'area' => 'مدينة نصر', 'street' => 'عباس العقاد', 'building' => '45'],
            ['name' => 'مصطفى عادل', 'email' => 'mostafa.adel@souqna.test', 'city' => 'المنصورة', 'area' => 'المشاية', 'street' => 'شارع الجيش', 'building' => '7'],
            ['name' => 'نورهان سيد', 'email' => 'nourhan.sayed@souqna.test', 'city' => 'طنطا', 'area' => 'البحر', 'street' => 'شارع سعيد', 'building' => '22'],
        ];
    }

    public function run(): void
    {
        foreach (self::data() as $index => $row) {
            $user = User::updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'password' => Hash::make('password'),
                    'role' => UserRole::Buyer,
                    'phone' => '011'.str_pad((string) (20000000 + $index), 8, '0', STR_PAD_LEFT),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            Address::updateOrCreate(
                ['user_id' => $user->id, 'label' => 'المنزل'],
                [
                    'recipient_name' => $row['name'],
                    'phone' => $user->phone,
                    'city' => $row['city'],
                    'area' => $row['area'],
                    'street' => $row['street'],
                    'building' => $row['building'],
                    'is_default' => true,
                ]
            );
        }
    }
}
