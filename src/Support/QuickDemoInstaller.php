<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Support;

use Illuminate\Console\Command;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class QuickDemoInstaller
{
    public function __construct(
        private readonly Application $app,
        private readonly QuickDemoManager $manager,
    ) {}

    public function install(DemoDefinition $definition, Command $command, array $options = []): QuickDemoContext
    {
        $context = $this->manager->contextFor($definition, $options);
        $hookRunner = new HookRunner($this->app);

        $hookRunner->run($definition->beforeInstall, $context);

        $this->createDatabase($definition, $command, (bool) ($options['fresh'] ?? false));
        $this->purgeConnection($definition);

        if (! ($options['no_migrate'] ?? false)) {
            $this->runMigrations($definition, $command);
        }

        if (! ($options['no_seed'] ?? false)) {
            $this->runSeeders($definition, $command);
        }

        if (! ($options['no_views'] ?? false)) {
            $this->publishDirectory($definition->viewsPath, $this->manager->viewsDestinationFor($definition), $command, 'views', (bool) ($options['force'] ?? false));
        }

        if (! ($options['no_assets'] ?? false)) {
            $this->publishDirectory($definition->assetsPath, $this->manager->assetsDestinationFor($definition), $command, 'assets', (bool) ($options['force'] ?? false));
        }

        if (! ($options['no_storage'] ?? false)) {
            $this->publishDirectory($definition->storagePath, $this->manager->storageDestinationFor($definition), $command, 'storage files', (bool) ($options['force'] ?? false));
        }

        if (! ($options['no_config'] ?? false)) {
            $this->publishFile($definition->configPath, $this->manager->configDestinationFor($definition), $command, 'config file', (bool) ($options['force'] ?? false));
        }

        $hookRunner->run($definition->afterInstall, $context);

        return $context;
    }

    private function createDatabase(DemoDefinition $definition, Command $command, bool $fresh): void
    {
        $directory = (string) config('package-quick-demo.database_directory');
        $databasePath = $this->manager->databasePathFor($definition);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        if (File::exists($databasePath) && ! $fresh) {
            $command->line("Database already exists: {$databasePath}");

            return;
        }

        if (File::exists($databasePath)) {
            File::delete($databasePath);
        }

        $stubPath = $definition->databaseStubPath ?: config('package-quick-demo.default_database_stub');

        if (is_string($stubPath) && File::exists($stubPath)) {
            File::copy($stubPath, $databasePath);
        } else {
            File::put($databasePath, '');
        }

        $command->line("Database created: {$databasePath}");
    }

    private function runMigrations(DemoDefinition $definition, Command $command): void
    {
        if (! $definition->migrationsPath) {
            $command->line('No demo migrations configured.');

            return;
        }

        if (! File::isDirectory($definition->migrationsPath)) {
            $command->warn("Demo migrations path does not exist: {$definition->migrationsPath}");

            return;
        }

        $command->line('Running demo migrations...');

        Artisan::call('migrate', [
            '--database' => $definition->connectionName(),
            '--path' => $definition->migrationsPath,
            '--realpath' => true,
            '--force' => true,
        ], $command->getOutput());
    }

    private function runSeeders(DemoDefinition $definition, Command $command): void
    {
        if ($definition->seeders === []) {
            $command->line('No demo seeders configured.');

            return;
        }

        foreach ($definition->seeders as $seeder) {
            if (! class_exists($seeder)) {
                $command->warn("Seeder class does not exist: {$seeder}");

                continue;
            }

            $command->line("Running demo seeder: {$seeder}");

            Artisan::call('db:seed', [
                '--class' => $seeder,
                '--database' => $definition->connectionName(),
                '--force' => true,
            ], $command->getOutput());
        }
    }

    private function publishDirectory(?string $source, string $destination, Command $command, string $label, bool $force): void
    {
        if (! $source) {
            return;
        }

        if (! File::isDirectory($source)) {
            $command->warn("Demo {$label} path does not exist: {$source}");

            return;
        }

        if (File::isDirectory($destination)) {
            if (! $force) {
                $command->line("Demo {$label} already published: {$destination}");

                return;
            }

            File::deleteDirectory($destination);
        }

        File::ensureDirectoryExists(dirname($destination));
        File::copyDirectory($source, $destination);

        $command->line("Published demo {$label}: {$destination}");
    }

    private function publishFile(?string $source, string $destination, Command $command, string $label, bool $force): void
    {
        if (! $source) {
            return;
        }

        if (! File::exists($source)) {
            $command->warn("Demo {$label} does not exist: {$source}");

            return;
        }

        if (File::exists($destination) && ! $force) {
            $command->line("Demo {$label} already published: {$destination}");

            return;
        }

        File::ensureDirectoryExists(dirname($destination));
        File::copy($source, $destination);

        $command->line("Published demo {$label}: {$destination}");
    }

    private function purgeConnection(DemoDefinition $definition): void
    {
        DB::purge($definition->connectionName());
        DB::reconnect($definition->connectionName());
    }
}