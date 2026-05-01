<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void register(\ZPMLabs\LaravelPackageQuickDemo\Support\DemoDefinition $definition)
 * @method static void registerFromArray(string $key, array $definition)
 * @method static array all()
 * @method static \ZPMLabs\LaravelPackageQuickDemo\Support\DemoDefinition|null find(string $key)
 * @method static \ZPMLabs\LaravelPackageQuickDemo\Support\DemoDefinition get(string $key)
 * @method static string connectionName(string $key)
 * @method static string databasePath(string $key)
 * @method static string routePrefix(string $key)
 * @method static string routeNamePrefix(string $key)
 * @method static string viewNamespace(string $key)
 *
 * @see \ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoManager
 */
class QuickDemo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'package-quick-demo';
    }
}