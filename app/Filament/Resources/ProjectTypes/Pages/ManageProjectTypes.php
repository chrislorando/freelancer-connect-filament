<?php

namespace App\Filament\Resources\ProjectTypes\Pages;

use App\Filament\Resources\ProjectTypes\ProjectTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageProjectTypes extends ManageRecords
{
    protected static string $resource = ProjectTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
