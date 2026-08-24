<?php

namespace App\Http\Controllers;

use App\Models\QualityCertificate;
use App\Models\Notification;
use Illuminate\Http\Request;

class QualityCertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = QualityCertificate::with(['product.company', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('created_at', 'desc')->paginate(15),
        ]);
    }

    public function approve(Request $request, $id)
    {
        $cert = QualityCertificate::with('product.company.user')->findOrFail($id);

        $cert->update([
            'status' => 'approved',
            'approved_by' => $request->user() ? $request->user()->id : null,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        if ($cert->product && $cert->product->company && $cert->product->company->user) {
            Notification::create([
                'user_id' => $cert->product->company->user->id,
                'title' => 'تم اعتماد شهادة الجودة',
                'message' => "تم اعتماد شهادة الجودة رقم ({$cert->certificate_number}) لمنتج {$cert->product->name}.",
                'type' => 'product_approval',
                'severity' => 'success',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم اعتماد شهادة الجودة بنجاح',
            'data' => $cert,
        ]);
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        $cert = QualityCertificate::with('product.company.user')->findOrFail($id);

        $cert->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        if ($cert->product && $cert->product->company && $cert->product->company->user) {
            Notification::create([
                'user_id' => $cert->product->company->user->id,
                'title' => 'تم رفض شهادة الجودة',
                'message' => "تم رفض شهادة الجودة رقم ({$cert->certificate_number}) لمنتج {$cert->product->name}. السبب: {$request->reason}",
                'type' => 'product_approval',
                'severity' => 'danger',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم رفض شهادة الجودة وتدوين سبب الرفض',
            'data' => $cert,
        ]);
    }
}
