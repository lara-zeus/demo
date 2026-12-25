<?php

namespace App\Filament\Pages;

use App\Jobs\Demo\ExportCarsJob;
use App\Jobs\Demo\FailingDemoJob;
use BackedEnum;
use Filament\Pages\Page;
use LaraZeus\JobProgress\Filament\Actions\JobAction;
use UnitEnum;

class JobProgress extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'tabler-progress-check';

    protected static string | UnitEnum | null $navigationGroup = 'Job Progress';

    protected static ?string $navigationLabel = 'Examples';

    protected static ?string $title = 'Job Progress';

    protected string $view = 'filament.pages.job-progress';

    protected function getHeaderActions(): array
    {
        return [
            JobAction::make('exportCars')
                ->label('Export cars')
                ->icon('tabler-file-export')
                ->job(fn (): ExportCarsJob => new ExportCarsJob((int) auth()->id())),
            JobAction::make('failingReport')
                ->label('Run a failing report')
                ->icon('tabler-alert-triangle')
                ->color('gray')
                ->job(FailingDemoJob::class)
                ->allowRetry(),
        ];
    }
}
