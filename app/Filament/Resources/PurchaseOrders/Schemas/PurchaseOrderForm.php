<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Enums\PurchaseRequestStatus;
use App\Models\PurchaseRequest;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('purchase_request_id')
                    ->label('Purchase Request')
                    ->options(
                        PurchaseRequest::query()
                            ->where(
                                'status',
                                PurchaseRequestStatus::PENDING_PURCHASING
                            )
                            ->doesntHave('purchaseOrder')
                            ->pluck(
                                'request_no',
                                'id'
                            )
                    )
                    ->searchable()
                    ->required(),

                Select::make('vendor_id')
                    ->relationship(
                        'vendor',
                        'name'
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}
