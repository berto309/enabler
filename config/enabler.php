<?php

return [
    'activation_hours' => env('ACTIVATION_HOURS', 24),

    'namespaces' => [
        'workspace' => env('WORKSPACE_NAMESPACE', 'workspace'),
        'appspace' => env('APP_NAMESPACE', 'appspace'),
    ],
    'subdomains' => [
        'admin' => env('ADMIN_SUBDOMAIN', 'my'),
        'auth' => env('AUTH_SUBDOMAIN', 'auth'),

    ],
    'views' => [
        'pages' => env('PATH_VIEW_PAGES', '/Pages'),
        'components' => env('PATH_VIEW_COMPONENTS', '/Components'),
        'templates' => env('PATH_VIEW_TEMPLATES', '/Templates'),
    ],
    'db' => [
        'migration_folder' => env('DB_MIGRATION_FOLDER', 'database/migrations'),
        'shared' => [
            'name' => env('DB_DATABASE', 'enabler'),
            'connection' => env('DB_SHARED_CONNECTION_NAME', 'shared'),
            'migration_path' => env('DB_SHARED_MIGRATION_PATH', ''),
        ],
        'workspace' => [
            'name' => '',
            'prefix' => env('DB_WORKSPACE_PREFIX', 'enabler_'),
            'connection' => env('DB_WORKSPACE_CONNECTION_NAME', 'workspace'),
            'migration_path' => env('DB_WORKSPACE_MIGRATIONS', 'workspace'),
            'guard' => env('WORKSPACE_GUARD', 'member'), // guard for workspace to set as default guard on the fly
            'passwords' => env('WORKSPACE_PASSWORDS_TABLE', 'members'), // table to look up for password resets for workspace members
        ],
    ],
    'view' => env('PATH_VIEWS', 'resources/js'),
    'controllers' => env('PATH_CONTROLLERS', 'app/Http/Controllers'),
    'builders' => env('PATH_BUILDERS', 'app/Domain/Builders'),
    'collections' => env('PATH_COLLECTIONS', 'app/Domain/Collections'),
    'factories' => env('PATH_MODEL_FACTORIES', 'app/Domain/Factories'),
    'models' => env('PATH_MODELS', 'app/Domain/Models'),
    'traits' => env('PATH_TRAITS', 'app/Domain/Traits'),
    'nginx' => env('PATH_NGINX', '/etc/nginx'),
];
