<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\FileUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = Blog::latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('content', 'like', '%' . $request->search . '%')
                    ->orWhere('summary', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $blogs = $query->paginate(15)->withQueryString();

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:blogs',
            'summary' => 'required|string|max:1000',
            'content' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:0,1',
            'tags' => 'nullable|string',
        ], [
            'title.required' => 'Tiêu đề không được để trống.',
            'title.unique' => 'Tiêu đề này đã tồn tại.',
            'summary.required' => 'Tóm tắt không được để trống.',
            'content.required' => 'Nội dung không được để trống.',
            'thumbnail.required' => 'Vui lòng chọn ảnh đại diện.',
            'thumbnail.image' => 'Định dạng file phải là hình ảnh.',
            'thumbnail.max' => 'Dung lượng ảnh tối đa là 2MB.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'tags.required' => 'Vui lòng chọn tag.',
            'tags.string' => 'Tag phải là chuỗi.',
        ]);

        $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'blogs');

        Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'summary' => $request->summary,
            'content' => $request->content,
            'thumbnail' => $thumbnailPath,
            'author_id' => Auth::id(),
            'status' => $request->status,
            'tags' => $request->tags,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Đăng bài viết mới thành công.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:blogs,title,' . $blog->id,
            'summary' => 'required|string|max:1000',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:0,1',
            'tags' => 'nullable|string',
        ], [
            'title.required' => 'Tiêu đề không được để trống.',
            'title.unique' => 'Tiêu đề này đã tồn tại.',
            'summary.required' => 'Tóm tắt không được để trống.',
            'content.required' => 'Nội dung không được để trống.',
            'thumbnail.image' => 'Định dạng file phải là hình ảnh.',
            'thumbnail.max' => 'Dung lượng ảnh tối đa là 2MB.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'tags.required' => 'Vui lòng chọn tag.',
            'tags.string' => 'Tag phải là chuỗi.',
        ]);

        $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'blogs', $blog->thumbnail);

        $blog->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'summary' => $request->summary,
            'content' => $request->content,
            'thumbnail' => $thumbnailPath,
            'status' => $request->status,
            'tags' => $request->tags,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Cập nhật bài viết thành công.');
    }

    public function destroy(Blog $blog)
    {
        $this->deleteImage($blog->thumbnail);
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Xóa bài viết thành công.');
    }
}