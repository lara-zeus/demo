<?php

use LaraZeus\Athena\Enums\RequestStatus;
use LaraZeus\Athena\Models\Request;
use LaraZeus\Athena\Models\RequestPeriods;
use LaraZeus\Athena\Models\Service;
use LaraZeus\Athena\Models\TimeLock;
use LaraZeus\Athena\Support\AppointmentNo;

return [
    /**
     * set the default domain.
     */
    'domain' => null,

    /**
     * set the default path for the blog homepage.
     */
    'prefix' => 'athena',

    /*
     * set database table prefix
     */
    'table-prefix' => 'athena_',

    /**
     * the middleware you want to apply on all the blog routes
     * for example if you want to make your blog for users only, add the middleware 'auth'.
     */
    'middleware' => ['web'],

    /**
     * you can overwrite any model and use your own
     * you can also configure the model per panel in your panel provider using:
     * ->skyModels([ ... ])
     */
    'models' => [
        'RequestPeriods' => RequestPeriods::class,
        'Request' => Request::class,
        'Service' => Service::class,
        'TimeLock' => TimeLock::class,
        'User' => config('auth.providers.users.model'),
    ],

    'enums' => [
        'RequestStatus' => RequestStatus::class,
    ],

    /*
     * generate ticket no using:
     * todo
     */
    'appointment-no' => AppointmentNo::class,
];
