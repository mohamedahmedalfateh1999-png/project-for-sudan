<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = QuoteRequest::with(['buyer', 'company', 'product']);

        if ($user && $user->isCompany()) {
            $companyId = $user->company ? $user->company->id : 0;
            $query->where('company_id', $companyId);
        } elseif ($user && $user->isBuyer()) {
            $query->where('buyer_id', $user->id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'buyer_name' => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:50',
            'buyer_email' => 'nullable|email',
            'requested_quantity' => 'required|numeric|min:0.1',
            'target_price' => 'nullable|numeric|min:0',
            'delivery_location' => 'nullable|string|max:255',
            'delivery_date' => 'nullable|date',
            'message' => 'nullable|string',
        ]);

        $product = Product::with('company.user')->findOrFail($validated['product_id']);

        $quoteRequest = QuoteRequest::create([
            'buyer_id' => $request->user() ? $request->user()->id : null,
            'company_id' => $product->company_id,
            'product_id' => $product->id,
            'buyer_name' => $validated['buyer_name'],
            'buyer_phone' => $validated['buyer_phone'],
            'buyer_email' => $validated['buyer_email'] ?? null,
            'requested_quantity' => $validated['requested_quantity'],
            'target_price' => $validated['target_price'] ?? null,
            'delivery_location' => $validated['delivery_location'] ?? null,
            'delivery_date' => $validated['delivery_date'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        // Notify supplier
        if ($product->company && $product->company->user) {
            Notification::create([
                'user_id' => $product->company->user->id,
                'title' => 'طلب عرض سعر جديد',
                'message' => "ورد طلب عرض سعر جديد من ({$validated['buyer_name']}) لطلب {$validated['requested_quantity']} {$product->unit} من {$product->name}.",
                'type' => 'quote_request',
                'severity' => 'info',
                'related_entity_type' => 'QuoteRequest',
                'related_entity_id' => $quoteRequest->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلب عرض السعر إلى المورد بنجاح',
            'data' => $quoteRequest,
        ], 201);
    }

    public function respond(Request $request, $id)
    {
        $quoteRequest = QuoteRequest::with('buyer')->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:responded,accepted,rejected',
            'quoted_price' => 'nullable|numeric|min:0',
            'supplier_response' => 'required|string',
        ]);

        $quoteRequest->update($validated);

        if ($quoteRequest->buyer_id) {
            Notification::create([
                'user_id' => $quoteRequest->buyer_id,
                'title' => 'تم الرد على طلب عرض السعر',
                'message' => "تم الرد على طلبك بخصوص {$quoteRequest->product->name}. رد المورد: {$validated['supplier_response']}",
                'type' => 'quote_request',
                'severity' => 'success',
                'related_entity_type' => 'QuoteRequest',
                'related_entity_id' => $quoteRequest->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ الرد على طلب عرض السعر بنجاح',
            'data' => $quoteRequest,
        ]);
    }
}
