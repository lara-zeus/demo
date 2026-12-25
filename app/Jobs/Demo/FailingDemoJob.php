<?php

namespace App\Jobs\Demo;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use LaraZeus\JobProgress\Concerns\ReportsProgress;
use LaraZeus\JobProgress\Exceptions\TaskFailure;

/**
 * Fails each time, to show the message that a user can read and the retry.
 */
class FailingDemoJob implements ShouldQueue
{
    use Queueable;
    use ReportsProgress;

    public int $tries = 1;

    public function handle(): void
    {
        $this->progress(30, 'Reading the report');

        throw TaskFailure::withUserMessage('The report has no data for this month. You can retry.');
    }
}
