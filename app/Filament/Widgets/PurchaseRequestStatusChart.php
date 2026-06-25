<?php

namespace App\Filament\Widgets;

use App\Enums\PurchaseRequestStatus;
use App\Models\PurchaseRequest;
use Filament\Widgets\ChartWidget;

class PurchaseRequestStatusChart extends ChartWidget
{
    protected ?string $heading = 'Purchase Request Status Distribution';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'data' => [
                        PurchaseRequest::where(
                            'status',
                            PurchaseRequestStatus::DRAFT
                        )->count(),

                        PurchaseRequest::where(
                            'status',
                            PurchaseRequestStatus::PENDING_MANAGER
                        )->count(),

                        PurchaseRequest::where(
                            'status',
                            PurchaseRequestStatus::PENDING_FINANCE
                        )->count(),

                        PurchaseRequest::where(
                            'status',
                            PurchaseRequestStatus::PENDING_PURCHASING
                        )->count(),

                        PurchaseRequest::where(
                            'status',
                            PurchaseRequestStatus::COMPLETED
                        )->count(),

                        PurchaseRequest::where(
                            'status',
                            PurchaseRequestStatus::REJECTED
                        )->count(),
                    ],
                ],
            ],

            'labels' => [
                'Draft',
                'Pending Manager',
                'Pending Finance',
                'Pending Purchasing',
                'Completed',
                'Rejected',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
