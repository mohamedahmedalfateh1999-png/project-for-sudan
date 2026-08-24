<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\ProductionRecord;
use App\Models\PriceIndex;
use App\Models\Company;
use App\Models\Farm;
use App\Models\QualityCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function generate(Request $request)
    {
        $type = $request->get('type', 'inventory'); // inventory, production, prices, regional, quality, companies

        switch ($type) {
            case 'inventory':
                $data = Inventory::with(['product.company', 'product.category', 'product.state'])->get()->map(function ($item) {
                    return [
                        'crop_name' => $item->product ? $item->product->name : '-',
                        'company' => $item->product && $item->product->company ? $item->product->company->name : '-',
                        'warehouse' => $item->warehouse_name,
                        'quantity' => $item->quantity . ' ' . ($item->product ? $item->product->unit : 'طن'),
                        'threshold' => $item->minimum_threshold,
                        'status' => ($item->quantity <= $item->minimum_threshold) ? 'منخفض / خطر' : 'آمن ومستقر',
                        'last_updated' => $item->last_updated ? $item->last_updated->format('Y-m-d') : '-',
                    ];
                });
                $title = 'تقرير المخزون الزراعي الوطني الشامل';
                break;

            case 'production':
                $data = ProductionRecord::with(['farm.company', 'farm.state', 'product'])->get()->map(function ($item) {
                    return [
                        'farm' => $item->farm ? $item->farm->name : '-',
                        'company' => $item->farm && $item->farm->company ? $item->farm->company->name : '-',
                        'crop' => $item->product ? $item->product->name : '-',
                        'quantity' => $item->quantity . ' ' . $item->unit,
                        'season' => $item->season,
                        'area' => $item->cultivated_area_feddan . ' فدان',
                        'date' => $item->production_date ? $item->production_date->format('Y-m-d') : '-',
                    ];
                });
                $title = 'تقرير سجلات الإنتاج والحصاد الزراعي';
                break;

            case 'prices':
                $data = PriceIndex::all()->map(function ($item) {
                    return [
                        'crop' => $item->crop_name,
                        'avg_price' => $item->average_price . ' ج.س',
                        'min_price' => $item->minimum_price . ' ج.س',
                        'max_price' => $item->maximum_price . ' ج.س',
                        'reference_price' => $item->reference_price . ' ج.س',
                        'change' => $item->change_percentage . '%',
                        'market_state' => $item->market_state,
                        'date' => $item->date ? $item->date->format('Y-m-d') : '-',
                    ];
                });
                $title = 'تقرير مؤشرات الأسعار الزراعية والأسعار الاسترشادية';
                break;

            case 'quality':
                $data = QualityCertificate::with(['product.company'])->get()->map(function ($item) {
                    return [
                        'certificate_number' => $item->certificate_number,
                        'crop' => $item->product ? $item->product->name : '-',
                        'company' => $item->product && $item->product->company ? $item->product->company->name : '-',
                        'authority' => $item->issuing_authority,
                        'quality_type' => $item->quality_type,
                        'status' => $item->status,
                        'approved_at' => $item->approved_at ? $item->approved_at->format('Y-m-d') : 'قيد الانتظار',
                    ];
                });
                $title = 'تقرير شهادات الجودة والاعتماد والتصدير';
                break;

            default:
                $data = Company::with(['state', 'city', 'farms', 'products'])->get()->map(function ($item) {
                    return [
                        'company' => $item->name,
                        'register' => $item->commercial_register,
                        'state' => $item->state ? $item->state->name : '-',
                        'farms_count' => $item->farms->count(),
                        'products_count' => $item->products->count(),
                        'phone' => $item->phone,
                    ];
                });
                $title = 'دليل وسجل الشركات والمزارع المسجلة';
                break;
        }

        if ($request->get('export') === 'csv') {
            $csvFileName = 'report_' . $type . '_' . date('Y_m_d') . '.csv';
            $headers = [
                "Content-type" => "text/csv; charset=UTF-8",
                "Content-Disposition" => "attachment; filename=$csvFileName",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $callback = function () use ($data) {
                $file = fopen('php://output', 'w');
                fputs($file, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel Arabic support
                if ($data->isNotEmpty()) {
                    fputcsv($file, array_keys($data->first()));
                    foreach ($data as $row) {
                        fputcsv($file, array_values($row));
                    }
                }
                fclose($file);
            };

            return Response::stream($callback, 200, $headers);
        }

        return response()->json([
            'success' => true,
            'title' => $title,
            'type' => $type,
            'total_rows' => $data->count(),
            'generated_at' => now()->toDateTimeString(),
            'data' => $data,
        ]);
    }
}
