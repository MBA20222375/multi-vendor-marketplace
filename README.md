# سوقنا — منصة تسوق متعددة البائعين

سوق إلكتروني كامل مبني بـ Laravel و Livewire: عدة بائعين، كل بائع يدير متجره ومنتجاته ومخزونه وطلباته بنفسه، والإدارة تعتمد المتاجر والمنتجات قبل النشر. الواجهة عربية بالكامل (RTL)، ومعها REST API.

![الصفحة الرئيسية](docs/screenshots/01-home.png)

---

## المحتويات

- [التقنيات](#التقنيات)
- [المزايا حسب الدور](#المزايا-حسب-الدور)
- [التشغيل خطوة بخطوة](#التشغيل-خطوة-بخطوة)
- [حسابات تجريبية](#حسابات-تجريبية)
- [REST API](#rest-api)
- [الاختبارات](#الاختبارات)
- [بنية الكود](#بنية-الكود)
- [ما لم يتم بناؤه](#ما-لم-يتم-بناؤه)
- [English summary](#english-summary)

## التقنيات

| الطبقة | التقنية |
| --- | --- |
| الخلفية | Laravel 13.46 (PHP 8.4) |
| الواجهة | Livewire 4 + Blade + Alpine (المرفق مع Livewire) |
| التنسيق | Tailwind CSS 4 عبر Vite |
| قاعدة البيانات | MySQL 8 (وتعمل أيضًا على SQLite في الاختبارات) |
| المصادقة | جلسات للواجهة + Laravel Sanctum للـ API |
| الاختبارات | PHPUnit 12 (37 اختبارًا) |

## المزايا حسب الدور

### المشتري
- تصفح المنتجات مع بحث وفلاتر (الفئة، المتجر، نطاق السعر، المتوفر فقط) وترتيب وباجينيشن.
- صفحة منتج بصور ومخزون وبيانات المتجر.
- سلة تجمع منتجات من عدة بائعين، مقسّمة في العرض حسب المتجر.
- إتمام الطلب بعنوان محفوظ أو عنوان جديد، والدفع عند الاستلام.
- صفحة طلباتي، وتفاصيل كل طلب مقسّمة إلى أجزاء لكل بائع بحالة مستقلة.
- دفتر عناوين (إضافة، تعديل، حذف، تعيين الافتراضي).

### البائع
- إنشاء متجر (يدخل قائمة المراجعة) وتعديل بياناته وشعاره.
- إدارة منتجاته: إضافة، تعديل، حذف، رفع صور، متابعة المخزون، ورؤية حالة كل منتج (بانتظار الاعتماد / منشور / مرفوض مع السبب).
- طلبات متجره فقط، مع تحديث الحالة: قبول ← شحن ← تسليم، أو إلغاء (يعيد الكمية للمخزون).
- لوحة مبيعات: إجمالي المبيعات المسلّمة، عمولة المنصة، عدد الطلبات، الطلبات الجديدة، المنتجات، المخزون المنخفض، والأكثر مبيعًا.

### مدير المنصة
- اعتماد المتاجر أو إيقافها.
- اعتماد المنتجات أو رفضها بكتابة سبب يظهر للبائع.
- إدارة الفئات (إضافة، تعديل، إخفاء).
- متابعة كل الطلبات وأجزاء الطلب لكل بائع والعمولة المحتسبة.
- مؤشرات عامة: إجمالي المبيعات المسلّمة، عمولات المنصة، عدد الطلبات، المتاجر، المنتجات، العملاء.

### REST API
تسجيل ودخول بالتوكن، تصفح الفئات والمتاجر والمنتجات مع نفس الفلاتر، إنشاء طلب من السلة، ومتابعة الطلبات وتحديثها للبائع. تفاصيل في [قسم الـ API](#rest-api).

## لقطات من المشروع

| المنتجات | صفحة منتج |
| --- | --- |
| ![المنتجات](docs/screenshots/02-products.png) | ![منتج](docs/screenshots/03-product.png) |

| السلة | إتمام الطلب |
| --- | --- |
| ![السلة](docs/screenshots/06-cart.png) | ![الدفع](docs/screenshots/07-checkout.png) |

| لوحة البائع | لوحة الإدارة |
| --- | --- |
| ![البائع](docs/screenshots/09-seller-dashboard.png) | ![الإدارة](docs/screenshots/12-admin-dashboard.png) |

## التشغيل خطوة بخطوة

المتطلبات: PHP 8.3 أو أحدث مع إضافة `pdo_mysql`، Composer، MySQL 8، Node.js 20+.

```bash
# 1) الحزم
composer install
npm install

# 2) الإعدادات
cp .env.example .env
php artisan key:generate

# 3) أنشئ قاعدة بيانات باسم marketplace ثم عدّل بيانات الاتصال في .env
#    CREATE DATABASE marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 4) الجداول + بيانات تجريبية كاملة
php artisan migrate --seed

# 5) ملفات الواجهة
npm run build

# 6) التشغيل
php artisan serve
```

افتح `http://localhost:8000`.

البذور (seeders) تبني سوقًا كاملًا: 8 فئات، 13 متجرًا (11 معتمدًا، واحد بانتظار الاعتماد، وواحد موقوف)، 64 منتجًا مع صور، 6 عملاء بعناوين، و18 طلبًا حقيقيًا مولّدًا عبر نفس خدمة الشراء المستخدمة في الموقع، بحالات مختلفة لكل بائع. صور المنتجات والمتاجر تُولَّد كملفات SVG محلية عند تشغيل البذور، فلا حاجة لأي تحميل خارجي.

## حسابات تجريبية

كلمة المرور للجميع: `password`

| الدور | البريد |
| --- | --- |
| مدير المنصة | `admin@souqna.test` |
| بائع (متجر نور للإلكترونيات) | `seller@souqna.test` |
| مشتري | `buyer@souqna.test` |

بائعون آخرون بنفس كلمة المرور: `ahmed.samy@souqna.test`، `laila.hassan@souqna.test`، `mona.abdullah@souqna.test`. والبائع `tarek.mounir@souqna.test` متجره بانتظار الاعتماد لاختبار شاشة الاعتماد.

## REST API

القاعدة: `/api/v1`. أرسل `Accept: application/json`، وللمسارات المحمية `Authorization: Bearer <token>`.

| الطريقة | المسار | الوصف |
| --- | --- | --- |
| POST | `/auth/register` | إنشاء حساب (buyer أو seller) وإرجاع توكن |
| POST | `/auth/login` | تسجيل الدخول وإرجاع توكن |
| POST | `/auth/logout` | إلغاء التوكن الحالي (محمي) |
| GET | `/me` | بيانات المستخدم الحالي (محمي) |
| GET | `/categories` | الفئات مع عدد المنتجات |
| GET | `/stores` | المتاجر المعتمدة |
| GET | `/stores/{slug}` | متجر واحد |
| GET | `/products` | المنتجات (`q`, `category`, `store`, `min_price`, `max_price`, `sort`, `in_stock`, `per_page`) |
| GET | `/products/{slug}` | منتج واحد |
| GET | `/orders` | طلبات المستخدم (محمي) |
| POST | `/orders` | إنشاء طلب من السلة (`address_id`) (محمي) |
| GET | `/orders/{number}` | تفاصيل طلب (محمي) |
| GET | `/seller/orders` | طلبات متجر البائع (محمي، دور بائع) |
| PATCH | `/seller/orders/{id}` | تحديث حالة جزء الطلب (`status`) |
| GET | `/seller/products` | منتجات المتجر |
| POST | `/seller/products` | إضافة منتج (يدخل قائمة الاعتماد) |

مثال:

```bash
TOKEN=$(curl -s -X POST http://localhost:8000/api/v1/auth/login \
  -H 'Accept: application/json' \
  -d 'email=buyer@souqna.test' -d 'password=password' | jq -r .token)

curl -s http://localhost:8000/api/v1/products?category=electronics\&sort=price_asc \
  -H "Authorization: Bearer $TOKEN" -H 'Accept: application/json'
```

## الاختبارات

```bash
php artisan test
```

37 اختبارًا تغطي: التسجيل والدخول وصلاحيات الأدوار، إخفاء المنتجات غير المعتمدة، الفلاتر، السلة، تقسيم الطلب على البائعين وخصم المخزون، انتقالات حالة الطلب وتزامن حالة الطلب الأب، اعتماد المتاجر والمنتجات، وواجهات الـ API. الاختبارات تعمل على SQLite في الذاكرة (`phpunit.xml`) فلا تحتاج قاعدة بيانات منفصلة.

## بنية الكود

```
app/
├── Enums/            حالات المستخدم والمتجر والمنتج والطلب (مع تسميات عربية)
├── Livewire/
│   ├── Storefront/   قائمة المنتجات، السلة، إتمام الطلب، زر الإضافة
│   ├── Seller/       لوحة البائع، المنتجات، الطلبات، بيانات المتجر
│   ├── Admin/        لوحة الإدارة، المتاجر، المنتجات، الفئات، الطلبات
│   └── Account/      دفتر العناوين
├── Http/
│   ├── Controllers/  المصادقة، صفحات المتجر، و Api/V1
│   ├── Middleware/   EnsureUserHasRole
│   └── Resources/    موارد الـ API
├── Models/           User, Store, Category, Product, Cart, Order, SellerOrder…
└── Support/          Checkout (تقسيم الطلب)، Money، PlaceholderImage
database/
├── migrations/       users, stores, categories, products, carts, orders…
└── seeders/          بيانات تجريبية كاملة
```

أهم قرار في التصميم: الطلب الواحد يُقسَّم إلى `seller_orders`، جزء لكل بائع، بحالة مستقلة وعمولة محسوبة من نسبة المتجر، وحالة الطلب الأب تُشتق من حالات الأجزاء.

## ما لم يتم بناؤه

حتى لا يكون في هذا الملف ما يوحي بمزايا غير موجودة:

- **لا بوابة دفع حقيقية.** طريقة الدفع الوحيدة هي الدفع عند الاستلام، والعمولة تُحسب وتُعرض فقط ولا تُحوَّل لأي جهة.
- **لا تحويل أموال للبائعين.** لا توجد مدفوعات أو تسويات أو فواتير عمولة، فقط احتساب العمولة في التقارير.
- **لا شحن حقيقي.** الشحن قيمة ثابتة لكل بائع (`SHOP_SHIPPING_PER_STORE`) ولا يوجد تكامل مع شركات شحن أو تتبع.
- **لا إشعارات.** لا بريد ولا رسائل ولا Queue Jobs للتنبيه بحالة الطلب.
- **لا تقييمات ولا مراجعات للمنتجات، ولا كوبونات، ولا قوائم رغبات.**
- **لا صفحة إدارة مستخدمين كاملة.** الإدارة تعرض المستخدمين ضمن المؤشرات فقط، ولا تدير حساباتهم.
- **الواجهة عربية فقط.** لا يوجد مبدّل لغة إنجليزي، وإن كانت حقول المنتجات والفئات تحمل اسمًا إنجليزيًا يستخدمه الـ API.
- **لا Docker ولا CI.** التشغيل محلي كما في الخطوات أعلاه.
- **لا استضافة.** لا يوجد رابط تجربة مباشر.

## English summary

**Souqna** is a complete multi-vendor marketplace built with Laravel 13 and Livewire 4, with an Arabic RTL interface and a token-authenticated REST API.

Sellers open a store, wait for admin approval, manage products and stock, and handle their own slice of every order. Admins approve stores and products, manage categories, and follow orders and commission. Buyers browse with search and filters, keep a multi-seller cart, check out with a saved address (cash on delivery), and follow each seller's part of the order separately.

Key design point: one order is split into one `seller_orders` row per seller, each with its own status, shipping charge and commission; the parent order status is derived from those parts.

Stack: Laravel 13.46 (PHP 8.4), Livewire 4, Tailwind CSS 4 + Vite, MySQL 8 (SQLite for tests), Sanctum. 37 PHPUnit tests.

Setup: `composer install`, `npm install`, `cp .env.example .env`, `php artisan key:generate`, create a `marketplace` MySQL database, `php artisan migrate --seed`, `npm run build`, `php artisan serve`.

Demo accounts (password `password`): `admin@souqna.test`, `seller@souqna.test`, `buyer@souqna.test`.

Not built: real payment gateway, seller payouts, real shipping integration, email/queue notifications, product reviews, coupons, wishlists, a full user-management screen, an English UI toggle, Docker/CI, or a live hosted demo.
