<?php

namespace App\Filament\Resources\GoodsReceipts\Schemas;

use App\Enums\PurchaseOrderStatus;
use App\Models\PurchaseOrder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GoodsReceiptForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('purchase_order_id')
                    ->label('Purchase Order')
                    ->options(
                        PurchaseOrder::query()
                            ->where('status', PurchaseOrderStatus::SENT)
                            ->whereDoesntHave('goodsReceipt')
                            ->pluck('po_number', 'id')
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('item_name')
                    ->required(),
                TextInput::make('qty')
                    ->required()
                    ->numeric()
                    ->minValue(1),
                TextInput::make('unit_price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                // TextInput::make('received_by'),
            ]);
    }
}
