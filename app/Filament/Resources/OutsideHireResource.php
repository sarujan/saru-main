<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OutsideHireResource\Pages;
use App\Filament\Resources\OutsideHireResource\RelationManagers;
use App\Models\OutsideHire;
use App\Models\TripVehicle;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms;
use Filament\Forms\Components\TextInput;

use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OutsideHireResource extends Resource
{
    protected static ?string $model = OutsideHire::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
        
        Select::make('trip_vehicle_id')
            ->label('Vehicle Name')
            ->relationship('tripVehicle', 'vehicle_name')
            ->searchable()
            ->required(),
        // TextInput::make('km_start')->tel(),
        TextInput::make('km_end')->tel(),

        TextInput::make('fixed_rate')->tel(),
        TextInput::make('extra_km_rate')->required(),

        TextInput::make('approved_hours')->tel(),
        TextInput::make('extra_hours')->required(),

        Select::make('status')
            ->options([
                'active' => 'Active',
                'inactive' => 'Inactive',
            ])
            ->default('active'),    ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([


                TextColumn::make('tripVehicle.vehicle_name')
                    ->label('Vehicle Name'),

                // TextColumn::make('km_start'),
                TextColumn::make('km_end')->label('Km'),
                TextColumn::make('fixed_rate')->badge(),
                TextColumn::make('extra_km_rate'),
                TextColumn::make('approved_hours'),
                TextColumn::make('extra_hours'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListOutsideHires::route('/'),
            'create' => Pages\CreateOutsideHire::route('/create'),
            'edit' => Pages\EditOutsideHire::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
{
    return 'Hire Management';
}
}
