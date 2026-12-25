<?php

use LaraZeus\WindPro\Models\Department;
use LaraZeus\WindPro\Models\Letter;
use LaraZeus\WindPro\Models\MailLog;

return [
    /**
     * Set the default domain for frontend contact routes.
     */
    'domain' => null,

    /**
     * Disable all Wind Pro frontend routes.
     */
    'headless' => false,

    /**
     * Set the default path for the contact form homepage.
     */
    'prefix' => 'wind',

    /**
     * The middleware applied to the frontend contact routes.
     */
    'middleware' => ['web'],

    /**
     * Override any package model with your own.
     */
    'models' => [
        'Department' => Department::class,
        'Letter' => Letter::class,
        'MailLog' => MailLog::class,
    ],

    /**
     * Default department ID to receive messages if none is selected.
     */
    'defaultDepartmentId' => 1,

    /**
     * Default status assigned to newly received letters.
     */
    'defaultStatus' => 'NEW',

    /**
     * Default sender identity for outgoing emails.
     */
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
        'reply_to' => null,
    ],

    /**
     * Queue & throttling settings for audience/group mail jobs.
     */
    'queue' => [
        'connection' => null,
        'name' => 'default',
        'chunk_size' => 200,
        'rate_limit' => [
            'enabled' => false,
            'max_attempts' => 50,
            'decay_seconds' => 60,
        ],
    ],

    /**
     * Outgoing mail logging & secret redaction settings.
     */
    'logging' => [
        'enabled' => true,
        'retention_days' => 90,
        'redaction' => [
            'enabled' => true,
            'replacement' => '[REDACTED]',
            'query_parameters' => [
                'token',
                'signature',
                'code',
                'api_key',
                'apikey',
                'secret',
                'password',
                'access_token',
            ],
            'path_prefixes' => [
                '/reset-password/',
                '/email/verify/',
            ],
            'credential_labels' => [
                'Password',
                'Secret',
                'API Key',
                'Token',
            ],
            'patterns' => [],
        ],
    ],
];
