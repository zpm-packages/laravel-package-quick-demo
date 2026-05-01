<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Support;

use Illuminate\Console\Command;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class QuickDemoUninstaller
{
    public function __construct(
        private readonly Application $app,
        private readonly QuickDemoManager $manager,
    ) {}

    public function uninstall(DemoDefinition $definition, Command $command, array $options = []): QuickDemoContext
    {
        $context = $this->manager->contextFor($definition, $options);
        $hookRunner = new HookRunner($this->app);

        $hookRunner->run($definition->beforeUninstall, $context);

        if ($options['remove_views'] ?? false) {
            $this->deleteDirectory($this->manager->viewsDestinationFor($definition), $command, 'views');
        }

        if ($options['remove_assets'] ?? false) {
            $this->deleteDirectory($this->manager->assetsDestinationFor($definition), $command, 'assets');
        }

        if ($options['remove_storage'] ?? false) {
            $this->deleteDirectory($this->manager->storageDestinationFor($definition), $command, 'storage files');
        }

        if ($options['remove_config'] ?? false) {
            $this->deleteFile($this->manager->configDestinationFor($definition), $command, 'config file');
        }

        if ($options['drop_database'] ?? false) {
            DB::purge($definition->connectionName());
            $this->deleteFile($this->manager->databasePathFor($definition), $command, 'database');
        }

        $hookRunner->run($definition->afterUninstall, $context);

        return $context;
    }

    private function deleteDirectory(string $path, Command $command, string $label): void
    {
        if (! File::isDirectory($path)) {
            $command->line("No demo {$label} found: {$path}");

            return;
        }

        File::deleteDirectory($path);
        $command->line("Removed demo {$label}: {$path}");
    }

    private function deleteFile(string $path, Command $command, string $label): void
    {
        if (! File::exists($path)) {
            $command->line("No demo {$label} found: {$path}");

            return;
        }

        File::delete($path);
        $command->line("Removed demo {$label}: {$path}");
    }
}