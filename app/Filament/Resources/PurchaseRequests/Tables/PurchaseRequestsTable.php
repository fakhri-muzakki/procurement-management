<?php

namespace App\Filament\Resources\PurchaseRequests\Tables;

use App\Enums\ApprovalAction;
use App\Enums\PurchaseRequestStatus;
use App\Models\ApprovalHistory;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\DeleteAction;

class PurchaseRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('request_no')
                    ->searchable(),
                TextColumn::make('requester.name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => match ($state->value) {
                        'draft' => 'gray',
                        'pending_manager' => 'warning',
                        'pending_finance' => 'info',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('submitted_at')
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
                EditAction::make(),
                // DeleteAction::make()
                Action::make('approve')
                    ->label('Approve')
                    ->requiresConfirmation()
                    ->icon('heroicon-o-check-circle')
                    ->visible(
                        fn($record) =>
                        $record->status === PurchaseRequestStatus::PENDING_MANAGER
                            && Filament::auth()->user()->hasRole('manager')
                    )
                    ->action(fn($record) => $record->approveByManager()),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-no-symbol')
                    ->visible(
                        fn($record) =>
                        $record->status === PurchaseRequestStatus::PENDING_MANAGER
                            && auth()->user()->hasRole('manager') && $record->status !== PurchaseRequestStatus::REJECTED
                    )
                    ->form([
                        Textarea::make('notes')
                            ->label('Reason')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $record->reject(
                            notes: $data['notes']
                        );
                    }),
                Action::make('financeApprove')
                    ->label('Approve')
                    ->requiresConfirmation()
                    ->icon('heroicon-o-check-circle')
                    ->visible(
                        fn($record) =>
                        $record->status === PurchaseRequestStatus::PENDING_FINANCE
                            && auth()->user()->hasRole('finance')
                    )
                    ->action(
                        fn($record) => $record->approveByFinance()
                    ),
                Action::make('financeReject')
                    ->label('Reject')
                    ->icon('heroicon-o-no-symbol')
                    ->form([
                        Textarea::make('notes')
                            ->required(),
                    ])
                    ->visible(
                        fn($record) =>
                        $record->status === PurchaseRequestStatus::PENDING_FINANCE
                            && auth()->user()->hasRole('finance') && $record->status !== PurchaseRequestStatus::REJECTED
                    )
                    ->action(function ($record, array $data) {
                        $record->rejectByFinance(
                            notes: $data['notes']
                        );
                    }),
                Action::make('submit')
                    ->label('Submit')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->visible(
                        fn($record) =>
                        $record->status === PurchaseRequestStatus::DRAFT
                    )
                    ->action(function ($record) {
                        $record->update([
                            'status' => PurchaseRequestStatus::PENDING_MANAGER,
                            'submitted_at' => now(),
                        ]);

                        /** @var \App\Models\User user */
                        $user = Auth::user();

                        ApprovalHistory::create([
                            'purchase_request_id' => $record->id,
                            'approver_id' => $user->id,
                            // 'approver_id' => auth()->id(),
                            'action' => ApprovalAction::SUBMITTED,
                            'acted_at' => now(),
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
