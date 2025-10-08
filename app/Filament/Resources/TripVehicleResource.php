<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TripVehicleResource\Pages;
use App\Filament\Resources\TripVehicleResource\RelationManagers;
use App\Models\TripVehicle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;



class TripVehicleResource extends Resource
{
    protected static ?string $model = TripVehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form->schema([
            Forms\Components\TextInput::make('vehicle_name')
                ->required(),

            Forms\Components\TextInput::make('registration_number')
                ->required(),

            Forms\Components\Select::make('type')
                ->options([
                    'AC' => 'AC',
                    'Non/AC' => 'Non/AC',
                ])
                ->required(),

            Forms\Components\TextInput::make('seating_capacity')
                ->numeric()
                ->required(),
            Select::make('status')
            ->options([
                'active' => 'Active',
                'inactive' => 'Inactive',
                'under_maintenance' => 'Under Maintenance',
            ])
            ->default('active'),
        ]);
}


   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('vehicle_name'),
            Tables\Columns\TextColumn::make('registration_number'),
            Tables\Columns\TextColumn::make('type'),
            Tables\Columns\TextColumn::make('seating_capacity'),
             TextColumn::make('status')->badge(),
            TextColumn::make('created_at')->dateTime(),
        ])
          ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTripVehicles::route('/'),
            'create' => Pages\CreateTripVehicle::route('/create'),
            'edit' => Pages\EditTripVehicle::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
{
    return 'Trip Management';
}

}
