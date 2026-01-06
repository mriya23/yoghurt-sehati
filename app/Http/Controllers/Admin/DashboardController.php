<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Inquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Products (Show All)
        $productsQuery = Product::query();

        // Totals
        $totalProducts = $productsQuery->count();
        $visibleProducts = $productsQuery->where('is_visible', 1)->count();

        // Recent items for dashboard
        $recentProducts = $productsQuery->latest()->take(4)->get();

        // Inquiries (Show All)
        $recentInquiries = Inquiry::with('product')->latest()->take(5)->get();
        $totalInquiries = Inquiry::count();

        // Chart Data 1: Inquiry Status (Paid vs Unpaid)
        $paidInquiries = Inquiry::where('status', 'paid')->count();
        $unpaidInquiries = Inquiry::where('status', 'unpaid')->count();

        return view('admin.dashboard.index', compact(
            'user',
            'totalProducts',
            'visibleProducts',
            'recentProducts',
            'recentInquiries',
            'totalInquiries',
            'paidInquiries',
            'unpaidInquiries'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile.index', compact('user'));
    }

    public function updateProfileInfo(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini salah.');
        }

        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
