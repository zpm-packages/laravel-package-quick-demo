<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Support;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use InvalidArgumentException;

class QuickDemoManager
{
    /**
     * @var array<string, DemoDefinition>
     */
    private array $demos = [];

    /**
     * @var array<string, bool>
     */
    private array $registeredRouteKeys = [];

    public function __construct(
        private readonly Application $app,
    ) {}

    public function register(DemoDefinition $definition): void
    {
        $this->demos[$definition->key] = $definition;
        $this->registerDatabaseConnection($definition);
        $this->registerViewNamespace($definition);
        $this->registerRoutesFor($definition);
    }

    public function registerFromArray(string $key, array $definition): void
    {
        $this->register(DemoDefinition::fromArray($key, $definition));
    }

    /**
     * @return array<string, DemoDefinition>
     */
    public function all(): array
    {
        return $this->demos;
    }

    public function find(string $key): ?DemoDefinition
    {
        return $this->demos[$key] ?? null;
    }

    public function get(string $key): DemoDefinition
    {
        $definition = $this->find($key);

        if (! $definition) {
            throw new InvalidArgumentException("Quick demo [{$key}] is not registered.");
        }

        return $definition;
    }

    public function connectionName(string $key): string
    {
        return $this->get($key)->connectionName();
    }

    public function databasePath(string $key): string
    {
        return $this->databasePathFor($this->get($key));
    }

    public function routePrefix(string $key): string
    {
        return $this->get($key)->resolvedRoutePrefix();
    }

    public function routeNamePrefix(string $key): string
    {
        return $this->get($key)->resolvedRouteNamePrefix();
    }

    public function viewNamespace(string $key): string
    {
        return $this->get($key)->resolvedViewNamespace();
    }

    public function databasePathFor(DemoDefinition $definition): string
    {
        return rtrim((string) config('package-quick-demo.database_directory'), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . $definition->databaseFileName();
    }

    public function assetsDestinationFor(DemoDefinition $definition): string
    {
        return $definition->assetsDestination
            ?: rtrim((string) config('package-quick-demo.assets_directory'), DIRECTORY_SEPARATOR)
                . DIRECTORY_SEPARATOR
                . $definition->safeKey();
    }

    public function storageDestinationFor(DemoDefinition $definition): string
    {
        return $definition->storageDestination
            ?: rtrim((string) config('package-quick-demo.storage_directory'), DIRECTORY_SEPARATOR)
                . DIRECTORY_SEPARATOR
                . $definition->safeKey();
    }

    public function viewsDestinationFor(DemoDefinition $definition): string
    {
        return rtrim((string) config('package-quick-demo.views_directory'), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . $definition->safeKey();
    }

    public function configDestinationFor(DemoDefinition $definition): string
    {
        return $definition->configDestination
            ?: rtrim((string) config('package-quick-demo.config_directory'), DIRECTORY_SEPARATOR)
                . DIRECTORY_SEPARATOR
                . $definition->safeKey() . '.php';
    }

    public function contextFor(DemoDefinition $definition, array $options = []): QuickDemoContext
    {
        return new QuickDemoContext(
            definition: $definition,
            databasePath: $this->databasePathFor($definition),
            connectionName: $definition->connectionName(),
            routePrefix: $definition->resolvedRoutePrefix(),
            routeNamePrefix: $definition->resolvedRouteNamePrefix(),
            viewNamespace: $definition->resolvedViewNamespace(),
            assetsDestination: $definition->assetsPath ? $this->assetsDestinationFor($definition) : null,
            storageDestination: $definition->storagePath ? $this->storageDestinationFor($definition) : null,
            configDestination: $definition->configPath ? $this->configDestinationFor($definition) : null,
            options: $options,
        );
    }

    public function registerDatabaseConnections(): void
    {
        foreach ($this->demos as $definition) {
            $this->registerDatabaseConnection($definition);
        }
    }

    public function registerDatabaseConnection(DemoDefinition $definition): void
    {
        Config::set('database.connections.' . $definition->connectionName(), [
            'driver' => 'sqlite',
            'database' => $this->databasePathFor($definition),
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
    }

    public function registerViewNamespaces(): void
    {
        foreach ($this->demos as $definition) {
            $this->registerViewNamespace($definition);
        }
    }

    public function registerViewNamespace(DemoDefinition $definition): void
    {
        if (! $definition->viewsPath) {
            return;
        }

        $paths = [];
        $publishedPath = $this->viewsDestinationFor($definition);

        if (File::isDirectory($publishedPath)) {
            $paths[] = $publishedPath;
        }

        if (File::isDirectory($definition->viewsPath)) {
            $paths[] = $definition->viewsPath;
        }

        if ($paths !== []) {
            View::addNamespace($definition->resolvedViewNamespace(), $paths);
        }
    }

    public function registerRoutes(): void
    {
        foreach ($this->demos as $definition) {
            $this->registerRoutesFor($definition);
        }
    }

    public function registerRoutesFor(DemoDefinition $definition): void
    {
        if (isset($this->registeredRouteKeys[$definition->key])) {
            return;
        }

        if (! $definition->routesPath || ! File::exists($definition->routesPath)) {
            return;
        }

        Route::middleware($definition->resolvedRouteMiddleware())
            ->prefix($definition->resolvedRoutePrefix())
            ->as($definition->resolvedRouteNamePrefix())
            ->group($definition->routesPath);

        $this->registeredRouteKeys[$definition->key] = true;
    }
}
