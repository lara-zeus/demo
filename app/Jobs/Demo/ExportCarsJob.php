<?php

namespace App\Jobs\Demo;

use App\Models\Car;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use LaraZeus\JobProgress\Concerns\ReportsProgress;

/**
 * Writes the cars to one CSV file for each user. A new export replaces the file.
 */
class ExportCarsJob implements ShouldQueue
{
    use Queueable;
    use ReportsProgress;

    private const SECONDS = 15;

    public function __construct(public int $userId) {}

    public function handle(): void
    {
        $total = Car::count();
        $csv = fopen('php://temp', 'w+');
        fputcsv($csv, ['id', 'name', 'created_at'], escape: '');

        foreach (Car::query()->lazyById() as $index => $car) {
            fputcsv($csv, [$car->id, $car->name, $car->created_at], escape: '');

            $this->pause($total);
            $this->progressOf($index + 1, $total, ($index + 1) . ' of ' . $total . ' cars');
        }

        rewind($csv);
        $path = "job-progress/cars-{$this->userId}.csv";
        Storage::disk('local')->put($path, $csv);
        fclose($csv);

        $this->resultFile('local', $path, 'cars.csv');
        $this->resultMessage("The file has {$total} cars.");
    }

    /**
     * Makes the progress visible in the demo. On the `sync` queue the page would wait, so there is no pause.
     */
    private function pause(int $total): void
    {
        if ($this->job?->getConnectionName() !== 'sync') {
            Sleep::for(intdiv(self::SECONDS * 1000, max(1, $total)))->milliseconds();
        }
    }
}
