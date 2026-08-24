<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Notification;
use App\Models\User;

class ShortagePredictionService
{
    /**
     * Analyze current inventory across all crops and detect critical deficit risks.
     */
    public function analyzeNationalStock(): array
    {
        $criticalAlerts = [];
        $lowInventories = Inventory::with('product.company', 'product.category', 'product.state')
            ->whereColumn('quantity', '<=', 'minimum_threshold')
            ->orWhere('quantity', '<', 250)
            ->get();

        foreach ($lowInventories as $inv) {
            $product = $inv->product;
            if (!$product) continue;

            $deficitPercentage = ($inv->minimum_threshold > 0)
                ? round((($inv->minimum_threshold - $inv->quantity) / $inv->minimum_threshold) * 100, 1)
                : 0;

            $alert = [
                'crop_name' => $product->name,
                'state' => $product->state ? $product->state->name : 'غير محدد',
                'current_stock' => $inv->quantity,
                'threshold' => $inv->minimum_threshold,
                'unit' => $product->unit,
                'severity' => ($inv->quantity <= ($inv->minimum_threshold * 0.5)) ? 'danger' : 'warning',
                'recommendation' => "يوصى بفتح قنوات التوريد من الولايات المجاورة أو تحفيز المزارع على الحصاد المبكر لتفادي فجوة العرض.",
            ];

            $criticalAlerts[] = $alert;
        }

        return $criticalAlerts;
    }

    /**
     * Broadcast shortage warning to ministry admins
     */
    public function notifyMinistry(array $shortageData): void
    {
        $admins = User::where('role', 'ministry_admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => "إنذار مبكر: نقص متوقع في محصول {$shortageData['crop_name']}",
                'message' => "انخفض المخزون الحالي إلى {$shortageData['current_stock']} {$shortageData['unit']} في {$shortageData['state']}. {$shortageData['recommendation']}",
                'type' => 'shortage_alert',
                'severity' => $shortageData['severity'],
            ]);
        }
    }
}
