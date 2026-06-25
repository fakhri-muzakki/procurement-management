<?php

namespace App\Filament\Widgets;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProcurementStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Purchase Requests',
                PurchaseRequest::count()
            ),

            Stat::make(
                'Purchase Orders',
                PurchaseOrder::count()
            ),

            Stat::make(
                'Goods Receipts',
                GoodsReceipt::count()
            ),

            Stat::make(
                'Pending Requests',
                PurchaseRequest::whereIn('status', [
                    'pending_manager',
                    'pending_finance',
                    'pending_purchasing',
                ])->count()
            ),
        ];
    }
}
