<?php

namespace App\Filament\Resources;

use App\Models\ConfirmQuotation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use App\Filament\Resources\ConfirmQuotationResource\Pages;
use Filament\Forms\Components\TextInput;

class ConfirmQuotationResource extends Resource
{
    protected static ?string $model = ConfirmQuotation::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    protected static ?string $navigationLabel = 'Confirmed Quotations';
    protected static ?string $pluralModelLabel = 'Confirmed Quotations';
    protected static ?string $modelLabel = 'Confirmed Quotation';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('quotation_id')->numeric()->required(),
            TextInput::make('confirmed_by')->disabled(),
        ]);
    }

   public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('quotation.quotation_no')
                    ->label('Quotation No')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('quotation.customer_name')
                    ->label('Customer Name')
                    ->searchable(),

                TextColumn::make('quotation.phone_number')
                    ->label('Phone Number'),

                TextColumn::make('quotation.bus_type_id')
                    ->label('Bus Type ID'),

                TextColumn::make('quotation.hire_type')
                    ->label('Hire Type'),

                TextColumn::make('quotation.total_distance')
                    ->label('Total Distance (km)'),

                TextColumn::make('quotation.estimated_amount')
                    ->label('Estimated Amount')
                    ->money('LKR'), // You can change currency if needed

                TextColumn::make('created_at')
                    ->label('Confirmed At')
                    ->dateTime(),
            ])
            ->defaultSort('created_at', 'desc');
    }


    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConfirmQuotations::route('/'),
        ];
    }
}



