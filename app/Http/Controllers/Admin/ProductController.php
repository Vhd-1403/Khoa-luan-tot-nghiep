<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Attribute;
use App\Traits\FileUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function exportCsv(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $products = $query->with('variants')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="products_export_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM

            fputcsv($file, ['ID', 'Tên sản phẩm', 'Danh mục', 'Thương hiệu', 'Trạng thái', 'Tổng tồn kho', 'Số phiên bản']);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->category->name ?? 'N/A',
                    $product->brand->name ?? 'N/A',
                    $product->status == 1 ? 'Đang bán' : 'Dừng bán',
                    $product->variants->sum('stock'),
                    $product->variants->count(),
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    protected function buildFilterQuery(Request $request)
    {
        $query = Product::with(['category', 'brand'])->withSum('variants', 'stock')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('slug', 'like', '%' . $request->search . '%')
                    ->orWhere('summary', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'out_of_stock':
                    $query->whereDoesntHave('variants', function ($q) {
                        $q->where('stock', '>', 0);
                    });
                    break;
                case 'low_stock':
                    $query->whereHas('variants', function ($q) {
                        $q->where('stock', '>', 0)->where('stock', '<', 10);
                    });
                    break;
                case 'in_stock':
                    $query->whereHas('variants', function ($q) {
                        $q->where('stock', '>', 0);
                    });
                    break;
            }
        }

        return $query;
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        $attributes = Attribute::with('values')->get();
        return view('admin.products.create', compact('categories', 'brands', 'attributes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'summary' => 'required|string|max:1000',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'status' => 'required|in:0,1',
        ]);

        $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'products/thumbnails');

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'summary' => $request->summary,
            'description' => $request->description,
            'thumbnail' => $thumbnailPath,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'status' => $request->status,
        ]);

        if ($request->hasFile('gallery')) {
            $galleryPaths = $this->uploadMultipleImages($request->file('gallery'), "products/gallery/{$product->id}");
            foreach ($galleryPaths as $path) {
                $product->gallery()->create(['image_path' => $path]);
            }
        }

        if ($request->has('technical_specs')) {
            $product->technicalSpecifications()->sync(array_filter($request->technical_specs));
        }

        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được tạo thành công.');
    }

    public function edit(Product $product)
    {
        $product->load('technicalSpecifications');
        $categories = Category::all();
        $brands = Brand::all();
        $attributes = Attribute::with('values')->get();
        return view('admin.products.edit', compact('product', 'categories', 'brands', 'attributes'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'summary' => 'required|string|max:1000',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',

            'status' => 'required|in:0,1',
        ]);

        $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'products/thumbnails', $product->thumbnail);

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'summary' => $request->summary,
            'description' => $request->description,
            'thumbnail' => $thumbnailPath,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'status' => $request->status,
        ]);

        if ($request->has('technical_specs')) {
            $product->technicalSpecifications()->sync(array_filter($request->technical_specs));
        }

        return back()->with('success', 'Cập nhật thông tin sản phẩm thành công.');
    }

    public function storeGallery(Request $request, Product $product)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|max:3072',
        ]);

        if ($request->hasFile('images')) {
            $imagePaths = $this->uploadMultipleImages($request->file('images'), "products/gallery/{$product->id}");

            foreach ($imagePaths as $path) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path
                ]);
            }
        }

        return back()->with('success', 'Đã thêm hình ảnh vào thư viện.');
    }

    public function destroyGallery(ProductImage $image)
    {
        $this->deleteImage($image->image_path);
        $image->delete();
        return back()->with('success', 'Đã xóa hình ảnh khỏi thư viện.');
    }

    public function storeVariant(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required|unique:product_variants,sku',
            'purchase_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'variant_image' => 'required|image|max:2048',
            'specifications' => 'nullable|string',
        ]);

        $imagePath = $this->uploadImage($request->file('variant_image'), "products/variants/{$product->id}");

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => $request->sku,
            'purchase_price' => $request->purchase_price,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock ?? 0,
            'variant_image' => $imagePath,
            'specifications' => $request->specifications,
        ]);

        if ($request->has('attribute_values')) {
            $attributeValues = array_filter($request->attribute_values);
            if (!empty($attributeValues)) {
                $variant->attributeValues()->attach($attributeValues);
            }
        }

        return back()->with('success', 'Đã tạo phiên bản sản phẩm mới.');
    }

    public function updateVariant(Request $request, ProductVariant $variant)
    {
        $request->validate([
            'sku' => 'required|unique:product_variants,sku,' . $variant->id,
            'purchase_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'variant_image' => 'nullable|image|max:2048',
            'specifications' => 'nullable|string',
        ]);

        $imagePath = $this->uploadImage($request->file('variant_image'), "products/variants/{$variant->product_id}", $variant->variant_image);

        $variant->update([
            'sku' => $request->sku,
            'purchase_price' => $request->purchase_price,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'stock' => $request->stock ?? 0,
            'variant_image' => $imagePath,
            'specifications' => $request->specifications,
        ]);

        if ($request->has('attribute_values')) {
            $attributeValues = array_filter($request->attribute_values);
            $variant->attributeValues()->sync($attributeValues);
        }

        return back()->with('success', 'Biến thể đã được cập nhật thành công.');
    }

    public function destroyVariant(ProductVariant $variant)
    {
        $this->deleteImage($variant->variant_image);
        $variant->delete();
        return back()->with('success', 'Đã xóa phiên bản sản phẩm.');
    }

    public function variants(Product $product)
    {
        $product->load(['variants.attributeValues.attribute', 'category']);
        $attributes = Attribute::with('values')->get();
        return view('admin.products.variants', compact('product', 'attributes'));
    }

    public function destroy(Product $product)
    {
        // Delete all associated files
        $this->deleteImage($product->thumbnail);

        foreach ($product->gallery as $image) {
            $this->deleteImage($image->image_path);
        }

        foreach ($product->variants as $variant) {
            $this->deleteImage($variant->variant_image);
        }

        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm và toàn bộ dữ liệu liên quan.');
    }
}
