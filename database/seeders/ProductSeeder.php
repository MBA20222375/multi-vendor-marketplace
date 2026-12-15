<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Support\PlaceholderImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    /**
     * Demo catalogue: [Arabic name, English name, price, stock, featured].
     */
    public static function data(): array
    {
        return [
            'electronics' => [
                ['سماعات لاسلكية بتقنية عزل الضوضاء', 'Wireless Noise-Cancelling Earbuds', 899, 40, true],
                ['شاحن سريع 65 واط', '65W Fast Charger', 349, 80],
                ['ساعة ذكية بشاشة أموليد', 'AMOLED Smart Watch', 1450, 25, true],
                ['باور بانك 20000 مللي أمبير', '20000mAh Power Bank', 599, 60],
                ['كيبورد ميكانيكي بإضاءة خلفية', 'Backlit Mechanical Keyboard', 1250, 18],
                ['شاشة 24 بوصة فل اتش دي', '24 Inch Full HD Monitor', 4200, 9],
                ['مكبر صوت بلوتوث مقاوم للماء', 'Waterproof Bluetooth Speaker', 749, 33],
                ['كاميرا ويب بدقة 1080p', '1080p Webcam', 460, 44],
            ],
            'fashion' => [
                ['قميص قطني كلاسيك', 'Classic Cotton Shirt', 320, 70],
                ['جاكيت جينز رجالي', 'Mens Denim Jacket', 780, 22],
                ['فستان صيفي منقوش', 'Printed Summer Dress', 650, 35, true],
                ['حذاء رياضي خفيف', 'Lightweight Sneakers', 990, 28],
                ['حقيبة يد جلد طبيعي', 'Leather Handbag', 540, 16],
                ['بنطلون تشينو قطن', 'Cotton Chino Pants', 430, 48],
                ['عباية كلاسيك مطرزة', 'Embroidered Classic Abaya', 850, 20],
                ['وشاح حرير مطبوع', 'Printed Silk Scarf', 220, 55],
            ],
            'home-kitchen' => [
                ['طقم أواني طهي 10 قطع', '10 Piece Cookware Set', 1290, 14, true],
                ['ماكينة قهوة إسبريسو', 'Espresso Coffee Machine', 1850, 11],
                ['سجادة صلاة مبطنة', 'Padded Prayer Rug', 180, 90],
                ['طقم مفارش سرير قطن', 'Cotton Bedding Set', 720, 26],
                ['مكنسة كهربائية 2000 واط', '2000W Vacuum Cleaner', 2400, 8],
                ['منظم أدراج المطبخ', 'Kitchen Drawer Organizer', 260, 65],
                ['خلاط كهربائي 600 واط', '600W Electric Blender', 890, 19],
                ['طقم أكواب زجاج 6 قطع', '6 Piece Glass Mug Set', 240, 72],
            ],
            'beauty' => [
                ['سيروم فيتامين سي مركز', 'Vitamin C Concentrated Serum', 340, 58, true],
                ['كريم مرطب للبشرة الجافة', 'Dry Skin Moisturizer', 210, 64],
                ['مجموعة عناية بالشعر', 'Hair Care Set', 480, 30],
                ['عطر شرقي فاخر 100 مل', 'Luxury Oriental Perfume 100ml', 1250, 17],
                ['طقم فرش مكياج 12 قطعة', '12 Piece Makeup Brush Set', 390, 42],
                ['ماسك طين طبيعي', 'Natural Clay Mask', 150, 88],
                ['زيت أرغان مغربي أصلي', 'Pure Moroccan Argan Oil', 270, 51],
                ['جهاز تنظيف البشرة', 'Facial Cleansing Device', 690, 23],
            ],
            'sports' => [
                ['دمبل 10 كجم قابل للتعديل', 'Adjustable 10kg Dumbbell', 450, 24],
                ['حصيرة يوغا مانعة للانزلاق', 'Non Slip Yoga Mat', 220, 60],
                ['حبل مقاومة 5 مستويات', '5 Level Resistance Bands', 160, 75],
                ['ساعة لياقة رياضية', 'Fitness Tracker Watch', 780, 31, true],
                ['زجاجة مياه رياضية 1 لتر', '1L Sports Water Bottle', 120, 120],
                ['حقيبة جيم متعددة الجيوب', 'Multi Pocket Gym Bag', 390, 37],
                ['كرة قدم مقاس 5', 'Size 5 Football', 310, 40],
                ['قفازات رفع أثقال', 'Weight Lifting Gloves', 190, 66],
            ],
            'toys' => [
                ['مكعبات بناء 500 قطعة', '500 Piece Building Blocks', 420, 29, true],
                ['عروسة قماش ناعمة', 'Soft Plush Doll', 190, 54],
                ['سيارة تحكم عن بعد', 'Remote Control Car', 560, 21],
                ['بازل 500 قطعة', '500 Piece Puzzle', 210, 47],
                ['طقم صلصال آمن للأطفال', 'Safe Play Dough Set', 150, 83],
                ['لعبة تعليمية للأرقام', 'Numbers Learning Toy', 175, 61],
                ['دراجة أطفال 14 بوصة', '14 Inch Kids Bicycle', 1600, 7],
                ['مسرح عرائس خشبي', 'Wooden Puppet Theatre', 340, 15],
            ],
            'books' => [
                ['رواية عربية حديثة', 'Modern Arabic Novel', 180, 50],
                ['كتاب تطوير الذات', 'Self Development Book', 145, 74],
                ['موسوعة تاريخ مصر', 'History of Egypt Encyclopedia', 460, 18, true],
                ['دفتر ملاحظات جلدي', 'Leather Notebook', 210, 66],
                ['قصة أطفال مصورة', 'Illustrated Kids Story', 95, 95],
                ['كتاب طبخ شرقي', 'Oriental Cookbook', 260, 33],
                ['كتاب أساسيات PHP و Laravel', 'PHP and Laravel Basics Book', 380, 26],
                ['أطلس جغرافي مصور', 'Illustrated Geographic Atlas', 320, 22],
            ],
            'grocery' => [
                ['عسل جبلي طبيعي 1 كجم', 'Natural Mountain Honey 1kg', 420, 34, true],
                ['زيت زيتون بكر ممتاز 1 لتر', 'Extra Virgin Olive Oil 1L', 280, 58],
                ['تمر مجدول 1 كجم', 'Medjool Dates 1kg', 240, 44],
                ['قهوة عربية محمصة 500 جم', 'Roasted Arabic Coffee 500g', 190, 70],
                ['مكسرات مشكلة 1 كجم', 'Mixed Nuts 1kg', 380, 39],
                ['أرز مصري درجة أولى 5 كجم', 'Egyptian Rice 5kg', 150, 96],
                ['جبنة قديمة 1 كجم', 'Aged Cheese 1kg', 220, 41],
                ['شاي أسود فاخر 400 جم', 'Premium Black Tea 400g', 110, 110],
            ],
        ];
    }

    public function run(): void
    {
        $imageDir = public_path('images/products');
        File::ensureDirectoryExists($imageDir);

        $storesByCategory = [
            'electronics' => ['نور للإلكترونيات', 'تك زون'],
            'fashion' => ['أزياء ليلى', 'ستايل هوم'],
            'home-kitchen' => ['بيتك أحلى', 'مطبخ ستور'],
            'beauty' => ['جمالك'],
            'sports' => ['رشاقة سبورت'],
            'toys' => ['عالم الأطفال'],
            'books' => ['دار الكتب'],
            'grocery' => ['سوق الخير'],
        ];

        $pendingStore = Store::where('name', 'إلكترو مارت')->first();
        $index = 0;

        foreach (self::data() as $categorySlug => $products) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            $stores = Store::whereIn('name', $storesByCategory[$categorySlug])->orderBy('id')->get();

            foreach ($products as $position => $row) {
                [$nameAr, $nameEn, $price, $stock] = $row;
                $store = $stores[$position % $stores->count()];
                $slug = Product::makeSlug($nameEn);
                $isFeatured = ! empty($row[4]);

                File::put($imageDir.'/'.$slug.'.svg', PlaceholderImage::product($slug, $index));

                $product = Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'store_id' => $store->id,
                        'category_id' => $category->id,
                        'name_ar' => $nameAr,
                        'name_en' => $nameEn,
                        'description' => $nameAr.' — منتج أصلي بضمان، يُشحن من '.$store->name.' داخل مصر خلال 2 إلى 5 أيام عمل.',
                        'sku' => strtoupper(substr(str_replace('-', '', $categorySlug), 0, 3)).'-'.str_pad((string) (++$index), 4, '0', STR_PAD_LEFT),
                        'price' => $price,
                        'compare_price' => $isFeatured ? round($price * 1.2, 2) : null,
                        'stock' => $stock,
                        'status' => ProductStatus::Approved,
                        'is_featured' => $isFeatured,
                        'sales_count' => 0,
                    ]
                );

                $product->images()->updateOrCreate(
                    ['path' => 'images/products/'.$slug.'.svg'],
                    ['sort_order' => 0]
                );
            }
        }

        $pendingProducts = [
            ['لابتوب أعمال 14 بوصة', 'Business Laptop 14 Inch', 18500, 5],
            ['تابلت 10 بوصة', 'Tablet 10 Inch', 6200, 12],
            ['سماعة رأس للألعاب', 'Gaming Headset', 1100, 20],
        ];

        foreach ($pendingProducts as $position => $row) {
            [$nameAr, $nameEn, $price, $stock] = $row;
            $slug = Product::makeSlug($nameEn);
            File::put($imageDir.'/'.$slug.'.svg', PlaceholderImage::product($slug, $position + 1));

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'store_id' => $pendingStore->id,
                    'category_id' => Category::where('slug', 'electronics')->value('id'),
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                    'description' => $nameAr.' — بانتظار مراجعة الإدارة قبل النشر.',
                    'sku' => 'ELC-P'.str_pad((string) ($position + 1), 3, '0', STR_PAD_LEFT),
                    'price' => $price,
                    'stock' => $stock,
                    'status' => ProductStatus::Pending,
                ]
            );

            $product->images()->updateOrCreate(
                ['path' => 'images/products/'.$slug.'.svg'],
                ['sort_order' => 0]
            );
        }

        File::put($imageDir.'/placeholder.svg', PlaceholderImage::product('placeholder', 5));
        File::put(public_path('images/stores/placeholder.svg'), PlaceholderImage::logo('placeholder', 2));
    }
}
