<?php

return [
    'name' => 'Integrations',

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'google' => [
        // Our Google API credentials.
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        
        // The URL to redirect to after the OAuth process.
        // 'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
        'redirect_uri' => 'https://'.request()->getHttpHost()."/integrations/google/oauth",
        
        // The URL that listens to Google webhook notifications.
        // 'webhook_uri' => env('GOOGLE_WEBHOOK_URI'),
        'webhook_uri' => 'https://'.request()->getHttpHost()."/integrations/google/webhook",
        
        // Let the user know what we will be using from his Google account.
        'scopes' => [
            // Getting access to the user's email.
            \Google_Service_Oauth2::USERINFO_EMAIL,
            
            // Managing the user's calendars and events.
            \Google_Service_Calendar::CALENDAR,
        ],
        
        // Enables automatic token refresh.
        // Set this to force to consent form to display.
        'approval_prompt' => 'force',
        // Setting offline here means we can pull data from the calendar when the users are not actively using the site.
        'access_type' => 'offline',
        
        // Enables incremental scopes (useful if in the future we need access to another type of data).
        'include_granted_scopes' => true,
        // Other config
        'timezone' => 'UTC',
        'calendar_summary' => '8XCRM',
    ],
];
