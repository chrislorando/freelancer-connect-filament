<?php

namespace App\Filament\Freelancer\Resources\ProjectRequests;

use App\Filament\Freelancer\Resources\ProjectRequests\Pages\CreateProjectRequest;
use App\Filament\Freelancer\Resources\ProjectRequests\Pages\EditProjectRequest;
use App\Filament\Freelancer\Resources\ProjectRequests\Pages\ListProjectRequests;
use App\Filament\Freelancer\Resources\ProjectRequests\Pages\ViewProjectRequest;
use App\Filament\Freelancer\Resources\ProjectRequests\Schemas\ProjectRequestForm;
use App\Filament\Freelancer\Resources\ProjectRequests\Schemas\ProjectRequestInfolist;
use App\Filament\Freelancer\Resources\ProjectRequests\Tables\ProjectRequestsTable;
use App\Models\ProjectRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjectRequestResource extends Resource
{
    protected static ?string $model = ProjectRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Bookmark;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ProjectRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProjectRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectRequestsTable::configure($table);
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
            'index' => ListProjectRequests::route('/'),
            // 'create' => CreateProjectRequest::route('/create'),
            'view' => ViewProjectRequest::route('/{record}'),
            // 'edit' => EditProjectRequest::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}
