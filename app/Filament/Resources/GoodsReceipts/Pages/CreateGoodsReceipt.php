<?php

namespace App\Filament\Resources\GoodsReceipts\Pages;

use App\Enums\ApprovalAction;
use App\Enums\PurchaseOrderStatus;
use App\Enums\PurchaseRequestStatus;
use App\Filament\Resources\GoodsReceipts\GoodsReceiptResource;
use App\Models\ApprovalHistory;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Override;

class CreateGoodsReceipt extends CreateRecord
{
    protected static string $resource = GoodsReceiptResource::class;

    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['received_by'] = Auth::id();

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var GoodsReceipt $goodsReceipt */
        $goodsReceipt = $this->record;

        $purchaseOrder = $goodsReceipt->purchaseOrder;

        $purchaseOrder->update([
            'status' => PurchaseOrderStatus::RECEIVED,
        ]);

        $purchaseOrder->purchaseRequest->update([
            'status' => PurchaseRequestStatus::COMPLETED,
        ]);

        ApprovalHistory::create([
            'purchase_request_id' => $purchaseOrder->purchase_request_id,
            'approver_id' => Auth::id(),
            'action' => ApprovalAction::APPROVED,
            'notes' => 'Goods Received',
            'acted_at' => now(),
        ]);
    }
}
