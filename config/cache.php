<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | مخزن الذاكرة المؤقتة الافتراضي (Default Cache Store)
    |--------------------------------------------------------------------------
    |
    | يتحكم هذا الخيار في مخزن الذاكرة المؤقتة الافتراضي الذي سيتم استخدامه بواسطة
    | إطار العمل. يتم استخدام هذا الاتصال إذا لم يتم تحديد اتصال آخر
    | صراحةً عند تشغيل عملية ذاكرة مؤقتة داخل التطبيق.
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | مخازن الذاكرة المؤقتة (Cache Stores)
    |--------------------------------------------------------------------------
    |
    | هنا يمكنك تحديد جميع "مخازن" الذاكرة المؤقتة لتطبيقك بالإضافة إلى
    | المشغلات (drivers) الخاصة بها. يمكنك حتى تحديد مخازن متعددة
    | لنفس مشغل الذاكرة المؤقتة لتجميع أنواع العناصر المخزنة في الذاكرة المؤقتة.
    |
    | المشغلات المدعومة: "array", "database", "file", "memcached",
    |                    "redis", "dynamodb", "octane",
    |                    "failover", "null"
    |
    */

    'stores' => [

        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        'octane' => [
            'driver' => 'octane',
        ],

        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | بادئة مفتاح الذاكرة المؤقتة (Cache Key Prefix)
    |--------------------------------------------------------------------------
    |
    | عند استخدام مخازن الذاكرة المؤقتة APC أو database أو memcached أو Redis أو DynamoDB،
    | قد تكون هناك تطبيقات أخرى تستخدم نفس الذاكرة المؤقتة. لهذا السبب،
    | يمكنك وضع بادئة لكل مفتاح ذاكرة مؤقتة لتجنب التعارض.
    |
    */

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

];
