<?php

use App\Models\FilamentUser;
use App\Models\User;
use LaraZeus\Thunder\Enums\Abilities;
use LaraZeus\Thunder\Enums\TicketsStatus;
use LaraZeus\Thunder\Filament\Resources\OfficeResource\Widgets\OfficeTicketsChart;
use LaraZeus\Thunder\Models\Office;
use LaraZeus\Thunder\Models\Operations;
use LaraZeus\Thunder\Models\Ticket;
use LaraZeus\Thunder\Support\TicketNo;

return [
    /**
     * set the default domain.
     */
    'domain' => null,

    /**
     * set the default path for the blog homepage.
     */
    'prefix' => 'thunder',

    /*
     * set database table prefix
     */
    'table-prefix' => '',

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
        'User' => User::class,
        'Staff' => FilamentUser::class,
        'Office' => Office::class,
        'Operations' => Operations::class,
        'Ticket' => Ticket::class,
    ],

    'enums' => [
        'TicketsStatus' => TicketsStatus::class,
        'Abilities' => Abilities::class,
    ],

    'default-status' => 'OPEN',

    /*
     * generate ticket no using:
     */
    'ticket-no' => TicketNo::class,

    /*
     * the mini chart is to show the numbers of open and closes tickets, you can overwrite the widget with your class
     */
    'office-mini-chart' => OfficeTicketsChart::class,
];
