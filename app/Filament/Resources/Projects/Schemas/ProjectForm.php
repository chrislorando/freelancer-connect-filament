<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ProjectStatus;
use App\Models\ProjectType;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Project Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->rules(['alpha_dash'])
                            ->unique(),

                        Select::make('project_type_id')
                            ->label('Project Type')
                            ->relationship('type', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required(),
                                TextInput::make('slug')->required(),
                            ]),

                        DatePicker::make('deadline')
                            ->required()
                            ->native(false),



                        TextInput::make('budget')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->columnSpanFull(),

                        ToggleButtons::make('status')
                            ->label('Status')
                            ->options(ProjectStatus::class)
                            ->default(ProjectStatus::OPEN)
                            ->required()
                            ->inline(),

                        ToggleButtons::make('is_public')
                            ->label('Visibility')
                            ->options([
                                true => 'Public',
                                false => 'Private',
                            ])
                            ->default(true)
                            ->inline(),

                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('thumbnail')
                            ->label('Project Thumbnail')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->maxSize(5120) // 5MB
                            ->directory('thumbnails')
                            ->visibility('public')
                            ->imagePreviewHeight('250')
                            ->columnSpanFull()
                            ->helperText('Upload a thumbnail image for this project (max 5MB). Recommended size: 1200x675px'),
                    ]),

                Section::make('Assignment')
                    ->columns(2)
                    ->schema([
                        Select::make('posted_by')
                            ->label('Posted By')
                            ->relationship('postedBy', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->default(fn() => auth()->id()),

                        Select::make('assigned_to')
                            ->label('Assigned To')
                            ->relationship('assignedTo', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Not assigned yet'),

                        DateTimePicker::make('assigned_at')
                            ->label('Assigned At')
                            ->native(false),

                        DateTimePicker::make('completed_at')
                            ->label('Completed At')
                            ->native(false),
                    ]),

                Section::make('Custom Email Message')
                    ->collapsed()
                    ->schema([
                        Textarea::make('custom_email_message')
                            ->rows(3)
                            ->placeholder('Optional custom message for email notifications')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
