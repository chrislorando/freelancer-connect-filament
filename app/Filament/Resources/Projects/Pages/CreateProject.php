<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateProject extends CreateRecord
{
    protected static string $resource = ProjectResource::class;

    protected function afterCreate()
    {
        // $data = $this->getRecord();
        // $recipients = User::where('role', 'freelancer')->get();
        // Notification::make()
        //     ->title("New job:{$data->title}")
        //     ->success()
        //     ->actions([
        //         Action::make('view')
        //             ->button()
        //             ->url(ProjectResource::getUrl(name: 'view', panel: 'freelancer', parameters: ['record' => $data->slug]))
        //             ->markAsRead(),
        //     ])
        //     ->sendToDatabase($recipients);
    }
}
