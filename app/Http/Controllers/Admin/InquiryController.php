<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Schema;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inquiry::query()->with('product')->latest();
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        
        // Search by name, phone, address, or product title
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('product', function($q2) use ($search) {
                      $q2->where('title', 'like', "%{$search}%");
                  });
            });
        }
        
        $inquiries = $query->paginate(15)->withQueryString();
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function create()
    {
        // fetch products that are available and visible to be selectable for inquiries
        $products = Product::where('status', 'available')
            ->when(
                Schema::hasColumn((new Product)->getTable(), 'is_visible'),
                function ($q) { return $q->where('is_visible', true); },
                function ($q) { return $q; }
            )
            ->get()
            ->unique('title'); // Ensure unique titles in dropdown
        return view('admin.inquiries.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'qty' => 'required|integer|min:1',
            'message' => 'nullable|string',
            'status' => 'required|in:paid,unpaid'
        ]);

        $inquiry = Inquiry::create($data);
        
        // If created as paid, reduce stock immediately
        if ($data['status'] === 'paid') {
            $product = Product::find($data['product_id']);
            if ($product) {
                $product->stock = max(0, $product->stock - $data['qty']);
                $product->save();
                Log::info("Stock reduced for product {$product->id}: -{$data['qty']} (New Order #{$inquiry->id} created as paid)");
            }
        }

        return redirect()->route('admin.inquiries.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function edit(Inquiry $inquiry)
    {
        // load products for selection (same criteria as create)
        $products = Product::where('status', 'available')
            ->when(
                Schema::hasColumn((new Product)->getTable(), 'is_visible'),
                function ($q) { return $q->where('is_visible', true); },
                function ($q) { return $q; }
            )
            ->get();

        return view('admin.inquiries.edit', compact('inquiry', 'products'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'qty' => 'required|integer|min:1',
            'message' => 'nullable|string',
            'status' => 'required|in:paid,unpaid'
        ]);

        $oldStatus = $inquiry->status;
        $oldQty = $inquiry->qty;
        $oldProductId = $inquiry->product_id;
        $newStatus = $data['status'];
        $newQty = $data['qty'];
        $newProductId = $data['product_id'];
        
        // Handle stock adjustments
        // Step 1: If old status was 'paid', restore the old stock
        if ($oldStatus === 'paid') {
            $oldProduct = Product::find($oldProductId);
            if ($oldProduct) {
                $oldProduct->stock = $oldProduct->stock + $oldQty;
                $oldProduct->save();
                Log::info("Stock restored for product {$oldProduct->id}: +{$oldQty} (Order #{$inquiry->id} being edited)");
            }
        }
        
        // Step 2: If new status is 'paid', reduce the new stock
        if ($newStatus === 'paid') {
            $newProduct = Product::find($newProductId);
            if ($newProduct) {
                $newProduct->stock = max(0, $newProduct->stock - $newQty);
                $newProduct->save();
                Log::info("Stock reduced for product {$newProduct->id}: -{$newQty} (Order #{$inquiry->id} updated to paid)");
            }
        }

        $inquiry->update($data);

        return redirect()->route('admin.inquiries.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();
        return redirect()->route('admin.inquiries.index')->with('success', 'Transaksi berhasil dihapus');
    }

    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate(['status' => 'required|in:paid,unpaid']);
        
        $oldStatus = $inquiry->status;
        $newStatus = $data['status'];
        
        // Get the product for stock management
        $product = Product::find($inquiry->product_id);
        
        if ($product && $inquiry->qty) {
            // Case 1: Status changed TO 'paid' (reduce stock)
            if ($newStatus === 'paid' && $oldStatus !== 'paid') {
                $product->stock = max(0, $product->stock - $inquiry->qty);
                $product->save();
                Log::info("Stock reduced for product {$product->id}: -{$inquiry->qty} (Order #{$inquiry->id} marked as paid)");
            }
            
            // Case 2: Status changed FROM 'paid' to something else (restore stock)
            if ($oldStatus === 'paid' && $newStatus !== 'paid') {
                $product->stock = $product->stock + $inquiry->qty;
                $product->save();
                Log::info("Stock restored for product {$product->id}: +{$inquiry->qty} (Order #{$inquiry->id} status changed from paid)");
            }
        }
        
        $inquiry->status = $newStatus;
        $inquiry->save();
        
        // Redirect back to the previous page (works for both index and show page)
        return redirect()->back()->with('success', 'Status berhasil diperbarui & stok telah disesuaikan');
    }

    public function reply(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate(['message' => 'required|string']);
        // Simple internal reply: log and flash. In future we can send email and store notes table.
        Log::info('Admin reply to inquiry '.$inquiry->id.' by user '.Auth::id().': '.$data['message']);
        return redirect()->route('admin.inquiries.show', $inquiry)->with('success', 'Reply saved (logged).');
    }

    public function export()
    {
        $filename = 'inquiries-'.date('Ymd-His').'.csv';
        $response = new StreamedResponse(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id','product_id','name','email','phone','qty','message','status','created_at']);
            Inquiry::orderBy('id')->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $r) {
                    fputcsv($handle, [$r->id,$r->product_id,$r->name,$r->email,$r->phone,$r->qty,$r->message,$r->status,$r->created_at]);
                }
            });
            fclose($handle);
        });
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        return $response;
    }
}
