<?php

/*
    --------------------------------
    Application configuration
    See: https://glowie.gabrielsilva.dev.br/docs/latest/getting-started/app-configuration
    --------------------------------
    In this file you can define your global application configuration.
    Some settings are retrieved from the environment config file. Be sure to rename ".env.example" to ".env" first.

    -----------------------------------------------------------------------------------------
    WARNING: Sensitive data should never be stored here! Use the environment config instead.
    -----------------------------------------------------------------------------------------
*/

return [

    // Application name
    'app_name' => 'Glowie',

    // Current environment name
    'env' => env('APP_ENV', 'development'),

    // Maintenance mode settings
    'maintenance' => [

        // Enable maintenance mode
        'enabled' => env('APP_MAINTENANCE', false),

        // Maintenance mode bypass key
        'bypass_key' => env('MAINTENANCE_KEY')

    ],

    // Skeltch templating engine settings
    'skeltch' => [

        // Enable Skeltch compiler
        'enabled' => true,

        // Enable views caching
        'cache' => true,

        // View cache files location
        'path' => storage_path('cache')

    ],

    // Error reporting settings
    'error_reporting' => [

        // Error reporting level
        'level' => env('APP_DEBUG', true) ? E_ALL : 0,

        // Enable error logging
        'logging' => true,

        // Error log files location
        'path' => storage_path('logs'),

        // Ignore deprecated warnings
        'ignore_deprecations' => true

    ],

    // Session settings
    'session' => [

        // Session cookie name
        'name' => 'app_session',

        // Unused session lifetime (in seconds)
        'lifetime' => 120,

        // Number of requests when to run the garbage collector
        'gc_cleaning' => 50,

        // Session files location
        'path' => storage_path('session'),

        // Allow session usage only in secure connections (https)
        'secure' => false,

        // Restrict session access to the HTTP protocol only
        'restrict' => true,

        // Restrict session cookies to the same site
        'same_site' => true

    ],

    // Cookies settings
    'cookies' => [

        // Allow cookies usage only through secure connections (https)
        'secure' => false,

        // Restrict cookies access to the HTTP protocol only
        'restrict' => true

    ],

    // Application secret keys
    'secret' => [

        // Key used in encrypting functions
        'app_key' => env('APP_KEY'),

        // Token used in encrypting functions
        'app_token' => env('APP_TOKEN')

    ],

    // Database connection settings
    'database' => [

        // Default connection
        'default' => [
            'driver' => env('DB_DRIVER', 'mysql'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'db' => env('DB_DATABASE', 'glowie'),
            'port' => (int) env('DB_PORT', 3306),
            'charset' => 'utf8mb4',
            'strict' => false,
            'options' => []
        ],

        // SQLite connection (optional)
        'sqlite' => [
            'driver' => 'sqlite',
            'path' => storage_path('database.sqlite'),
            'options' => []
        ],

    ],

    // Authentication settings
    'auth' => [

        // Default auth guard
        'default' => [

            // Users model
            'model' => \Glowie\Models\Users::class,

            // User field name
            'user_field' => 'email',

            // Password field name
            'password_field' => 'password'
        ],

    ],

    // Migrations settings
    'migrations' => [

        // Migrations history table name
        'table' => 'migrations'

    ],

    // Queue settings
    'queue' => [

        // Queue database connection name
        'connection' => 'default',

        // Queue jobs table name
        'table' => 'queue',

        // Max attempts to retry failed jobs
        'max_attempts' => 3,

        // Delay time to keep successful jobs in the queue table (in seconds)
        'keep_log' => \Glowie\Core\Queue\Queue::DELAY_DAY

    ],

    // Cache settings
    'cache' => [

        // Cache driver ("file" or "database")
        'driver' => 'file',

        // Cache table name
        'table' => 'cache',

        // Cache file path (for "file" driver only)
        'path' => storage_path('cache/cache.db'),

        // Cache database connection (for "database" driver only)
        'connection' => 'default'

    ],

    // Cross-Origin Resource Sharing (CORS) settings
    'cors' => [

        // Enable CORS headers
        'enabled' => true,

        // List of allowed methods (use * for all)
        'allowed_methods' => ['*'],

        // List of allowed origins (use * for all)
        'allowed_origins' => ['*'],

        // List of allowed headers (use * for all)
        'allowed_headers' => ['*'],

        // List of exposed headers
        'exposed_headers' => [],

        // Preflight request cache time
        'max_age' => 0,

        // Allow credentials to be exposed
        'allow_credentials' => true

    ],

    // Application plugins
    'plugins' => [],

    // Development plugins
    'dev_plugins' => [],

    // Firefly Sandbox settings
    'sandbox' => [

        // Sandbox class alias list
        'alias' => [
            'Application' => \Glowie\Core\Application::class,
            'Factory' => \Glowie\Core\Database\Factory::class,
            'Kraken' => \Glowie\Core\Database\Kraken::class,
            'Model' => \Glowie\Core\Database\Model::class,
            'Skeleton' => \Glowie\Core\Database\Skeleton::class,
            'Rails' => \Glowie\Core\Http\Rails::class,
            'Queue' => \Glowie\Core\Queue\Queue::class,
            'Cache' => \Glowie\Core\Tools\Cache::class,
            'Crawler' => \Glowie\Core\Tools\Crawler::class,
            'Mailer' => \Glowie\Core\Tools\Mailer::class,
            'Validator' => \Glowie\Core\Tools\Validator::class,
            'Collection' => \Glowie\Core\Collection::class,
            'Element' => \Glowie\Core\Element::class
        ]

    ],

    // Application miscellaneous settings
    'other' => [

        // Application URL (for CLI route generation)
        'url' => env('APP_URL', 'http://127.0.0.1'),

        // Default app language
        'language' => 'en',

        // Default timezone
        'timezone' => 'America/Sao_Paulo',

        // Default HTTP redirect code
        'default_redirect_code' => \Glowie\Core\Http\Response::HTTP_FOUND

    ]

];
