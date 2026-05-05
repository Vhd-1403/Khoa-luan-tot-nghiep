<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)->latest()->take(5)->get();
        
        // Calculate statistics
        $totalSpent = Order::where('user_id', $user->id)
            ->where('payment_status', 'paid')
            ->sum('final_amount');
            
        $totalOrdersCount = Order::where('user_id', $user->id)->count();
        $pendingOrdersCount = Order::where('user_id', $user->id)->where('status', 'pending')->count();

        return view('frontend.account.dashboard', compact('user', 'recentOrders', 'totalSpent', 'totalOrdersCount', 'pendingOrdersCount'));
    }

    public function orders(Request $request)
    {
        $query = Order::where('user_id', Auth::id())->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $orders = $query->with(['items.variant.product'])->paginate(10);
        return view('frontend.account.orders', compact('orders'));
    }

    public function orderShow($order_code)
    {
        $order = Order::with('items.variant.product')
            ->where('user_id', Auth::id())
            ->where('order_code', $order_code)
            ->firstOrFail();
        return view('frontend.account.order_show', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('frontend.account.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'phone']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Thông tin cá nhân đã được cập nhật.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->back()->with('success', 'Mật khẩu đã được thay đổi thành công.');
    }
}
