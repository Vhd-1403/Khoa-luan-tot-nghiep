<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::where('status', 1);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'LIKE', "%$keyword%")
                  ->orWhere('summary', 'LIKE', "%$keyword%")
                  ->orWhere('content', 'LIKE', "%$keyword%");
            });
        }

        $blogs = $query->latest()->paginate(9)->withQueryString();
        return view('frontend.blog.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 1)->firstOrFail();
        $recentBlogs = Blog::where('status', 1)->where('id', '!=', $blog->id)->latest()->take(5)->get();
        return view('frontend.blog.show', compact('blog', 'recentBlogs'));
    }
}
