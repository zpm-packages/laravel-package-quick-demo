<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Console;

use Illuminate\Console\Command;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoManager;
use ZPMLabs\LaravelPackageQuickDemo\Support\QuickDemoUninstaller;

class UninstallQuickDemoCommand extends Command
{
    protected $signature = 'quick-demo:uninstall
        {demo : Registered quick demo key}
        {--drop-database : Delete the generated SQLite database}
        {--remove-views : Remove published demo views}
        {--remove-assets : Remove published demo assets}
        {--remove-storage : Remove published demo storage files}
        {--remove-config : Remove published demo config file}
        {--all : Remove database, views, assets, storage files, and config}
        {--force : Run without confirmation}';

    protected $description = 'Uninstall generated files for a Laravel package quick demo.';

    public function handle(QuickDemoManager $manager): int
    {
        $key = (string) $this->argument('demo');
        $definition = $manager->find($key);

        if (! $definition) {
            $this->error("Quick demo [{$key}] is not registered.");

            return self::FAILURE;
        }

        $all = (bool) $this->option('all');

        if (! $this->option('force')) {
            if (! $this->confirm("Generated files for [{$definition->name}] may be removed. Continue?", false)) {
                $this->warn('Demo uninstall cancelled.');

                return self::SUCCESS;
            }
        }

        $uninstaller = new QuickDemoUninstaller($this->laravel, $manager);
        $uninstaller->uninstall($definition, $this, [
            'drop_database' => $all || (bool) $this->option('drop-database'),
            'remove_views' => $all || (bool) $this->option('remove-views'),
            'remove_assets' => $all || (bool) $this->option('remove-assets'),
            'remove_storage' => $all || (bool) $this->option('remove-storage'),
            'remove_config' => $all || (bool) $this->option('remove-config'),
        ]);

        $this->newLine();
        $this->info('Quick demo uninstall completed.');

        return self::SUCCESS;
    }
}