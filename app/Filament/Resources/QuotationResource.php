<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuotationResource\Pages;
use App\Filament\Resources\QuotationResource\RelationManagers;
use App\Models\Quotation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\BadgeColumn;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QuotationResource extends Resource
{
    protected static ?string $model = Quotation::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Inquirys';
    protected static ?string $navigationLabel = 'Quotations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('quotation_no')
                    ->label('Quotation No')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
                TextInput::make('customer_name')->required(),
                TextInput::make('phone_number')->required(),
                TextInput::make('email_address')->required()->email(),
                Textarea::make('special_requests')->columnSpanFull(),
                Select::make('bus_type_id')
                    ->label('Bus Type')
                    ->relationship('busType', 'vehicle_name')
                    ->required(),
                TextInput::make('hire_type')->required(),
                TextInput::make('number_of_buses')->numeric()->required(),
                TextInput::make('pickup_location')->required(),
                Textarea::make('drop_locations')
                    ->label('Drop Locations (JSON)')
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('total_distance')->label('Distance (km)')->numeric()->required(),
                TextInput::make('')->label('Estimated Amount')->numeric()->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('quotation_no')
                    ->label('Quotation No')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')->searchable()->sortable(),
                TextColumn::make('phone_number')->sortable(),
                TextColumn::make('busType.vehicle_name')->label('Bus Type')->sortable(),
                TextColumn::make('hire_type')->sortable(),
                TextColumn::make('total_distance')->label('Distance (km)'),
                TextColumn::make('estimated_amount')->label('Amount (₹)'),
                TextColumn::make('created_at')->dateTime()->label('Submitted At')->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(), // optional if editing allowed
                Tables\Actions\DeleteAction::make(), // optional
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotations::route('/'),
            'create' => Pages\CreateQuotation::route('/create'),
            'edit' => Pages\EditQuotation::route('/{record}/edit'),
        ];
    }
}
