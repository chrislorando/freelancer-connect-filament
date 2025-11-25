<?php

namespace App\Filament\Resources\Chats\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ChatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->relationship('project', 'title')
                    ->required(),
            ]);
    }
}
