<?php

namespace App\Filament\Resources\Chats\Pages;

use App\Filament\Resources\Chats\ChatResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewChat extends ViewRecord
{
    protected static string $resource = ChatResource::class;

    // protected string $view = 'filament.resources.chats.pages.view-chat';

    public ?string $messageText = '';

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Eager load messages with user relationship
        $this->record->load(['messages.user', 'project.postedBy', 'project.assignedTo']);

        // Mark all messages as read for current user
        $this->record->markAsRead(auth()->user());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('refresh')
                ->label('Refresh')
                ->icon('heroicon-o-arrow-path')
                ->action(fn() => $this->record->refresh()),
        ];
    }

    public function sendMessage(): void
    {
        if (empty($this->messageText)) {
            Notification::make()
                ->title('Message cannot be empty')
                ->danger()
                ->send();
            return;
        }

        Message::create([
            'chat_id' => $this->record->id,
            'user_id' => auth()->id(),
            'message' => $this->messageText,
        ]);

        $this->messageText = '';

        // Reload messages to update the view
        $this->record->load(['messages.user']);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('send')
                ->label('Send Message')
                ->icon('heroicon-o-paper-airplane')
                ->action('sendMessage'),
        ];
    }
}
