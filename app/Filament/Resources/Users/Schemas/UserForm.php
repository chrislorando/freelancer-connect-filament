<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Forms\Components\RatingInput;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\ToggleButtons;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Profile Information')
                    ->columns(2)
                    ->schema([
                        \Filament\Forms\Components\FileUpload::make('avatar')
                            ->image()
                            ->avatar()
                            ->directory('users')
                            ->visibility('public')
                            ->moveFiles()
                            ->deletable()
                            ->alignCenter()
                            ->hiddenLabel()
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required(),
                        Select::make('role')
                            ->options(\App\Enums\UserRole::class)
                            ->required()
                            ->default(\App\Enums\UserRole::FREELANCER->value)
                            ->live(),
                        ToggleButtons::make('is_active')
                            ->options([
                                true => 'Active',
                                false => 'Inactive',
                            ])
                            ->default(true)
                            ->inline(),
                        \Filament\Forms\Components\Textarea::make('bio')
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('location'),
                    ]),

                Section::make('Freelancer Details')
                    ->columns(3)
                    ->visible(fn($get) => in_array($get('role'), [\App\Enums\UserRole::FREELANCER, \App\Enums\UserRole::FREELANCER->value]))
                    ->schema([
                        TextInput::make('hourly_rate')
                            ->numeric()
                            ->prefix('$'),
                        TextInput::make('day_rate')
                            ->numeric()
                            ->prefix('$'),
                        RatingInput::make('rating')
                            ->label('Rating'),
                        TagsInput::make('skills')
                            ->columnSpanFull(),

                        Select::make('capabilities')
                            ->label('Capabilities')
                            ->multiple()
                            ->options(fn() => \App\Models\ProjectType::where('is_active', true)
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->columnSpanFull()
                    ]),

                Section::make('Links')
                    ->visible(fn($get) => in_array($get('role'), [\App\Enums\UserRole::FREELANCER, \App\Enums\UserRole::FREELANCER->value]))
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('social_links')
                            ->label('Links')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('platform')->required(),
                                TextInput::make('url')->url()->required(),
                            ])
                            ->columns(2),
                        // \Filament\Forms\Components\Repeater::make('portfolio_links')
                        //     ->schema([
                        //         TextInput::make('title')->required(),
                        //         TextInput::make('url')->url()->required(),
                        //     ])
                        //     ->columns(2),
                    ]),

                Section::make('Security')
                    ->columns(2)
                    ->schema([
                        Checkbox::make('change_password')
                            ->label('Change Password')
                            ->dehydrated(false)
                            ->live()
                            ->default(fn(string $operation) => $operation === 'create')
                            ->hidden(fn(string $operation) => $operation === 'create')
                            ->columnSpanFull(),
                        TextInput::make('password')
                            ->password()
                            ->confirmed()
                            ->required(fn(string $operation, $get) => $operation === 'create' || $get('change_password'))
                            ->disabled(fn(string $operation, $get) => $operation === 'edit' && !$get('change_password')),
                        TextInput::make('password_confirmation')
                            ->password()
                            ->required(fn(string $operation, $get) => $operation === 'create' || $get('change_password'))
                            ->disabled(fn(string $operation, $get) => $operation === 'edit' && !$get('change_password'))
                            ->dehydrated(false),
                    ]),
            ]);
    }
}
