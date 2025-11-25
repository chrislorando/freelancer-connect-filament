<?php

namespace App\Providers;

use App\Gemini;
use Illuminate\Support\ServiceProvider;
use Laravel\Boost\Boost;
use App\Antigravity;
use Filament\Forms\Components\FileUpload;
use Filament\Infolists\Components\ImageEntry;
use Filament\Tables\Columns\ImageColumn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Boost::registerCodeEnvironment('antigravity', Antigravity::class);
        Boost::registerCodeEnvironment('gemini', Gemini::class);

        FileUpload::configureUsing(fn(FileUpload $fileUpload) => $fileUpload
            ->visibility('public'));

        ImageColumn::configureUsing(fn(ImageColumn $imageColumn) => $imageColumn
            ->visibility('public'));

        ImageEntry::configureUsing(fn(ImageEntry $imageEntry) => $imageEntry
            ->visibility('public'));
    }
}
