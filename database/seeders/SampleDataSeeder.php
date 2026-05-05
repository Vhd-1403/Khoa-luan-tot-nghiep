<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Truncate existing tables to start fresh
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
        DB::table('variant_attribute_values')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('products')->truncate();
        DB::table('categories')->truncate();
        DB::table('brands')->truncate();
        DB::table('attributes')->truncate();
        DB::table('attribute_values')->truncate();
        DB::table('users')->truncate();
        DB::table('suppliers')->truncate();
        DB::table('settings')->truncate();
        DB::table('roles')->truncate();
        DB::table('banners')->truncate();
        DB::table('blogs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Users
        $adminId = DB::table('users')->insertGetId([
            'role_id' => 1,
            'name' => 'Admin Hệ Thống',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'phone' => '0988888888',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userIds = [];
        for ($i = 1; $i <= 5; $i++) {
            $userIds[] = DB::table('users')->insertGetId([
                'name' => 'Khách hàng ' . $i,
                'email' => 'user' . $i . '@gmail.com',
                'password' => Hash::make('12345678'),
                'phone' => '091234567' . $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Categories with Icons
        $categories = [
            'Điện thoại - Máy tính bảng' => ['slug' => 'smartphone-tablet', 'icon' => 'fas fa-mobile-screen-button'],
            'Laptop - Thiết bị IT' => ['slug' => 'laptop-it', 'icon' => 'fas fa-laptop'],
            'Máy ảnh - Quay phim' => ['slug' => 'camera', 'icon' => 'fas fa-camera'],
            'Âm thanh - Tai nghe' => ['slug' => 'audio', 'icon' => 'fas fa-headphones'],
            'Điện gia dụng' => ['slug' => 'appliances', 'icon' => 'fas fa-plug'],
            'Đồng hồ - Smartwatch' => ['slug' => 'watch', 'icon' => 'fas fa-clock'],
            'Phụ kiện - GEAR' => ['slug' => 'accessories', 'icon' => 'fas fa-keyboard'],
            'Gia dụng - Sức khỏe' => ['slug' => 'health', 'icon' => 'fas fa-heart-pulse'],
        ];
        $categoryIds = [];
        $pos = 1;
        foreach ($categories as $name => $data) {
            $categoryIds[$data['slug']] = DB::table('categories')->insertGetId([
                'name' => $name,
                'slug' => $data['slug'],
                'icon' => $data['icon'],
                'position' => $pos++,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3. Brands
        $brands = [
            'Apple' => 'apple',
            'Samsung' => 'samsung',
            'Dell' => 'dell',
            'Sony' => 'sony',
            'Logitech' => 'logitech',
            'Xiaomi' => 'xiaomi',
            'ASUS' => 'asus',
            'Lenovo' => 'lenovo',
        ];
        $brandIds = [];
        foreach ($brands as $name => $slug) {
            $brandIds[$slug] = DB::table('brands')->insertGetId([
                'name' => $name,
                'slug' => $slug,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Attributes & Values
        $colorId = DB::table('attributes')->insertGetId(['name' => 'Màu sắc', 'created_at' => now()]);
        $storageId = DB::table('attributes')->insertGetId(['name' => 'Dung lượng', 'created_at' => now()]);

        $black = DB::table('attribute_values')->insertGetId(['attribute_id' => $colorId, 'value' => 'Titan Đen', 'created_at' => now()]);
        $white = DB::table('attribute_values')->insertGetId(['attribute_id' => $colorId, 'value' => 'Titan Trắng', 'created_at' => now()]);
        $gold = DB::table('attribute_values')->insertGetId(['attribute_id' => $colorId, 'value' => 'Titan Tự Nhiên', 'created_at' => now()]);
        $s256 = DB::table('attribute_values')->insertGetId(['attribute_id' => $storageId, 'value' => '256GB', 'created_at' => now()]);
        $s512 = DB::table('attribute_values')->insertGetId(['attribute_id' => $storageId, 'value' => '512GB', 'created_at' => now()]);
        $s1tb = DB::table('attribute_values')->insertGetId(['attribute_id' => $storageId, 'value' => '1TB', 'created_at' => now()]);

        // 5. Products & Variants with Realistic Images (Placeholder URLs)
        $productsData = [
            [
                'name' => 'iPhone 15 Pro Max Chính hãng VN/A', 'slug' => 'iphone-15-pro-max', 
                'cat' => 'smartphone-tablet', 'brand' => 'apple', 'price' => 34990000, 'buy' => 30000000, 'stock' => 50,
                'thumb' => 'https://picsum.photos/seed/iphone15/500/500', 
                'variants' => [
                    ['price' => 34990000, 'sale' => 31990000, 'attrs' => [$black, $s256]],
                    ['price' => 38990000, 'sale' => 35990000, 'attrs' => [$white, $s512]],
                    ['price' => 42990000, 'sale' => 39990000, 'attrs' => [$gold, $s1tb]],
                ]
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra 12GB/256GB', 'slug' => 'samsung-s24-ultra',
                'cat' => 'smartphone-tablet', 'brand' => 'samsung', 'price' => 29990000, 'buy' => 25000000, 'stock' => 30,
                'thumb' => 'https://picsum.photos/seed/s24/500/500',
                'variants' => [
                    ['price' => 29990000, 'sale' => 26990000, 'attrs' => [$black, $s256]],
                ]
            ],
            [
                'name' => 'Laptop ASUS ROG Strix G16 G614JV-N3110W', 'slug' => 'asus-rog-strix-g16',
                'cat' => 'laptop-it', 'brand' => 'asus', 'price' => 35990000, 'buy' => 30000000, 'stock' => 10,
                'thumb' => 'https://picsum.photos/seed/rog/500/500',
                'variants' => [
                    ['price' => 35990000, 'sale' => 33490000, 'attrs' => [$black]],
                ]
            ],
            [
                'name' => 'Tai nghe Sony WH-1000XM5 Chống ồn', 'slug' => 'sony-wh-1000xm5',
                'cat' => 'audio', 'brand' => 'sony', 'price' => 8490000, 'buy' => 6000000, 'stock' => 100,
                'thumb' => 'https://picsum.photos/seed/sony耳机/500/500',
                'variants' => [
                    ['price' => 8490000, 'sale' => 7490000, 'attrs' => [$black]],
                    ['price' => 8490000, 'sale' => 7490000, 'attrs' => [$white]],
                ]
            ],
            [
                'name' => 'MacBook Pro 14 inch M3 Pro (11-core CPU, 14-core GPU, 18GB, 512GB)', 'slug' => 'macbook-m3-pro',
                'cat' => 'laptop-it', 'brand' => 'apple', 'price' => 49990000, 'buy' => 45000000, 'stock' => 15,
                'thumb' => 'https://picsum.photos/seed/macbook/500/500',
                'variants' => [
                    ['price' => 49990000, 'sale' => 46490000, 'attrs' => [$black, $s512]],
                ]
            ],
            [
                'name' => 'Chuột không dây Logitech MX Master 3S', 'slug' => 'mx-master-3s',
                'cat' => 'accessories', 'brand' => 'logitech', 'price' => 2490000, 'buy' => 1800000, 'stock' => 200,
                'thumb' => 'https://picsum.photos/seed/logitech/500/500',
                'variants' => [
                    ['price' => 2490000, 'sale' => 2190000, 'attrs' => [$black]],
                    ['price' => 2490000, 'sale' => 2190000, 'attrs' => [$white]],
                ]
            ],
            [
                'name' => 'Máy tính bảng iPad Air M2 11 inch Wi-Fi 128GB', 'slug' => 'ipad-air-m2',
                'cat' => 'smartphone-tablet', 'brand' => 'apple', 'price' => 16990000, 'buy' => 14000000, 'stock' => 40,
                'thumb' => 'https://picsum.photos/seed/ipad/500/500',
                'variants' => [
                    ['price' => 16990000, 'sale' => 15490000, 'attrs' => [$gold]],
                ]
            ],
            [
                'name' => 'Xiaomi 14 Ultra Chính hãng', 'slug' => 'xiaomi-14-ultra',
                'cat' => 'smartphone-tablet', 'brand' => 'xiaomi', 'price' => 31990000, 'buy' => 27000000, 'stock' => 20,
                'thumb' => 'https://picsum.photos/seed/xiaomi14/500/500',
                'variants' => [
                    ['price' => 31990000, 'sale' => 29990000, 'attrs' => [$black, $s512]],
                ]
            ],
        ];

        foreach ($productsData as $p) {
            $pId = DB::table('products')->insertGetId([
                'category_id' => $categoryIds[$p['cat']],
                'brand_id' => $brandIds[$p['brand']],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'thumbnail' => $p['thumb'], // Directly using URL for demo
                'summary' => 'Sản phẩm ' . $p['name'] . ' chính hãng chất lượng cao, bảo hành 12 tháng tại các trung tâm ủy quyền.',
                'description' => '<h3>Đặc điểm nổi bật</h3><ul><li>Hiệu năng vượt trội trong tầm giá</li><li>Thiết kế sang trọng, hiện đại</li><li>Camera độ phân giải cực cao</li><li>Pin trâu, hỗ trợ sạc nhanh</li></ul><p>Đây là mô tả chi tiết cho sản phẩm ' . $p['name'] . '. Sản phẩm được nhập khẩu chính ngạch, đầy đủ hóa đơn VAT và chế độ bảo hành hậu mãi tốt nhất.</p>',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Add some gallery images
            for($v=1; $v<=3; $v++) {
                DB::table('product_images')->insert([
                    'product_id' => $pId,
                    'image_path' => 'https://picsum.photos/seed/p'.$pId.'i'.$v.'/800/800',
                    'position' => $v,
                    'created_at' => now()
                ]);
            }

            foreach ($p['variants'] as $vData) {
                $vId = DB::table('product_variants')->insertGetId([
                    'product_id' => $pId,
                    'sku' => strtoupper(Str::random(10)),
                    'purchase_price' => $p['buy'],
                    'price' => $vData['price'],
                    'sale_price' => $vData['sale'] ?? null,
                    'stock' => rand(10, 100),
                    'variant_image' => 'https://picsum.photos/seed/v'.$pId.rand(1,100).'/500/500',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($vData['attrs'] as $valId) {
                    DB::table('variant_attribute_values')->insert([
                        'variant_id' => $vId,
                        'attribute_value_id' => $valId,
                    ]);
                }
            }
        }

        // 6. Banners
        DB::table('banners')->insert([
            ['title' => 'iPhone 15 Series', 'image' => 'https://picsum.photos/seed/banner1/1200/400', 'link' => '/san-pham/iphone-15-pro-max', 'status' => 1, 'created_at' => now()],
            ['title' => 'Laptop Gaming xịn', 'image' => 'https://picsum.photos/seed/banner2/1200/400', 'link' => '/san-pham/asus-rog-strix-g16', 'status' => 1, 'created_at' => now()],
            ['title' => 'Đại tiệc âm thanh', 'image' => 'https://picsum.photos/seed/banner3/1200/400', 'link' => '/brand/sony', 'status' => 1, 'created_at' => now()],
        ]);

        // 7. Blog
        DB::table('blogs')->insert([
            ['title' => 'Đánh giá chi tiết iPhone 15 Pro Max: Có đáng nâng cấp?', 'slug' => 'danh-gia-iphone-15', 'image' => 'https://picsum.photos/seed/blog1/800/400', 'summary' => 'Cùng tìm hiểu những điểm mới trên siêu phẩm năm nay của Apple.', 'content' => 'Nội dung...', 'status' => 1, 'created_at' => now()],
            ['title' => 'Top 5 Laptop Gaming tốt nhất tầm giá 30 triệu', 'slug' => 'top-laptop-gaming', 'image' => 'https://picsum.photos/seed/blog2/800/400', 'summary' => 'Những mẫu laptop mạnh mẽ, tản nhiệt tốt cho game thủ.', 'content' => 'Nội dung...', 'status' => 1, 'created_at' => now()],
            ['title' => 'Xiaomi 14 Ultra: Định nghĩa lại nhiếp ảnh di động', 'slug' => 'xiaomi-14-ultra-review', 'image' => 'https://picsum.photos/seed/blog3/800/400', 'summary' => 'Sự hợp tác đỉnh cao với Leica mang lại chất lượng ảnh ấn tượng.', 'content' => 'Nội dung...', 'status' => 1, 'created_at' => now()],
        ]);

        // 8. Settings
        DB::table('settings')->insert([
            ['key_name' => 'company_name', 'key_value' => 'MODERN SHOP', 'created_at' => now()],
            ['key_name' => 'site_slogan', 'key_value' => 'Hệ thống bán lẻ công nghệ hàng đầu Việt Nam', 'created_at' => now()],
            ['key_name' => 'address', 'key_value' => '123 Đường Công Nghệ, Quận Cầu Giấy, Hà Nội', 'created_at' => now()],
            ['key_name' => 'phone', 'key_value' => '1900 1234', 'created_at' => now()],
            ['key_name' => 'email', 'key_value' => 'contact@modernshop.com', 'created_at' => now()],
        ]);

        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Admin', 'created_at' => now()],
            ['id' => 2, 'name' => 'User', 'created_at' => now()],
        ]);
        
        DB::table('suppliers')->insert([
            ['name' => 'FPT Retail', 'email' => 'contact@fpt.com.vn', 'phone' => '18006601', 'created_at' => now()],
        ]);
    }
}
