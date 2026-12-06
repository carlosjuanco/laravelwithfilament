<?php

namespace App\Filament\Resources\AcepcioneResource\Pages;

use App\Filament\Resources\AcepcioneResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageAcepciones extends ManageRecords
{
    protected static string $resource = AcepcioneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
