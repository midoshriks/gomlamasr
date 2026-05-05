<?php
//  @20250421 
return [
    'secret' => env('GOGGLE_RECAPTCHA_KEY_SECRET'),
    'sitekey' => env('GOGGLE_RECAPTCHA_KEY'),
    'options' => [
        'timeout' => 30,
    ],
];
