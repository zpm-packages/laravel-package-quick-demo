<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoInstaller;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoManager;

class InstallQuickDemoCommand extends Command
{
    protected $signature = 'quick-demo:install
        {demo : Registered quick demo key}
        {--fresh : Delete the existing demo database and recreate it}
        {--no-migrate : Do not run demo migrations}
        {--no-seed : Do not run demo seeders}
        {--no-views : Do not publish demo views}
        {--no-assets : Do not publish demo assets}
        {--no-storage : Do not publish demo storage files}
        {--no-config : Do not publish demo config file}
        {--force : Overwrite generated files and run without confirmation}';

    protected $description = 'Install an isolated demo environment for a Laravel package.';

    public function handle(QuickDemoManager $manager): int
    {
        $key = (string) $this->argument('demo');
        $definition = $manager->find($key);

        if (! $definition) {
            $this->error("Quick demo [{$key}] is not registered.");
            $this->newLine();
            $this->call('quick-demo:list');

            return self::FAILURE;
        }

        $databasePath = $manager->databasePathFor($definition);

        if (File::exists($databasePath) && $this->option('fresh') && ! $this->option('force')) {
            if (! $this->confirm("The existing demo database will be deleted: {$databasePath}. Continue?", false)) {
                $this->warn('Demo installation cancelled.');

                return self::SUCCESS;
            }
        }

        $this->info("Installing quick demo: {$definition->name}");

        $installer = new QuickDemoInstaller($this->laravel, $manager);
        $context = $installer->install($definition, $this, [
            'fresh' => (bool) $this->option('fresh'),
            'force' => (bool) $this->option('force'),
            'no_migrate' => (bool) $this->option('no-migrate'),
            'no_seed' => (bool) $this->option('no-seed'),
            'no_views' => (bool) $this->option('no-views'),
            'no_assets' => (bool) $this->option('no-assets'),
            'no_storage' => (bool) $this->option('no-storage'),
            'no_config' => (bool) $this->option('no-config'),
        ]);

        $this->newLine();
        $this->info('Quick demo installed successfully.');
        $this->line("Connection: {$context->connectionName}");
        $this->line("Database: {$context->databasePath}");

        if ($definition->routesPath) {
            $this->line('Demo URL: /' . $context->routePrefix);
        }

        return self::SUCCESS;
    }
}