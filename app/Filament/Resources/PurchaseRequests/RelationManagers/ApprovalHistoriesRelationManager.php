<?php

namespace App\Filament\Resources\PurchaseRequests\RelationManagers;

use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
// use Filament\Actions\AssociateAction;
// use Filament\Actions\BulkActionGroup;
// use Filament\Actions\CreateAction;
// use Filament\Actions\DeleteAction;
// use Filament\Actions\DeleteBulkAction;
// use Filament\Actions\DissociateAction;
// use Filament\Actions\DissociateBulkAction;
// use Filament\Actions\EditAction;
// use Filament\Forms\Components\TextInput;
// use Filament\Infolists\Components\TextEntry;
// use Filament\Schemas\Schema;

class ApprovalHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'approvalHistories';

    // public function form(Schema $schema): Schema
    // {
    //     return $schema
    //         ->components([
    //             TextInput::make('notes')
    //                 ->required()
    //                 ->maxLength(255),
    //         ]);
    // }

    // public function infolist(Schema $schema): Schema
    // {
    //     return $schema
    //         ->components([
    //             TextEntry::make('notes'),
    //         ]);
    // }

    // public function table(Table $table): Table
    // {
    //     return $table
    //         ->recordTitleAttribute('notes')
    //         ->columns([
    //             TextColumn::make('notes')
    //                 ->searchable(),
    //         ])
    //         ->filters([
    //             //
    //         ])
    //         ->headerActions([
    //             CreateAction::make(),
    //             AssociateAction::make(),
    //         ])
    //         ->recordActions([
    //             ViewAction::make(),
    //             EditAction::make(),
    //             DissociateAction::make(),
    //             DeleteAction::make(),
    //         ])
    //         ->toolbarActions([
    //             BulkActionGroup::make([
    //                 DissociateBulkAction::make(),
    //                 DeleteBulkAction::make(),
    //             ]),
    //         ]);
    // }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('action')
                    ->badge(),

                TextColumn::make('approver.name')
                    ->label('Approver'),

                TextColumn::make('notes')
                    ->limit(50),

                TextColumn::make('acted_at')
                    ->dateTime(),
            ])
            ->defaultSort('acted_at', 'desc')
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
