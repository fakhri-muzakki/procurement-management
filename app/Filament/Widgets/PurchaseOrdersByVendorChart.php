<?php

namespace App\Filament\Widgets;

use App\Models\PurchaseOrder;
use Filament\Widgets\ChartWidget;

class PurchaseOrdersByVendorChart extends ChartWidget
{
    protected ?string $heading = 'Purchase Orders by Vendor';

    protected function getData(): array
    {
        $data = PurchaseOrder::query()
            ->selectRaw('vendors.name as vendor_name')
            ->selectRaw('COUNT(purchase_orders.id) as total')
            ->join(
                'vendors',
                'vendors.id',
                '=',
                'purchase_orders.vendor_id'
            )
            ->groupBy('vendors.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Purchase Orders',
                    'data' => $data->pluck('total')->toArray(),
                ],
            ],
            'labels' => $data->pluck('vendor_name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
