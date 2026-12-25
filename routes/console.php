<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('zeus:reset')
    ->hourly()
    ->withoutOverlapping();

/*Schedule::command('php artisan seo:scan --quiet')
    ->weekly()
    ->at('5:00');*/
