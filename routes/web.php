<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Front\ProductController as FrontProductController;


use App\Models\Category;
use App\Models\Product;

Route::get('/', function () {
    // Fetch all visible products
    $products = Product::where('is_visible', 1)
        ->latest()
        ->get()
        ->map(function ($p) {
            $img = $p->images()->first();
            $imageUrl = $img ? asset($img->path) : asset('images/sample-product.jpg');

            return [
                'name' => $p->title,
                'slug' => $p->slug,
                'price' => 'Rp' . number_format($p->price, 0, ',', '.'),
                'desc' => $p->description,
                'image' => $imageUrl,
                'stock' => $p->stock,
                'status' => $p->status, // available, unavailable, preorder
            ];
        });

    return view('welcome', compact('products'));
});

// Dynamic category page: show all products for a given category slug
Route::get('/menu/{slug}', function ($slug) {
    $category = Category::where('slug', $slug)->firstOrFail();

    // Paginate 10 products per page
    $products = Product::where('category_id', $category->id)
        ->where('is_visible', 1)
        ->with('images')
        ->paginate(9);

    return view('menu.category', compact('category', 'products'));
})->name('menu.category');

Route::get('/menu', function () {
    return view('menu_product');
})->name('menu.products');

Route::get('/produk/{slug}', [FrontProductController::class, 'show'])->name('front.product.show');
Route::post('/produk/order', [FrontProductController::class, 'storeOrder'])->name('front.product.order');

// Routes for categories are handled dynamically via /menu/{slug}

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('profile/info', [DashboardController::class, 'updateProfileInfo'])->name('profile.info');
        Route::put('profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password');
        Route::resource('products', ProductController::class)->names('products');
        Route::patch('products/{product}/toggle-visibility', [ProductController::class, 'toggleVisibility'])->name('products.toggle-visibility');

        // Inquiries (Inbox)
        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/create', [InquiryController::class, 'create'])->name('inquiries.create');
        Route::post('inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
        Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::get('inquiries/{inquiry}/edit', [InquiryController::class, 'edit'])->name('inquiries.edit');
    Route::patch('inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
    Route::delete('inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
        Route::patch('inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::post('inquiries/{inquiry}/reply', [InquiryController::class, 'reply'])->name('inquiries.reply');
        Route::get('inquiries-export', [InquiryController::class, 'export'])->name('inquiries.export');
    });
});
