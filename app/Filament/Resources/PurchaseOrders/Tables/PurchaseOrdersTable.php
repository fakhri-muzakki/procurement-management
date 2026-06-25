<?php

namespace App\Filament\Resources\PurchaseOrders\Tables;

use App\Enums\ApprovalAction;
use App\Enums\PurchaseOrderStatus;
use App\Models\ApprovalHistory;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PurchaseOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('id')
                //     ->label('ID')
                //     ->searchable(),
                TextColumn::make('po_number')
                    ->searchable(),
                TextColumn::make('purchaseRequest.request_no')
                    ->label('Purchase Request')
                    ->searchable(),
                TextColumn::make('vendor.name')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('send')
                    ->label('Send PO')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->visible(
                        fn($record) =>
                        $record->status === PurchaseOrderStatus::DRAFT && auth()->user()->hasAnyRole(["purchasing", "admin"])
                    )
                    ->action(function ($record) {

                        $record->update([
                            'status' => PurchaseOrderStatus::SENT,
                            'sent_at' => now(),
                        ]);

                        ApprovalHistory::create([
                            'purchase_request_id' => $record->purchase_request_id,
                            'approver_id' => auth()->id(),
                            'action' => ApprovalAction::APPROVED,
                            'notes' => 'Purchase Order Sent',
                            'acted_at' => now(),
                        ]);
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
