<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-5.4-mini'),
        // max_completion_tokens: reasoning + answer. 16000 also fits gpt-4o-mini's 16,384 output limit.
        'max_tokens' => (int) env('OPENAI_MAX_TOKENS', 16000),
        // Sent to reasoning models only (none, low, medium, high, ... depending on the model). Empty = model default.
        'reasoning_effort' => env('OPENAI_REASONING_EFFORT', 'low'),
        // Max OpenAI calls per day across all users. Every attempt counts, failed ones included.
        'daily_limit' => (int) env('OPENAI_DAILY_LIMIT', 50),
    ],

];
