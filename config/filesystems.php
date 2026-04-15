<?php

return [

    /*
    |--------------------------------------------------------------------------
    | قرص نظام الملفات الافتراضي (Default Filesystem Disk)
    |--------------------------------------------------------------------------
    |
    | هنا يمكنك تحديد قرص نظام الملفات الافتراضي الذي يجب استخدامه
    | بواسطة إطار العمل. القرص "المحلي" (local)، بالإضافة إلى مجموعة متنوعة من الأقراص
    | المستندة إلى السحابة متاحة لتطبيقك لتخزين الملفات.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | أقراص نظام الملفات (Filesystem Disks)
    |--------------------------------------------------------------------------
    |
    | أدناه يمكنك تكوين عدد أقراص نظام الملفات التي تراها ضرورية، ويمكنك
    | حتى تكوين أقراص متعددة لنفس المشغل (driver). تم تكوين أمثلة لمعظم
    | مشغلات التخزين المدعومة هنا كمرجع.
    |
    | المشغلات المدعومة: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | الروابط الرمزية (Symbolic Links)
    |--------------------------------------------------------------------------
    |
    | هنا يمكنك تكوين الروابط الرمزية التي سيتم إنشاؤها عند تنفيذ
    | أمر Artisan `storage:link`. يجب أن تكون مفاتيح المصفوفة هي
    | مواقع الروابط والقيم يجب أن تكون الأهداف الخاصة بها.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
