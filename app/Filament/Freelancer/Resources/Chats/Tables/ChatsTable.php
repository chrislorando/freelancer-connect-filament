<?php

namespace App\Filament\Freelancer\Resources\Chats\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ChatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.title')
                    ->label('Project')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project.postedBy.name')
                    ->label('Posted By')
                    ->searchable(),
                TextColumn::make('project.assignedTo.name')
                    ->label('Assigned To')
                    ->searchable(),
                TextColumn::make('latestMessage.message')
                    ->label('Latest Message')
                    ->limit(50)
                    ->placeholder('No messages yet'),
                TextColumn::make('latestMessage.created_at')
                    ->label('Last Activity')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('latestMessage.created_at', 'desc');
    }
}
