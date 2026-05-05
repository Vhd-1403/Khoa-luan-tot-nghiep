<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CategoryProductSeeder extends Seeder
{
    public function run()
    {
        // Clear existing products to ensure clean state
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('product_variants')->truncate();
        DB::table('variant_attribute_values')->truncate();
        DB::table('product_images')->truncate();
        DB::table('products')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $attributes = Attribute::with('values')->get();
        $brandMap = Brand::all()->pluck('id', 'slug')->toArray();

        $getBrandId = function($slug, $name) use (&$brandMap) {
            if (isset($brandMap[$slug])) return $brandMap[$slug];
            $id = DB::table('brands')->insertGetId(['name' => $name, 'slug' => $slug, 'created_at' => now(), 'updated_at' => now()]);
            $brandMap[$slug] = $id;
            return $id;
        };

        $productsByCategory = [
            'laptop-gaming' => [
                ['name' => 'ASUS ROG Strix SCAR 18 2024', 'brand' => ['asus', 'ASUS'], 'keywords' => 'laptop,gaming,rog,scar'],
                ['name' => 'MSI Raider GE78 HX', 'brand' => ['msi', 'MSI'], 'keywords' => 'laptop,gaming,msi,raider'],
                ['name' => 'Acer Predator Helios Neo 16', 'brand' => ['acer', 'Acer'], 'keywords' => 'laptop,gaming,acer,predator'],
                ['name' => 'Lenovo Legion Pro 7i Gen 8', 'brand' => ['lenovo', 'Lenovo'], 'keywords' => 'laptop,gaming,lenovo,legion'],
                ['name' => 'HP Omen 16 2024', 'brand' => ['hp', 'HP'], 'keywords' => 'laptop,gaming,hp,omen'],
                ['name' => 'Razer Blade 16 2024', 'brand' => ['razer', 'Razer'], 'keywords' => 'laptop,gaming,razer,blade'],
                ['name' => 'Dell Alienware m18 R2', 'brand' => ['dell', 'Dell'], 'keywords' => 'laptop,gaming,alienware'],
            ],
            'laptop-van-phong' => [
                ['name' => 'Dell Inspiron 14 5430', 'brand' => ['dell', 'Dell'], 'keywords' => 'laptop,office,dell,inspiron'],
                ['name' => 'HP Pavilion 15 eg3000', 'brand' => ['hp', 'HP'], 'keywords' => 'laptop,office,hp,pavilion'],
                ['name' => 'ASUS Vivobook 15 OLED', 'brand' => ['asus', 'ASUS'], 'keywords' => 'laptop,office,asus,vivobook'],
                ['name' => 'Lenovo IdeaPad Slim 5', 'brand' => ['lenovo', 'Lenovo'], 'keywords' => 'laptop,office,lenovo,ideapad'],
                ['name' => 'Acer Swift Go 14', 'brand' => ['acer', 'Acer'], 'keywords' => 'laptop,office,acer,swift'],
            ],
            'macbook' => [
                ['name' => 'MacBook Air 13 M3 2024', 'brand' => ['apple', 'Apple'], 'keywords' => 'macbook,air,silver'],
                ['name' => 'MacBook Pro 14 M3 Max', 'brand' => ['apple', 'Apple'], 'keywords' => 'macbook,pro,spacegrey'],
                ['name' => 'MacBook Air 15 M3 2024', 'brand' => ['apple', 'Apple'], 'keywords' => 'macbook,air,15'],
                ['name' => 'MacBook Pro 16 M3 Max', 'brand' => ['apple', 'Apple'], 'keywords' => 'macbook,pro,16'],
            ],
            'laptop-workstation' => [
                ['name' => 'Dell Precision 7680', 'brand' => ['dell', 'Dell'], 'keywords' => 'laptop,workstation,precision'],
                ['name' => 'HP ZBook Studio G10', 'brand' => ['hp', 'HP'], 'keywords' => 'laptop,workstation,zbook'],
                ['name' => 'Lenovo ThinkPad P16 Gen 2', 'brand' => ['lenovo', 'Lenovo'], 'keywords' => 'laptop,workstation,thinkpad'],
            ],
            'laptop-sinh-vien' => [
                ['name' => 'Acer Aspire 5 A515', 'brand' => ['acer', 'Acer'], 'keywords' => 'laptop,student,aspire'],
                ['name' => 'Asus Vivobook Go 14', 'brand' => ['asus', 'ASUS'], 'keywords' => 'laptop,student,vivobook'],
                ['name' => 'HP 245 G10', 'brand' => ['hp', 'HP'], 'keywords' => 'laptop,student,hp245'],
                ['name' => 'Lenovo V15 G4', 'brand' => ['lenovo', 'Lenovo'], 'keywords' => 'laptop,student,lenovov15'],
            ],
            'laptop-do-hoa' => [
                ['name' => 'ASUS ProArt Studiobook 16', 'brand' => ['asus', 'ASUS'], 'keywords' => 'laptop,graphic,proart'],
                ['name' => 'MSI Creator Z17 HX', 'brand' => ['msi', 'MSI'], 'keywords' => 'laptop,graphic,creator'],
                ['name' => 'Gigabyte Aero 16 OLED', 'brand' => ['gigabyte', 'Gigabyte'], 'keywords' => 'laptop,graphic,aero'],
            ],
            'laptop-cu' => [
                ['name' => 'Dell Latitude 7490 (Used)', 'brand' => ['dell', 'Dell'], 'keywords' => 'laptop,used,latitude'],
                ['name' => 'ThinkPad X1 Carbon Gen 6 (Used)', 'brand' => ['lenovo', 'Lenovo'], 'keywords' => 'laptop,used,thinkpad'],
                ['name' => 'HP EliteBook 840 G5 (Used)', 'brand' => ['hp', 'HP'], 'keywords' => 'laptop,used,elitebook'],
            ],
            'linh-kien-laptop' => [
                ['name' => 'Pin Laptop Dell 65Wh', 'brand' => ['dell', 'Dell'], 'keywords' => 'laptop,battery'],
                ['name' => 'Sạc Laptop ASUS 19V-3.42A', 'brand' => ['asus', 'ASUS'], 'keywords' => 'laptop,adapter'],
                ['name' => 'Bàn phím Laptop Lenovo ThinkPad', 'brand' => ['lenovo', 'Lenovo'], 'keywords' => 'laptop,keyboard'],
            ],
            'phu-kien-laptop' => [
                ['name' => 'Chuột không dây Logitech M331', 'brand' => ['logitech', 'Logitech'], 'keywords' => 'mouse,logitech'],
                ['name' => 'Balo Laptop Chống nước Mark Ryden', 'brand' => ['msi', 'MSI'], 'keywords' => 'laptop,bag'],
                ['name' => 'Đế tản nhiệt Laptop Cooling Pad', 'brand' => ['cooler-master', 'Cooler Master'], 'keywords' => 'laptop,cooling'],
            ],
        ];

        foreach ($productsByCategory as $catSlug => $items) {
            $category = Category::where('slug', $catSlug)->first();
            if (!$category) continue;

            foreach ($items as $item) {
                $brandId = $getBrandId($item['brand'][0], $item['brand'][1]);
                $slug = Str::slug($item['name']);

                $specs = $this->generateSpecs($item['name'], $catSlug);

                $product = Product::create([
                    'category_id' => $category->id,
                    'brand_id' => $brandId,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'thumbnail' => $item['hero'] ?? ('https://loremflickr.com/600/600/' . $item['keywords'] . '?lock=' . rand(1, 1000)),
                    'summary' => 'Sản phẩm ' . $item['name'] . ' chính hãng, hiệu năng đỉnh cao, thiết kế sang trọng phù hợp mọi nhu cầu.',
                    'description' => '<h3>Giới thiệu sản phẩm</h3><p>' . $item['name'] . ' là một trong những sản phẩm hàng đầu trong phân khúc, mang lại trải nghiệm người dùng tuyệt vời với độ bền cao và hiệu suất ổn định.</p>',
                    'specifications' => $specs,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Gallery
                for ($j = 1; $j <= 3; $j++) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $item['hero'] ?? ('https://loremflickr.com/800/800/' . $item['keywords'] . ',side?lock=' . (1000 + $j + rand(1, 100))),
                        'position' => $j
                    ]);
                }

                // Variants
                $this->createVariantsForProduct($product, $attributes, $item['keywords'], $item['hero'] ?? null);
            }
        }
    }

    private function generateSpecs($name, $catSlug)
    {
        $isLaptop = !str_contains($catSlug, 'linh-kien') && !str_contains($catSlug, 'phu-kien');
        
        if (!$isLaptop) {
            return "<table class='table table-bordered'>
                <tr><th>Thương hiệu</th><td>Chính hãng</td></tr>
                <tr><th>Bảo hành</th><td>12 tháng</td></tr>
                <tr><th>Tình trạng</th><td>Mới 100%</td></tr>
            </table>";
        }

        $cpu = str_contains($name, 'M3') ? 'Apple M3 Chip' : (str_contains($name, 'i9') ? 'Intel Core i9-14900HX' : 'Intel Core i7-1355U');
        $gpu = str_contains($catSlug, 'gaming') ? 'NVIDIA GeForce RTX 4070 8GB' : 'Intel Iris Xe Graphics';
        $ram = str_contains($catSlug, 'gaming') || str_contains($catSlug, 'workstation') ? '32GB DDR5 5200MHz' : '16GB LPDDR5';
        $ssd = '512GB PCIe Gen4 NVMe';
        $screen = str_contains($name, '16') ? '16.0 inch 2.5K 165Hz' : '14.0 inch FHD+ IPS';
        $weight = str_contains($catSlug, 'gaming') ? '2.5 kg' : '1.3 kg';

        return "<table class='table table-bordered'>
            <tr><th>Vi xử lý (CPU)</th><td>{$cpu}</td></tr>
            <tr><th>Bộ nhớ (RAM)</th><td>{$ram}</td></tr>
            <tr><th>Ổ cứng (SSD)</th><td>{$ssd}</td></tr>
            <tr><th>Card đồ họa (GPU)</th><td>{$gpu}</td></tr>
            <tr><th>Màn hình</th><td>{$screen}</td></tr>
            <tr><th>Pin</th><td>4-cell, 75Whr</td></tr>
            <tr><th>Trọng lượng</th><td>{$weight}</td></tr>
            <tr><th>Hệ điều hành</th><td>Windows 11 Home bản quyền</td></tr>
            <tr><th>Bảo hành</th><td>Chính hãng 24 tháng</td></tr>
            <tr><th>Cổng kết nối</th><td>2x USB-C (Thunderbolt 4), 1x HDMI 2.1, 1x Jack 3.5mm</td></tr>
        </table>";
    }

    private function createVariantsForProduct($product, $attributes, $keywords, $heroImage)
    {
        if ($attributes->isEmpty()) return;

        $selectedAttributes = $attributes->random(min(1, $attributes->count()));
        
        foreach ($selectedAttributes as $attribute) {
            $values = $attribute->values->random(min(2, $attribute->values->count()));
            
            foreach ($values as $index => $val) {
                $basePrice = rand(15, 60) * 1000000;
                if (str_contains($product->name, 'MacBook')) $basePrice += 10000000;
                if (str_contains($product->category->slug, 'gaming')) $basePrice += 5000000;

                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => strtoupper(Str::slug(mb_substr($product->name, 0, 5))) . '-' . strtoupper(Str::random(8)),
                    'purchase_price' => $basePrice * 0.85,
                    'price' => $basePrice,
                    'sale_price' => rand(0, 10) > 7 ? $basePrice * 0.92 : null,
                    'stock' => rand(10, 100),
                    'variant_image' => $heroImage ?? ('https://loremflickr.com/600/600/' . $keywords . ',laptop?lock=' . (2000 + $index + rand(1, 100))),
                    'specifications' => "Cấu hình tùy chọn: " . $val->value,
                ]);

                DB::table('variant_attribute_values')->insert([
                    'variant_id' => $variant->id,
                    'attribute_value_id' => $val->id,
                ]);
            }
        }
    }
}

