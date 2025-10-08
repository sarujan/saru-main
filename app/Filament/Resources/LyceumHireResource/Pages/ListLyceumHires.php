<?php

namespace App\Filament\Resources\LyceumHireResource\Pages;

use App\Filament\Resources\LyceumHireResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLyceumHires extends ListRecords
{
    protected static string $resource = LyceumHireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
