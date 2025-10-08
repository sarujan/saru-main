<?php

namespace App\Filament\Resources\LyceumHireResource\Pages;

use App\Filament\Resources\LyceumHireResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLyceumHire extends EditRecord
{
    protected static string $resource = LyceumHireResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
