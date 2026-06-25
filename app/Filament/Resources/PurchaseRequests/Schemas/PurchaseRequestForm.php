<?php

namespace App\Filament\Resources\PurchaseRequests\Schemas;

use App\Enums\PurchaseRequestStatus;
use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PurchaseRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('requester_id')
                    ->default(fn() => Filament::auth()->id()),

                // TextInput::make('request_no')
                //     ->required(),
                Hidden::make('status')
                    ->default(PurchaseRequestStatus::DRAFT->value),

                Textarea::make('reason')
                    ->columnSpanFull(),
                Hidden::make('submitted_at')
                    ->default(now()),
                Repeater::make('items')
                    ->relationship()
                    ->schema([
                        TextInput::make('item_name')
                            ->required(),

                        TextInput::make('qty')
                            ->numeric()
                            ->minValue(1)
                            ->required(),

                        TextInput::make('estimated_price')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        Textarea::make('specification')
                            ->rows(2),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->columnSpanFull()
                    ->addActionLabel('Tambah Item'),
            ]);
    }
}
