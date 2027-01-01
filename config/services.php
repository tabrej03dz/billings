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
        'token' => env('POSTMARK_TOKEN'),
    ],


    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'purchase_bill_model' => env(
            'OPENAI_PURCHASE_BILL_MODEL',
            'gpt-5.6-luna'
        ),
    ],

    'razorpay' => [
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatapi' => [
        'webhook_url' => env('WHATAPI_WEBHOOK_URL'),
    ],
    'google' => [
        'drive_sa_json' => env('GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON'),
    ],

    'bill_request_invoice' => [
        'business_id' => (int) env('BILL_REQUEST_INVOICE_BUSINESS_ID', 0),
    ],

    // SMS OTP
    'sms' => [
        'url' => env('KUTILITY_URL', 'https://kutility.org/app/smsapi/index.php'),
        'key' => env('KUTILITY_KEY'),
    ],

    // Play Store / App Store review ke liye demo login. Live par khaali rakhiye.
    'app_review' => [
        'phone' => env('APP_REVIEW_PHONE'),
        'otp' => env('APP_REVIEW_OTP'),
    ],

    // Cron aur doosre software ke link ki chaabi
    'integration' => [
        'token' => env('INTEGRATION_TOKEN'),
    ],

    'plans' => [
        'trial_days' => (int) env('TRIAL_DAYS', 7),
        // App ka naya version jaanchne ke baad true kariye
        'api_require_payment' => (bool) env('API_REQUIRE_PAYMENT', false),
        // true karne par expire hue plan ki permission roz raat ko hatengi
        'enforce_expiry' => (bool) env('PLAN_EXPIRY_ENFORCE', false),
    ],

];
