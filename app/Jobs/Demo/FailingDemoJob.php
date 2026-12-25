<?php

namespace App\Jobs\Demo;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use LaraZeus\JobProgress\Concerns\ReportsProgress;
use LaraZeus\JobProgress\Exceptions\TaskFailure;

/**
 * Fails on the first run, to show the message that a user can read. A retry passes.
 */
class FailingDemoJob implements ShouldQueue
{
    use Queueable;
    use ReportsProgress;

    public int $tries = 1;

    public function handle(): void
    {
        $this->progress(30, 'Reading the report');

        if ($this->taskAttempt === 1) {
            throw TaskFailure::withUserMessage('The report has no data for this month. You can retry.');
        }

        $this->resultMessage('The report is ready.');
    }
}
