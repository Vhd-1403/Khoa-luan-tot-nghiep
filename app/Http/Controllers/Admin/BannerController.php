<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Traits\FileUploadTrait;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = Banner::latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('position')) {
            $query->where('position', $request->position);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $banners = $query->paginate(10)->withQueryString();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:banners',
            'image' => 'required|image|max:5120',
            'position' => 'nullable|integer',
        ]);

        $imagePath = $this->uploadImage($request->file('image'), 'banners');

        Banner::create([
            'title' => $request->title,
            'image' => $imagePath,
            'link' => $request->link,
            'position' => $request->position ?? 1,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Thêm banner thành công.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:banners,title,' . $banner->id,
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = $this->uploadImage($request->file('image'), 'banners', $banner->image);

        $banner->update([
            'title' => $request->title,
            'image' => $imagePath,
            'link' => $request->link,
            'position' => $request->position,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Cập nhật banner thành công.');
    }

    public function destroy(Banner $banner)
    {
        $this->deleteImage($banner->image);
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Xóa banner thành công.');
    }
}
