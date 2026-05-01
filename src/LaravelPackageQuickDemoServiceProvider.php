<?php

namespace ZPMLabs\LaravelPackageQuickDemo;

use Illuminate\Support\ServiceProvider;
use ZPMLabs\LaravelPackageQuickDemo\Console\InstallQuickDemoCommand;
use ZPMLabs\LaravelPackageQuickDemo\Console\ListQuickDemosCommand;
use ZPMLabs\LaravelPackageQuickDemo\Console\ShowQuickDemoCommand;
use ZPMLabs\LaravelPackageQuickDemo\Console\UninstallQuickDemoCommand;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoManager;

class LaravelPackageQuickDemoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/package-quick-demo.php',
            'package-quick-demo'
        );

        $this->app->singleton(QuickDemoManager::class, function ($app): QuickDemoManager {
            return new QuickDemoManager($app);
        });

        $this->app->alias(QuickDemoManager::class, 'package-quick-demo');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/package-quick-demo.php' => config_path('package-quick-demo.php'),
        ], 'package-quick-demo-config');

        $this->registerConfiguredDemos();

        $manager = $this->app->make(QuickDemoManager::class);
        $manager->registerDatabaseConnections();
        $manager->registerViewNamespaces();
        $manager->registerRoutes();

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallQuickDemoCommand::class,
                ListQuickDemosCommand::class,
                ShowQuickDemoCommand::class,
                UninstallQuickDemoCommand::class,
            ]);
        }
    }

    private function registerConfiguredDemos(): void
    {
        $manager = $this->app->make(QuickDemoManager::class);

        foreach (config('package-quick-demo.demos', []) as $key => $definition) {
            $manager->registerFromArray((string) $key, $definition);
        }
    }
}