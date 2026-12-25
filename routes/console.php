<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('zeus:reset')
    ->daily()
    ->at('4:00');

Schedule::command('zeus-job-progress:fail-stalled')
    ->hourly();

/*Schedule::command('php artisan seo:scan --quiet')
    ->weekly()
    ->at('5:00');*/
