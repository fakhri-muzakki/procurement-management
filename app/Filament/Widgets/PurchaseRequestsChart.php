<?php

namespace App\Filament\Widgets;

use App\Models\PurchaseRequest;
use Filament\Widgets\ChartWidget;

class PurchaseRequestsChart extends ChartWidget
{
    protected ?string $heading = 'Purchase Requests per Month';

    protected function getData(): array
    {
        $data = PurchaseRequest::query()
            ->selectRaw("
                TO_CHAR(created_at, 'Mon') as month,
                COUNT(*) as total,
                EXTRACT(MONTH FROM created_at) as month_number
            ")
            ->whereYear('created_at', now()->year)
            ->groupBy('month', 'month_number')
            ->orderBy('month_number')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Purchase Requests',
                    'data' => $data->pluck('total')->toArray(),
                ],
            ],
            'labels' => $data->pluck('month')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
