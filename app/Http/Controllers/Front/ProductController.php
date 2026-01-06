<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Show the detailed product page.
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_visible', 1)
            ->with(['images', 'category'])
            ->firstOrFail();

        // Get related products from the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_visible', 1)
            ->take(4)
            ->with('images')
            ->get();

        return view('front.products.show', compact('product', 'relatedProducts'));
    }

    public function storeOrder(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Order Request Received', $request->all());

        try {
            $validated = $request->validate([
                'product_id' => 'required|exists:products,id',
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
                'flavor' => 'nullable|string',
                'qty' => 'required|integer|min:1',
            ]);

            // Creates a new "Inquiry" that acts as an Order
            $inquiry = \App\Models\Inquiry::create([
                'product_id' => $validated['product_id'],
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'qty' => $validated['qty'],
                'message' => "Flavor: " . ($validated['flavor'] ?? '-'),
                'status' => 'unpaid'
            ]);
            
            \Illuminate\Support\Facades\Log::info('Order Created: ID ' . $inquiry->id);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Order Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
