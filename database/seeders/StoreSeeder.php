<?php

namespace Database\Seeders;

use App\Enums\StoreStatus;
use App\Enums\UserRole;
use App\Models\Store;
use App\Models\User;
use App\Support\PlaceholderImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class StoreSeeder extends Seeder
{
    /**
     * @return array<int, array{name: string, owner: string, email: string, city: string, category: string, status: StoreStatus, description: string}>
     */
    public static function data(): array
    {
        return [
            ['name' => 'نور للإلكترونيات', 'owner' => 'نور محمود', 'email' => 'seller@souqna.test', 'city' => 'القاهرة', 'category' => 'electronics', 'status' => StoreStatus::Approved, 'description' => 'أجهزة إلكترونية أصلية بضمان محلي، سماعات وساعات ذكية وشواحن سريعة.'],
            ['name' => 'تك زون', 'owner' => 'أحمد سامي', 'email' => 'ahmed.samy@souqna.test', 'city' => 'الإسكندرية', 'category' => 'electronics', 'status' => StoreStatus::Approved, 'description' => 'كل ما يخص الكمبيوتر والإكسسوارات، أسعار تنافسية وشحن سريع.'],
            ['name' => 'أزياء ليلى', 'owner' => 'ليلى حسن', 'email' => 'laila.hassan@souqna.test', 'city' => 'القاهرة', 'category' => 'fashion', 'status' => StoreStatus::Approved, 'description' => 'ملابس نسائية عصرية بقطن مصري عالي الجودة.'],
            ['name' => 'ستايل هوم', 'owner' => 'كريم فؤاد', 'email' => 'karim.fouad@souqna.test', 'city' => 'الجيزة', 'category' => 'fashion', 'status' => StoreStatus::Approved, 'description' => 'أحذية وحقائب وإكسسوارات لكل أفراد الأسرة.'],
            ['name' => 'بيتك أحلى', 'owner' => 'منى عبد الله', 'email' => 'mona.abdullah@souqna.test', 'city' => 'المنصورة', 'category' => 'home-kitchen', 'status' => StoreStatus::Approved, 'description' => 'مستلزمات المنزل والمطبخ وتجهيزات العرائس.'],
            ['name' => 'مطبخ ستور', 'owner' => 'هشام رأفت', 'email' => 'hisham.raafat@souqna.test', 'city' => 'طنطا', 'category' => 'home-kitchen', 'status' => StoreStatus::Approved, 'description' => 'أدوات مطبخ وأجهزة صغيرة بأسعار الجملة.'],
            ['name' => 'جمالك', 'owner' => 'سارة إبراهيم', 'email' => 'sara.ibrahim@souqna.test', 'city' => 'القاهرة', 'category' => 'beauty', 'status' => StoreStatus::Approved, 'description' => 'عناية بالبشرة والشعر ومنتجات أصلية 100%.'],
            ['name' => 'رشاقة سبورت', 'owner' => 'محمود علي', 'email' => 'mahmoud.ali@souqna.test', 'city' => 'الإسكندرية', 'category' => 'sports', 'status' => StoreStatus::Approved, 'description' => 'أدوات رياضية وأجهزة لياقة للمنزل والجيم.'],
            ['name' => 'عالم الأطفال', 'owner' => 'دينا يوسف', 'email' => 'dina.youssef@souqna.test', 'city' => 'أسيوط', 'category' => 'toys', 'status' => StoreStatus::Approved, 'description' => 'ألعاب تعليمية وآمنة للأطفال من سن 3 سنوات.'],
            ['name' => 'دار الكتب', 'owner' => 'يوسف الشريف', 'email' => 'youssef.sherif@souqna.test', 'city' => 'القاهرة', 'category' => 'books', 'status' => StoreStatus::Approved, 'description' => 'كتب عربية وأجنبية وكل الأدوات المكتبية.'],
            ['name' => 'سوق الخير', 'owner' => 'عبد الرحمن ماهر', 'email' => 'abdulrahman.maher@souqna.test', 'city' => 'الفيوم', 'category' => 'grocery', 'status' => StoreStatus::Approved, 'description' => 'منتجات غذائية طبيعية من المزرعة إلى بيتك.'],
            ['name' => 'إلكترو مارت', 'owner' => 'طارق منير', 'email' => 'tarek.mounir@souqna.test', 'city' => 'بورسعيد', 'category' => 'electronics', 'status' => StoreStatus::Pending, 'description' => 'متجر جديد للإلكترونيات ينتظر اعتماد الإدارة.'],
            ['name' => 'جمال بلس', 'owner' => 'هبة سمير', 'email' => 'heba.samir@souqna.test', 'city' => 'الإسكندرية', 'category' => 'beauty', 'status' => StoreStatus::Suspended, 'description' => 'متجر موقوف مؤقتًا لمراجعة سياسات المنتجات.'],
        ];
    }

    public function run(): void
    {
        $logoDir = public_path('images/stores');
        File::ensureDirectoryExists($logoDir);

        foreach (self::data() as $index => $row) {
            $user = User::updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['owner'],
                    'password' => Hash::make('password'),
                    'role' => UserRole::Seller,
                    'phone' => '010'.str_pad((string) (10000000 + $index), 8, '0', STR_PAD_LEFT),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $slug = Store::makeSlug($row['name']);
            File::put($logoDir.'/'.$slug.'.svg', PlaceholderImage::logo($slug, $index));

            Store::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $row['name'],
                    'slug' => $slug,
                    'description' => $row['description'],
                    'logo_path' => 'images/stores/'.$slug.'.svg',
                    'phone' => $user->phone,
                    'city' => $row['city'],
                    'status' => $row['status'],
                    'commission_rate' => 10,
                    'approved_at' => $row['status'] === StoreStatus::Approved ? now()->subDays(30 - $index) : null,
                ]
            );
        }
    }
}
