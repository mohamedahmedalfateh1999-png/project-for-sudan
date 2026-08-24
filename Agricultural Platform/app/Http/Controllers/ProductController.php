<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Price;
use App\Models\QualityCertificate;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['company', 'farm', 'category', 'state', 'city', 'qualityCertificates', 'inventory']);

        // Only show approved products for public / buyers unless specified (or if company is viewing own products)
        if (!$request->has('include_all') || !$request->user() || !$request->user()->isMinistryAdmin()) {
            if ($request->user() && $request->user()->isCompany()) {
                // If company is filtering their own products, include pending
                if ($request->has('my_products')) {
                    $companyId = $request->user()->company ? $request->user()->company->id : 0;
                    $query->where('company_id', $companyId);
                } else {
                    $query->where('status', 'approved');
                }
            } else {
                $query->where('status', 'approved');
            }
        }

        // Filters
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhereHas('company', function ($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%");
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('quality')) {
            $query->where('quality', $request->quality);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'quantity_high':
                $query->orderBy('quantity', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $perPage = $request->get('per_page', 12);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function show($id)
    {
        $product = Product::with([
            'company.user',
            'farm.location',
            'category',
            'state',
            'city',
            'qualityCertificates',
            'inventory',
            'prices' => function ($q) {
                $q->orderBy('date', 'desc')->take(10);
            }
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'quality' => 'required|in:درجة أولى,صادر,استهلاك محلي',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'reference_price' => 'nullable|numeric|min:0',
            'harvest_date' => 'nullable|date',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'farm_id' => 'nullable|exists:farms,id',
            'image' => 'nullable|string', // URL or base64
            'certificate_number' => 'nullable|string|max:100',
            'quality_type' => 'nullable|string|max:100',
        ]);

        $company = $request->user()->company;
        if (!$company) {
            return response()->json(['success' => false, 'message' => 'يجب ربط الحساب بشركة أو مزرعة مسجلة أولاً'], 422);
        }

        $product = Product::create([
            'company_id' => $company->id,
            'farm_id' => $validated['farm_id'] ?? null,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'quality' => $validated['quality'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'reference_price' => $validated['reference_price'] ?? $validated['price'],
            'image' => $validated['image'] ?? 'https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?auto=format&fit=crop&w=800&q=80',
            'status' => 'pending', // Requires ministry approval
            'harvest_date' => $validated['harvest_date'] ?? now()->toDateString(),
            'state_id' => $validated['state_id'] ?? $company->state_id,
            'city_id' => $validated['city_id'] ?? $company->city_id,
        ]);

        // Create inventory
        Inventory::create([
            'product_id' => $product->id,
            'warehouse_name' => 'مستودع المنشأة الرئيسي',
            'quantity' => $product->quantity,
            'minimum_threshold' => 50,
            'last_updated' => now(),
        ]);

        // Price log
        Price::create([
            'product_id' => $product->id,
            'price' => $product->price,
            'reference_price' => $product->reference_price,
            'date' => now()->toDateString(),
            'note' => 'السعر المبدئي عند إضافة المنتج',
        ]);

        // Quality cert if provided
        if (!empty($validated['certificate_number'])) {
            QualityCertificate::create([
                'product_id' => $product->id,
                'certificate_number' => $validated['certificate_number'],
                'issuing_authority' => 'الهيئة العامة للرقابة والمواصفات',
                'quality_type' => $validated['quality_type'] ?? 'شهادة فحص ومطابقة',
                'file' => null,
                'status' => 'pending',
            ]);
        }

        // Notify ministry admins
        $ministryAdmins = User::where('role', 'ministry_admin')->get();
        foreach ($ministryAdmins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'منتج جديد بانتظار الاعتماد',
                'message' => "قامت {$company->name} بإضافة منتج جديد: {$product->name} بانتظار المراجعة والاعتماد.",
                'type' => 'product_approval',
                'severity' => 'info',
                'related_entity_type' => 'Product',
                'related_entity_id' => $product->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج بنجاح وحالته الآن قيد المراجعة والاعتماد من الوزارة',
            'data' => $product->load('inventory', 'category', 'company'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'quality' => 'sometimes|in:درجة أولى,صادر,استهلاك محلي',
            'quantity' => 'sometimes|numeric|min:0',
            'unit' => 'sometimes|string|max:50',
            'price' => 'sometimes|numeric|min:0',
            'reference_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|string',
            'harvest_date' => 'nullable|date',
        ]);

        $oldPrice = $product->price;
        $product->update($validated);

        if (isset($validated['price']) && $validated['price'] != $oldPrice) {
            Price::create([
                'product_id' => $product->id,
                'price' => $product->price,
                'reference_price' => $product->reference_price,
                'date' => now()->toDateString(),
                'note' => 'تحديث السعر من قبل المنشأة',
            ]);
        }

        if (isset($validated['quantity'])) {
            $inventory = $product->inventory;
            if ($inventory) {
                $inventory->update([
                    'quantity' => $validated['quantity'],
                    'last_updated' => now(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات المنتج بنجاح',
            'data' => $product->load('inventory', 'category', 'company'),
        ]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج بنجاح',
        ]);
    }

    public function approve(Request $request, $id)
    {
        $product = Product::with('company.user')->findOrFail($id);

        $validated = $request->validate([
            'quality' => 'required|in:درجة أولى,صادر,استهلاك محلي',
            'reference_price' => 'nullable|numeric|min:0',
        ]);

        $product->update([
            'status' => 'approved',
            'quality' => $validated['quality'],
            'reference_price' => $validated['reference_price'] ?? $product->reference_price,
            'rejection_reason' => null,
        ]);

        // Auto approve associated certificates
        $product->qualityCertificates()->where('status', 'pending')->update([
            'status' => 'approved',
            'approved_by' => $request->user() ? $request->user()->id : null,
            'approved_at' => now(),
        ]);

        // Notify company
        if ($product->company && $product->company->user) {
            Notification::create([
                'user_id' => $product->company->user->id,
                'title' => 'تم اعتماد منتجك بنجاح',
                'message' => "تم اعتماد منتج {$product->name} بتصنيف ({$product->quality}) وهو الآن متاح في السوق الزراعي العام.",
                'type' => 'product_approval',
                'severity' => 'success',
                'related_entity_type' => 'Product',
                'related_entity_id' => $product->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم اعتماد المنتج ونشره في السوق العام بنجاح',
            'data' => $product,
        ]);
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        $product = Product::with('company.user')->findOrFail($id);

        $product->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        // Notify company
        if ($product->company && $product->company->user) {
            Notification::create([
                'user_id' => $product->company->user->id,
                'title' => 'تم رفض اعتماد المنتج',
                'message' => "تم رفض اعتماد منتج {$product->name}. سبب الرفض: {$request->reason}",
                'type' => 'product_approval',
                'severity' => 'danger',
                'related_entity_type' => 'Product',
                'related_entity_id' => $product->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم رفض المنتج وتوجيه سبب الرفض إلى المنشأة',
            'data' => $product,
        ]);
    }
}
