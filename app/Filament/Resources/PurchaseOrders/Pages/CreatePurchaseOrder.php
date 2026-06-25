<?php

namespace App\Filament\Resources\PurchaseOrders\Pages;

use App\Enums\PurchaseOrderStatus;
use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use Filament\Resources\Pages\CreateRecord;

class CreatePurchaseOrder extends CreateRecord
{
    protected static string $resource = PurchaseOrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['po_number'] = PurchaseOrder::generatePoNumber();
        $data['status'] = PurchaseOrderStatus::DRAFT;

        return $data;
    }

    protected function afterCreate(): void
    {
        $purchaseRequest = $this->record->purchaseRequest;

        $purchaseRequest->completeAfterPurchaseOrderCreated();
    }
}
