<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Freelancer\Resources\ProjectRequests\ProjectRequestResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function afterSave()
    {
        $data = $this->getRecord();
        $recipients = User::where('role', 'freelancer')->get();
        if ($data->status == \App\Enums\ProjectStatus::COMPLETED) {
            Notification::make()
                ->title("Job {$data->title} has been completed")
                ->success()
                ->actions([
                    Action::make('view')
                        ->button()
                        ->url(ProjectRequestResource::getUrl(name: 'view', panel: 'freelancer', parameters: ['record' => $data->accepted->id]))
                        ->markAsRead(),
                ])
                ->sendToDatabase($recipients);
        } else if ($data->status == \App\Enums\ProjectStatus::CANCELLED) {
            Notification::make()
                ->title("Job {$data->title} has been cancelled")
                ->error()
                ->actions([
                    Action::make('view')
                        ->button()
                        ->url(ProjectRequestResource::getUrl(name: 'view', panel: 'freelancer', parameters: ['record' => $data->accepted->id]))
                        ->markAsRead(),
                ])
                ->sendToDatabase($recipients);
        } else {
            Notification::make()
                ->title("Job updated :{$data->title}")
                ->success()
                ->actions([
                    Action::make('view')
                        ->button()
                        ->url(ProjectRequestResource::getUrl(name: 'view', panel: 'freelancer', parameters: ['record' => $data->accepted->id]))
                        ->markAsRead(),
                ])
                ->sendToDatabase($recipients);
        }
    }
}
