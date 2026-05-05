<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index(Request $request, $category_slug = null)
    {
        $query = Product::where('status', 1)->with(['variants', 'brand', 'category', 'technicalSpecifications.attribute']);
        $category = null;

        if ($category_slug) {
            $category = Category::where('slug', $category_slug)->firstOrFail();
            $categoryIds = $category->getAllChildrenIds();
            $query->whereIn('category_id', $categoryIds);
            $title = $category->name;
        } else {
            $title = 'Tất cả sản phẩm';
        }

        // Search filter
        if ($request->filled('q')) {
            $query->where('name', 'LIKE', '%' . $request->q . '%');
        }

        // Price filter (on variants)
        if ($request->filled('min_p')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('price', '>=', $request->min_p);
            });
        }
        if ($request->filled('max_p')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('price', '<=', $request->max_p);
            });
        }

        // Brand filter
        if ($request->filled('brands')) {
            $query->whereIn('brand_id', $request->brands);
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->withMin('variants', 'price')->orderBy('variants_min_price', 'asc');
                break;
            case 'price_desc':
                $query->withMax('variants', 'price')->orderBy('variants_max_price', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        // Data for filters
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('position')->get();
        $brands = \App\Models\Brand::when($category, function ($q) use ($category) {
            $q->whereHas('products', function ($pq) use ($category) {
                $pq->where('category_id', $category->id);
            });
        })->get();

        return view('frontend.products.index', compact('products', 'title', 'category_slug', 'categories', 'brands', 'category'));
    }

    public function show($slug)
    {
        $product = Product::with(['category.parent', 'brand', 'images', 'variants.attributeValues.attribute', 'technicalSpecifications.attribute'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->with(['variants', 'brand', 'technicalSpecifications.attribute'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        $reviews = Review::with('user')->where('product_id', $product->id)->latest()->paginate(10);

        $soldCount = \App\Models\OrderItem::whereHas('variant', fn($q) => $q->where('product_id', $product->id))->sum('quantity');

        return view('frontend.products.show', compact('product', 'relatedProducts', 'reviews', 'soldCount'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        if (!auth()->check()) {
            return back()->with('error', 'Bạn cần đăng nhập để đánh giá sản phẩm.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }

    public function recommend($id)
    {
        $currentProduct = Product::with(['category', 'brand'])->find($id);
        if (!$currentProduct)
            return response()->json(['error' => 'Sản phẩm không tồn tại.'], 404);

        $products = Product::where('status', 1)
            ->where('id', '!=', $id)
            ->select('id', 'name', 'summary', 'category_id', 'slug')
            ->with('category:id,name')
            ->latest()
            ->limit(50)
            ->get();

        $catalog = "Danh sách sản phẩm:\n";
        foreach ($products as $p) {
            $cat = $p->category->name ?? 'N/A';
            $catalog .= "- ID: {$p->id}, Tên: {$p->name}, Category: {$cat}, Mô tả: {$p->summary}\n";
        }

        $systemPrompt = "Bạn là chuyên gia tư vấn công nghệ chuyên nghiệp.
        Nhiệm vụ: Chọn ra ĐÚNG 4 sản phẩm TỐT NHẤT từ Catalog để tạo thành một 'Combo hoàn hảo' hoặc 'Phụ kiện nên có' đi kèm sản phẩm chính.
        
        Quy tắc:
        1. Chỉ trả về JSON Array: [{\"id\": ID, \"reason\": \"Lý do ngắn gọn (tối đa 15 từ) tại sao sản phẩm này là mảnh ghép hoàn hảo (Tiếng Việt)\"}].
        2. Không có văn bản thừa.
        3. Tập trung vào tính tương thích và giá trị sử dụng.
        
        Sản phẩm chính: {$currentProduct->name}.\n" . $catalog;

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer " . env('OPENROUTER_API_KEY'),
                'Content-Type' => 'application/json',
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'Smart Bundle'
            ])->timeout(30)->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => 'openai/gpt-oss-120b:free',
                        'messages' => [
                            ['role' => 'system', 'content' => $systemPrompt],
                            ['role' => 'user', 'content' => "Gợi ý 4 món đi kèm sản phẩm ID {$id}."],
                        ],
                        'temperature' => 0.7,
                    ]);

            if ($response->failed())
                return response()->json([], 500);

            $content = preg_replace('/```json|```/', '', $response->json()['choices'][0]['message']['content'] ?? '[]');
            $recommendations = json_decode(trim($content), true) ?: [];

            $ids = array_column($recommendations, 'id');
            $pDetails = Product::whereIn('id', $ids)->with(['variants' => fn($q) => $q->orderBy('price', 'asc')])->get()->keyBy('id');

            $final = [];
            foreach ($recommendations as $rec) {
                if ($p = ($pDetails[$rec['id']] ?? null)) {
                    $firstVariant = $p->variants->first();
                    $final[] = [
                        'id' => $p->id,
                        'variant_id' => $firstVariant ? $firstVariant->id : null,
                        'name' => $p->name,
                        'price' => $firstVariant ? number_format($firstVariant->price, 0, ',', '.') . '₫' : 'Liên hệ',
                        'image' => $p->thumbnail_url,
                        'url' => route('product.details', $p->slug),
                        'reason' => $rec['reason']
                    ];
                }
            }
            return response()->json($final);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
