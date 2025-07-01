<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'sqlsrv'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'prometheus' => [
            'driver' => 'sqlite',
            'database' => database_path('prometheus.sqlite'),
            'prefix' => '',
        ],

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_facturador' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_FACTURADOR', '127.0.0.1'),
            'port' => env('DB_PORT_FACTURADOR', '3306'),
            'database' => env('DB_DATABASE_FACTURADOR', 'forge'),
            'username' => env('DB_USERNAME_FACTURADOR', 'forge'),
            'password' => env('DB_PASSWORD_FACTURADOR', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'schema' => 'public',
            'sslmode' => 'prefer',
        ],
        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],
        'sigh' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH', 'localhost'),
            'port' => env('DB_PORT_SIGH', '1433'),
            'database' => env('DB_DATABASE_SIGH', 'forge'),
            'username' => env('DB_USERNAME_SIGH', 'forge'),
            'password' => env('DB_PASSWORD_SIGH', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'sispro' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SISPRO', 'localhost'),
            'port' => env('DB_PORT_SISPRO', '1433'),
            'database' => env('DB_DATABASE_SISPRO', 'forge'),
            'username' => env('DB_USERNAME_SISPRO', 'forge'),
            'password' => env('DB_PASSWORD_SISPRO', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'sis' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH_SIS', 'localhost'),
            'port' => env('DB_PORT_SIGH_SIS', '1433'),
            'database' => env('DB_DATABASE_SIGH_SIS', 'forge'),
            'username' => env('DB_USERNAME_SIGH_SIS', 'forge'),
            'password' => env('DB_PASSWORD_SIGH_SIS', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'sqlsrv_sigh' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH', 'localhost'),
            'port' => env('DB_PORT_SIGH', '1433'),
            'database' => env('DB_DATABASE_SIGH', 'forge'),
            'username' => env('DB_USERNAME_SIGH', 'forge'),
            'password' => env('DB_PASSWORD_SIGH', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],
        'sqlsrv_sigh_externa' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH_EXTERNA', 'localhost'),
            'port' => env('DB_PORT_SIGH_EXTERNA', '1433'),
            'database' => env('DB_DATABASE_SIGH_EXTERNA', 'forge'),
            'username' => env('DB_USERNAME_SIGH_EXTERNA', 'forge'),
            'password' => env('DB_PASSWORD_SIGH_EXTERNA', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],
        'sqlsrv_sigh_sis' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH_SIS', 'localhost'),
            'port' => env('DB_PORT_SIGH_SIS', '1433'),
            'database' => env('DB_DATABASE_SIGH_SIS', 'forge'),
            'username' => env('DB_USERNAME_SIGH_SIS', 'forge'),
            'password' => env('DB_PASSWORD_SIGH_SIS', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],
        'siga' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGA', 'localhost'),
            'port' => env('DB_PORT_SIGA', '1433'),
            'database' => env('DB_DATABASE_SIGA', 'forge'),
            'username' => env('DB_USERNAME_SIGA', 'forge'),
            'password' => env('DB_PASSWORD_SIGA', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'sigh_ext' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH_EXTERNA', 'localhost'),
            'port' => env('DB_PORT_SIGH_EXTERNA', '1433'),
            'database' => env('DB_DATABASE_SIGH_EXTERNA', 'forge'),
            'username' => env('DB_USERNAME_SIGH_EXTERNA', 'forge'),
            'password' => env('DB_PASSWORD_SIGH_EXTERNA', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'sis_rrhh' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIS_RRHH', 'localhost'),
            'port' => env('DB_PORT_SIS_RRHH', '1433'),
            'database' => env('DB_DATABASE_SIS_RRHH', 'forge'),
            'username' => env('DB_USERNAME_SIS_RRHH', 'forge'),
            'password' => env('DB_PASSWORD_SISR_RHH', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],



        'openclinic' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_OC', '127.0.0.1'),
            'port' => env('DB_PORT_OC', '3306'),
            'database' => env('DB_DATABASE_OC', 'forge'),
            'username' => env('DB_USERNAME_OC', 'forge'),
            'password' => env('DB_PASSWORD_OC', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],


        'doc' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_SIGH_DOC', 'localhost'),
            'port' => env('DB_PORT_SIGH_DOC', '1433'),
            'database' => env('DB_DATABASE_SIGH_DOC', 'forge'),
            'username' => env('DB_USERNAME_SIGH_DOC', 'forge'),
            'password' => env('DB_PASSWORD_SIGH_DOC', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

        'susalud' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'schema' => 'susalud',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
