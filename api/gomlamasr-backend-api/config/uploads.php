<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Upload URLs
    |--------------------------------------------------------------------------
    |
    | These values are pulled from your .env file and used throughout the app.
    | Do NOT call env() directly in your code — use config('uploads.staging')
    | or config('uploads.production') instead.
    |
    */

    'staging' => env('UPLOAD_URL_STAGING', 'https://staging.gomlamasr.com/uploads'),
    'production' => env('UPLOAD_URL_PRODUCTION', 'https://gomlamasr.com/uploads'),

];
