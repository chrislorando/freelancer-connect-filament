<?php

namespace App\Filament\Freelancer\Resources\ProjectRequests\Pages;

use App\Filament\Freelancer\Resources\ProjectRequests\ProjectRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProjectRequest extends CreateRecord
{
    protected static string $resource = ProjectRequestResource::class;
}
