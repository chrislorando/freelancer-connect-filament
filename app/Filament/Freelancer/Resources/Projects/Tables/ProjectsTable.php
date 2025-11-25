<?php

namespace App\Filament\Freelancer\Resources\Projects\Tables;

use App\Filament\Freelancer\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\PaginationMode;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\HtmlString;
use Str;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // ImageColumn::make('thumbnail')
                // ->height(256)
                // ->alignCenter()
                // ->columnSpanFull()
                // ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->title) . '&color=7F9CF5&background=333333&size=300'),
                // ->extraImgAttributes([
                //     'class' => 'rounded-lg',
                //     'style' => 'width: 100%; max-height: 256px; object-fit: contain; background-color: #333333;',
                // ]),

                Stack::make([
                    Split::make([

                        TextColumn::make('title')
                            ->sortable(),
                        TextColumn::make('budget')
                            ->money('USD')
                            ->color('success')
                            ->sortable()
                            ->alignEnd(),
                    ]),

                    Split::make([
                        TextColumn::make('applied.status')
                            ->badge()
                            ->grow(false)
                            ->visible(fn($record) => $record?->applied),
                        TextColumn::make('type.name')
                            ->label('Project Type')
                            ->badge()
                            ->color(fn($record) => $record->type?->color)
                            ->extraAttributes(function ($record) {
                                return [
                                    'style' => "color: {$record->type?->color}; !important",
                                ];
                            })
                            ->sortable()
                            ->alignStart(),


                        TextColumn::make('deadline')
                            ->icon('heroicon-o-calendar')
                            ->iconColor(fn($record) => $record->deadline < now() ? 'danger' : 'warning')
                            ->date('M d, Y')
                            ->color(fn($record) => $record->deadline < now() ? 'danger' : 'warning')
                            ->sortable()
                            ->alignEnd(),
                    ]),

                    TextColumn::make('description')
                        ->formatStateUsing(function ($state) {
                            $truncatedValue = Str::limit($state, 250);
                            return new HtmlString("<span>{$truncatedValue}</span>");
                        })


                ])
                // ->extraAttributes([
                //     'class' => 'mt-4 pb-4',
                // ])
            ])
            ->contentGrid([
                'md' => 3,
                'xl' => 2,
            ])
            ->filters([
            ])
            ->recordActions([
                ViewAction::make()->button()->label('More')->url(fn(Project $record): string => ProjectResource::getUrl('view', ['record' => $record->slug])),
            ])
            ->recordActionsAlignment('end')

            ->toolbarActions([

            ])
            ->paginationMode(PaginationMode::Simple)
            ->paginated(15)
            ->paginationPageOptions(null)
            ->defaultSort('updated_at', 'desc');
    }
}
