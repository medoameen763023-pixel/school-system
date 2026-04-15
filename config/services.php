<?php

return [

    /*
    |--------------------------------------------------------------------------
    | خدمات الطرف الثالث (Third Party Services)
    |--------------------------------------------------------------------------
    |
    | هذا الملف مخصص لتخزين بيانات الاعتماد لخدمات الطرف الثالث مثل
    | Mailgun و Postmark و AWS وغيرها. يوفر هذا الملف الموقع
    | الفعلي لهذا النوع من المعلومات، مما يسمح للحزم بالحصول على
    | ملف تقليدي لتحديد بيانات اعتماد الخدمات المختلفة.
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

];
