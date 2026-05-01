<?php

return [
    'database_directory' => database_path('quick-demos'),

    'default_database_stub' => null,

    'connection_prefix' => 'quick_demo_',

    'route_prefix' => 'quick-demo',

    'route_name_prefix' => 'quick-demo.',

    'route_middleware' => ['web'],

    'views_directory' => resource_path('views/vendor/quick-demos'),

    'assets_directory' => public_path('vendor/quick-demos'),

    'storage_directory' => storage_path('app/quick-demos'),

    'config_directory' => config_path('quick-demos'),

    'demos' => [
        // 'blog-demo' => [
        //     'name' => 'Blog Demo',
        //     'database_name' => 'blog_demo',
        //     'database_stub_path' => base_path('vendor/vendor/blog-package/examples/database/demo.sqlite.stub'),
        //     'migrations_path' => base_path('vendor/vendor/blog-package/examples/migrations'),
        //     'seeders' => [Vendor\BlogPackage\Database\Seeders\BlogDemoSeeder::class],
        //     'routes_path' => base_path('vendor/vendor/blog-package/examples/routes/demo.php'),
        //     'views_path' => base_path('vendor/vendor/blog-package/examples/views'),
        //     'assets_path' => base_path('vendor/vendor/blog-package/examples/assets'),
        //     'storage_path' => base_path('vendor/vendor/blog-package/examples/storage'),
        //     'config_path' => base_path('vendor/vendor/blog-package/examples/config/demo.php'),
        // ],
    ],
];