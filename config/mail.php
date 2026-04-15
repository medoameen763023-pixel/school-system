<?php

return [

    /*
    |--------------------------------------------------------------------------
    | مرسل البريد الافتراضي (Default Mailer)
    |--------------------------------------------------------------------------
    |
    | يتحكم هذا الخيار في مرسل البريد الافتراضي الذي يتم استخدامه لإرسال جميع رسائل البريد الإلكتروني
    | ما لم يتم تحديد مرسل بريد آخر صراحةً عند إرسال الرسالة.
    | يمكن تكوين جميع مرسلي البريد الإضافيين داخل مصفوفة "mailers".
    | يتم توفير أمثلة لكل نوع من مرسلي البريد.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | إعدادات مرسل البريد (Mailer Configurations)
    |--------------------------------------------------------------------------
    |
    | هنا يمكنك تكوين جميع مرسلي البريد المستخدمة بواسطة تطبيقك بالإضافة إلى
    | إعداداتهم الخاصة. تم تكوين عدة أمثلة لك ولك مطلق الحرية
    | في إضافة أمثلة خاصة بك حسب متطلبات تطبيقك.
    |
    | يدعم Laravel مجموعة متنوعة من مشغلات "نقل" (transport) البريد التي يمكن استخدامها
    | عند تسليم بريد إلكتروني. يمكنك تحديد أيهما تستخدم لمرسلي البريد أدناه.
    | يمكنك أيضاً إضافة مرسلي بريد إضافيين إذا لزم الأمر.
    |
    | المدعوم: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | عنوان "من" العام (Global "From" Address)
    |--------------------------------------------------------------------------
    |
    | قد ترغب في إرسال جميع رسائل البريد الإلكتروني المرسلة بواسطة تطبيقك من 
    | نفس العنوان. هنا يمكنك تحديد اسم وعنوان يتم استخدامه
    | بشكل عام لجميع رسائل البريد الإلكتروني التي يتم إرسالها بواسطة تطبيقك.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
