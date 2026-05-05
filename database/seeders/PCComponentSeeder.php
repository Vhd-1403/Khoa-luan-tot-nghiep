<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PCComponentSeeder extends Seeder
{
    public function run()
    {
        // Truncate existing tables to start fresh
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
        DB::table('variant_attribute_values')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('product_images')->truncate();
        DB::table('products')->truncate();
        DB::table('categories')->truncate();
        DB::table('brands')->truncate();
        DB::table('attributes')->truncate();
        DB::table('attribute_values')->truncate();
        DB::table('suppliers')->truncate();
        DB::table('settings')->truncate();
        DB::table('banners')->truncate();
        DB::table('blogs')->truncate();
        DB::table('reviews')->truncate();
        DB::table('contacts')->truncate();
        DB::table('stock_logs')->truncate();
        DB::table('purchase_order_details')->truncate();
        DB::table('purchase_orders')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');



        // 2. Categories
        $categories = [
            'Laptop Gaming' => ['slug' => 'laptop-gaming', 'icon' => 'fas fa-gamepad'],
            'Laptop Văn phòng' => ['slug' => 'laptop-van-phong', 'icon' => 'fas fa-briefcase'],
            'MacBook' => ['slug' => 'macbook', 'icon' => 'fab fa-apple'],
            'Laptop Workstation' => ['slug' => 'laptop-workstation', 'icon' => 'fas fa-laptop-code'],
            'Laptop Ultrabook' => ['slug' => 'laptop-ultrabook', 'icon' => 'fas fa-rocket'],
            'Laptop 2-trong-1' => ['slug' => 'laptop-2-trong-1', 'icon' => 'fas fa-sync-alt'],
            'Laptop Sinh viên - HS' => ['slug' => 'laptop-sinh-vien', 'icon' => 'fas fa-user-graduate'],
            'Laptop Đồ họa' => ['slug' => 'laptop-do-hoa', 'icon' => 'fas fa-paint-brush'],
            'Laptop Cũ giá rẻ' => ['slug' => 'laptop-cu', 'icon' => 'fas fa-history'],
            'Linh kiện Laptop' => ['slug' => 'linh-kien-laptop', 'icon' => 'fas fa-tools'],
            'Phụ kiện Laptop' => ['slug' => 'phu-kien-laptop', 'icon' => 'fas fa-mouse'],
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
            'Apple' => 'apple', 'Dell' => 'dell', 'ASUS' => 'asus', 
            'HP' => 'hp', 'MSI' => 'msi', 'Lenovo' => 'lenovo', 
            'Acer' => 'acer', 'Razer' => 'razer', 'Microsoft' => 'microsoft',
            'Gigabyte' => 'gigabyte', 'LG' => 'lg',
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

        // 4. Attributes
        $cpuId = DB::table('attributes')->insertGetId(['name' => 'CPU', 'created_at' => now()]);
        $ramId = DB::table('attributes')->insertGetId(['name' => 'RAM', 'created_at' => now()]);
        $ssdId = DB::table('attributes')->insertGetId(['name' => 'Ổ cứng SSD', 'created_at' => now()]);
        $screenId = DB::table('attributes')->insertGetId(['name' => 'Màn hình', 'created_at' => now()]);

        // Values
        $vI5 = DB::table('attribute_values')->insertGetId(['attribute_id' => $cpuId, 'value' => 'Intel Core i5', 'created_at' => now()]);
        $vI7 = DB::table('attribute_values')->insertGetId(['attribute_id' => $cpuId, 'value' => 'Intel Core i7', 'created_at' => now()]);
        $vM3 = DB::table('attribute_values')->insertGetId(['attribute_id' => $cpuId, 'value' => 'Apple M3 Chip', 'created_at' => now()]);
        
        $ram8 = DB::table('attribute_values')->insertGetId(['attribute_id' => $ramId, 'value' => '8GB', 'created_at' => now()]);
        $ram16 = DB::table('attribute_values')->insertGetId(['attribute_id' => $ramId, 'value' => '16GB', 'created_at' => now()]);
        $ram32 = DB::table('attribute_values')->insertGetId(['attribute_id' => $ramId, 'value' => '32GB', 'created_at' => now()]);
        
        $ssd256 = DB::table('attribute_values')->insertGetId(['attribute_id' => $ssdId, 'value' => '256GB SSD', 'created_at' => now()]);
        $ssd512 = DB::table('attribute_values')->insertGetId(['attribute_id' => $ssdId, 'value' => '512GB SSD', 'created_at' => now()]);
        $ssd1tb = DB::table('attribute_values')->insertGetId(['attribute_id' => $ssdId, 'value' => '1TB SSD', 'created_at' => now()]);
        
        $screen13 = DB::table('attribute_values')->insertGetId(['attribute_id' => $screenId, 'value' => '13.3 inch', 'created_at' => now()]);
        $screen14 = DB::table('attribute_values')->insertGetId(['attribute_id' => $screenId, 'value' => '14 inch', 'created_at' => now()]);
        $screen16 = DB::table('attribute_values')->insertGetId(['attribute_id' => $screenId, 'value' => '16 inch', 'created_at' => now()]);

        // 5. Products with Multiple Variants
        $productsData = [
            [
                'name' => 'MacBook Pro 14 M3 2024',
                'slug' => 'macbook-pro-14-m3-2024', 'cat' => 'macbook', 'brand' => 'apple', 
                'thumb' => 'https://loremflickr.com/600/600/macbook,pro?lock=1',
                'variants' => [
                    ['price' => 39990000, 'sale' => 37990000, 'attrs' => [$vM3, $ram16, $ssd512, $screen14]],
                    ['price' => 45990000, 'sale' => 43990000, 'attrs' => [$vM3, $ram32, $ssd1tb, $screen14]],
                ]
            ],
            [
                'name' => 'ASUS ROG Strix G16 2024',
                'slug' => 'asus-rog-strix-g16-2024', 'cat' => 'laptop-gaming', 'brand' => 'asus',
                'thumb' => 'https://loremflickr.com/600/600/laptop,gaming?lock=2',
                'variants' => [
                    ['price' => 32990000, 'sale' => 30990000, 'attrs' => [$vI7, $ram16, $ssd512, $screen16]],
                ]
            ],
            [
                'name' => 'Dell XPS 13 Plus 9320',
                'slug' => 'dell-xps-13-plus-9320', 'cat' => 'laptop-ultrabook', 'brand' => 'dell',
                'thumb' => 'https://loremflickr.com/600/600/laptop,ultrabook?lock=3',
                'variants' => [
                    ['price' => 42990000, 'sale' => 39990000, 'attrs' => [$vI7, $ram16, $ssd512, $screen13]],
                ]
            ],
        ];

        foreach ($productsData as $p) {
            $pId = DB::table('products')->insertGetId([
                'category_id' => $categoryIds[$p['cat']],
                'brand_id' => $brandIds[$p['brand']],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'thumbnail' => $p['thumb'],
                'summary' => 'Dòng sản phẩm ' . $p['name'] . ' hiệu năng cao, lựa chọn hàng đầu cho cấu hình PC High-end 2024.',
                'description' => '<p>Mô tả chi tiết sản phẩm ' . $p['name'] . '.</p>',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($p['variants'] as $vData) {
                $vId = DB::table('product_variants')->insertGetId([
                    'product_id' => $pId,
                    'sku' => strtoupper($p['brand']) . '-' . strtoupper(Str::random(8)),
                    'purchase_price' => $vData['price'] * 0.85,
                    'price' => $vData['price'],
                    'sale_price' => $vData['sale'] ?? null,
                    'stock' => rand(20, 100),
                    'variant_image' => $p['thumb'],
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

        // 6. Settings - SYNCED WITH UI
        DB::table('settings')->insert([
            ['key_name' => 'company_name', 'key_value' => 'TECH PC EXTREME', 'created_at' => now()],
            ['key_name' => 'site_title', 'key_value' => 'Hệ thống Bán lẻ Linh kiện PC Cao cấp', 'created_at' => now()],
            ['key_name' => 'site_slogan', 'key_value' => 'Đỉnh cao linh kiện, trọn niềm đam mê', 'created_at' => now()],
            ['key_name' => 'address', 'key_value' => '123 Đường Công Nghệ, Cầu Giấy, Hà Nội', 'created_at' => now()],
            ['key_name' => 'phone', 'key_value' => '024 1234 5678', 'created_at' => now()],
            ['key_name' => 'email', 'key_value' => 'contact@techpc.com', 'created_at' => now()],
            ['key_name' => 'google_maps', 'key_value' => 'https://www.google.com/maps/embed?pb=...', 'created_at' => now()],
            ['key_name' => 'bank_info', 'key_value' => 'Vietcombank - 123456789 - NGUYEN VAN A', 'created_at' => now()],
            ['key_name' => 'order_phone', 'key_value' => '0988 888 888', 'created_at' => now()],
            ['key_name' => 'shipping_fee', 'key_value' => '30000', 'created_at' => now()],
            ['key_name' => 'meta_keywords', 'key_value' => 'pc gaming, rtx 4090, i9-14900k, linh kien pc', 'created_at' => now()],
            ['key_name' => 'meta_description', 'key_value' => 'Chuyên cung cấp linh kiện máy tính gaming hi-end hàng đầu Việt Nam.', 'created_at' => now()],
            ['key_name' => 'facebook_url', 'key_value' => 'https://facebook.com/techpcextreme', 'created_at' => now()],
            ['key_name' => 'tiktok_url', 'key_value' => 'https://tiktok.com/@techpcextreme', 'created_at' => now()],
            ['key_name' => 'zalo_phone', 'key_value' => '0988 888 888', 'created_at' => now()],
            ['key_name' => 'site_logo', 'key_value' => 'settings/logo.png', 'created_at' => now()],
            ['key_name' => 'site_favicon', 'key_value' => 'settings/favicon.png', 'created_at' => now()],
        ]);
        
        DB::table('suppliers')->insert([
            ['name' => 'Phân phối Viễn Sơn', 'email' => 'sales@vienson.vn', 'phone' => '028 3925 0707', 'created_at' => now()],
        ]);

        DB::table('banners')->insert([
            ['title' => 'Sale Khủng RTX 4090', 'image' => 'storage/products/vga.png', 'link' => '#', 'status' => 1, 'created_at' => now()],
        ]);
    }
}
