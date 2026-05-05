<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Blog;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        // Get all settings into a key-pair array
        $siteSettings = \App\Models\Setting::pluck('key_value', 'key_name')->toArray();
        
        $banners = Banner::where('status', 1)->orderBy('position')->take(20)->get();
        $categories = Category::whereNull('parent_id')->orderBy('position')->get();
        
        // Real Flash Sales: Products that HAVE variants with sale_price
        $flashSales = Product::where('status', 1)
            ->whereHas('variants', function($q) {
                $q->whereNotNull('sale_price')->where('sale_price', '>', 0);
            })
            ->with(['variants', 'brand', 'technicalSpecifications.attribute'])
            ->latest()
            ->take(12)
            ->get();

        // Featured: Just take latest if no specific flag
        $featuredProducts = Product::where('status', 1)
            ->with(['category', 'variants', 'brand', 'technicalSpecifications.attribute'])
            ->latest()
            ->take(18)
            ->get();

        $latestBlogs = Blog::where('status', 1)->latest()->take(4)->get();
        $brands = Brand::latest()->get();

        return view('frontend.index', compact('banners', 'categories', 'featuredProducts', 'latestBlogs', 'brands', 'flashSales', 'siteSettings'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $products = Product::where('status', 1)
            ->where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%$query%")
                ->orWhere('summary', 'LIKE', "%$query%")
                ->orWhere('description', 'LIKE', "%$query%");
        })
            ->with(['variants', 'brand', 'technicalSpecifications.attribute'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $title = "Tìm kiếm: " . $query;
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('position')->get();
        $brands = Brand::all();
        $category = null;
        $category_slug = null;

        return view('frontend.products.index', compact('products', 'query', 'title', 'categories', 'brands', 'category', 'category_slug'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\Contact::create($request->all());

        return redirect()->back()->with('success', 'Cảm ơn bạn! Tin nhắn của bạn đã được gửi thành công. Chúng tôi sẽ sớm phản hồi.');
    }

    public function quickView($slug)
    {
        $product = Product::where('slug', $slug)->with(['variants', 'brand', 'technicalSpecifications.attribute'])->firstOrFail();
        return view('frontend.products.quick_view_partial', compact('product'));
    }

    public function cartData()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $items = [];
        
        foreach($cart as $id => $item) {
            $total += ($item['sale_price'] ?? $item['price']) * $item['quantity'];
            $items[] = array_merge($item, [
                'price_formatted' => number_format($item['sale_price'] ?? $item['price'], 0, ',', '.') . '₫',
                'thumbnail' => Str::startsWith($item['thumbnail'], 'http') ? $item['thumbnail'] : asset('storage/' . $item['thumbnail'])
            ]);
        }

        return response()->json([
            'items' => $items,
            'total' => $total,
            'total_formatted' => number_format($total, 0, ',', '.') . '₫',
            'cart_count' => count($cart)
        ]);
    }
}
