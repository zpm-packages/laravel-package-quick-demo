<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Console;

use Illuminate\Console\Command;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoManager;

class ListQuickDemosCommand extends Command
{
    protected $signature = 'quick-demo:list';

    protected $description = 'List registered Laravel package quick demos.';

    public function handle(QuickDemoManager $manager): int
    {
        $demos = $manager->all();

        if ($demos === []) {
            $this->warn('No quick demos are registered.');

            return self::SUCCESS;
        }

        $this->table(
            ['Key', 'Name', 'Connection', 'Database', 'Route Prefix', 'View Namespace'],
            collect($demos)->map(fn ($definition) => [
                $definition->key,
                $definition->name,
                $definition->connectionName(),
                $manager->databasePathFor($definition),
                $definition->routesPath ? '/' . $definition->resolvedRoutePrefix() : '-',
                $definition->viewsPath ? $definition->resolvedViewNamespace() : '-',
            ])->values()->all()
        );

        return self::SUCCESS;
    }
}