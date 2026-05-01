<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Console;

use Illuminate\Console\Command;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoManager;

class ShowQuickDemoCommand extends Command
{
    protected $signature = 'quick-demo:show {demo : Registered quick demo key}';

    protected $description = 'Show details for a registered quick demo.';

    public function handle(QuickDemoManager $manager): int
    {
        $key = (string) $this->argument('demo');
        $definition = $manager->find($key);

        if (! $definition) {
            $this->error("Quick demo [{$key}] is not registered.");

            return self::FAILURE;
        }

        $this->table(['Field', 'Value'], [
            ['Key', $definition->key],
            ['Name', $definition->name],
            ['Connection', $definition->connectionName()],
            ['Database', $manager->databasePathFor($definition)],
            ['Migrations', $definition->migrationsPath ?: '-'],
            ['Seeders', $definition->seeders === [] ? '-' : implode(PHP_EOL, $definition->seeders)],
            ['Routes', $definition->routesPath ?: '-'],
            ['Route URL Prefix', $definition->routesPath ? '/' . $definition->resolvedRoutePrefix() : '-'],
            ['Route Name Prefix', $definition->routesPath ? $definition->resolvedRouteNamePrefix() : '-'],
            ['Views', $definition->viewsPath ?: '-'],
            ['View Namespace', $definition->viewsPath ? $definition->resolvedViewNamespace() : '-'],
            ['Assets Source', $definition->assetsPath ?: '-'],
            ['Assets Destination', $definition->assetsPath ? $manager->assetsDestinationFor($definition) : '-'],
            ['Storage Source', $definition->storagePath ?: '-'],
            ['Storage Destination', $definition->storagePath ? $manager->storageDestinationFor($definition) : '-'],
            ['Config Source', $definition->configPath ?: '-'],
            ['Config Destination', $definition->configPath ? $manager->configDestinationFor($definition) : '-'],
        ]);

        return self::SUCCESS;
    }
}