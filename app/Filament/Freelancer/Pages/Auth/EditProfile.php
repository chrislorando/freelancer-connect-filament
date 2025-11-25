<?php

namespace App\Filament\Freelancer\Pages\Auth;

use App\Filament\Forms\Components\RatingInput;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                //  TextInput::make('username')
                //         ->required()
                //         ->maxLength(255),
                //     $this->getNameFormComponent(),
                //     $this->getEmailFormComponent(),
                //     $this->getPasswordFormComponent(),
                //     $this->getPasswordConfirmationFormComponent(),
                Section::make('Profile Information')
                    ->columns(1)
                    ->schema([
                        FileUpload::make('avatar')
                            ->image()
                            ->avatar()
                            ->directory('users')
                            ->visibility('public')
                            ->moveFiles()
                            ->deletable()
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required(),
                        Textarea::make('bio')
                            ->columnSpanFull()
                            ->rows(4),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('location'),
                    ]),

                Section::make('Freelancer Details')
                    ->columns(1)
                    ->schema([
                        TextInput::make('hourly_rate')
                            ->numeric()
                            ->prefix('$'),
                        TextInput::make('day_rate')
                            ->numeric()
                            ->prefix('$'),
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
                    ->schema([
                        Repeater::make('social_links')
                            ->label('Links')
                            ->hiddenLabel()
                            ->schema([
                                TextInput::make('platform')->required(),
                                TextInput::make('url')->url()->required(),
                            ])
                            ->columns(2),
                    ]),

                Section::make('Security')
                    ->columns(1)
                    ->schema([
                        Checkbox::make('change_password')
                            ->label('Change Password')
                            ->dehydrated(false)
                            ->live()
                            ->default(false)
                            ->columnSpanFull(),
                        TextInput::make('password')
                            ->password()
                            ->confirmed()
                            ->required(fn($get) => $get('change_password'))
                            ->disabled(fn($get) => !$get('change_password')),
                        TextInput::make('password_confirmation')
                            ->password()
                            ->required(fn($get) => $get('change_password'))
                            ->disabled(fn($get) => !$get('change_password'))
                            ->dehydrated(false),
                    ]),
            ]);
    }
}