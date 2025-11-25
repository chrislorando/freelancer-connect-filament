<?php

namespace App\Filament\Freelancer\Resources\Projects;

use App\Filament\Freelancer\Resources\Projects\Pages\CreateProject;
use App\Filament\Freelancer\Resources\Projects\Pages\EditProject;
use App\Filament\Freelancer\Resources\Projects\Pages\ListProjects;
use App\Filament\Freelancer\Resources\Projects\Pages\ViewProject;
use App\Filament\Freelancer\Resources\Projects\Schemas\ProjectForm;
use App\Filament\Freelancer\Resources\Projects\Schemas\ProjectInfolist;
use App\Filament\Freelancer\Resources\Projects\Tables\ProjectsTable;
use App\Models\Project;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $recordRouteKeyName = 'slug';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ProjectForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProjectInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'view' => ViewProject::route('/{record}'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->where('status', \App\Enums\ProjectStatus::OPEN);
    }
}
