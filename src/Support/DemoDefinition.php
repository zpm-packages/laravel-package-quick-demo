<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Support;

use Closure;
use InvalidArgumentException;

class DemoDefinition
{
    public function __construct(
        public readonly string $key,
        public readonly string $name,
        public readonly string $databaseName,
        public readonly ?string $databaseStubPath = null,
        public readonly ?string $migrationsPath = null,
        public readonly array $seeders = [],
        public readonly ?string $routesPath = null,
        public readonly ?string $routePrefix = null,
        public readonly ?string $routeNamePrefix = null,
        public readonly array|string|null $routeMiddleware = null,
        public readonly ?string $viewsPath = null,
        public readonly ?string $viewNamespace = null,
        public readonly ?string $assetsPath = null,
        public readonly ?string $assetsDestination = null,
        public readonly ?string $storagePath = null,
        public readonly ?string $storageDestination = null,
        public readonly ?string $configPath = null,
        public readonly ?string $configDestination = null,
        public readonly Closure|array|string|null $beforeInstall = null,
        public readonly Closure|array|string|null $afterInstall = null,
        public readonly Closure|array|string|null $beforeUninstall = null,
        public readonly Closure|array|string|null $afterUninstall = null,
        public readonly array $metadata = [],
    ) {
        $this->validate();
    }

    public static function make(
        string $key,
        ?string $name = null,
        ?string $databaseName = null,
        ?string $databaseStubPath = null,
        ?string $migrationsPath = null,
        array $seeders = [],
        ?string $routesPath = null,
        ?string $routePrefix = null,
        ?string $routeNamePrefix = null,
        array|string|null $routeMiddleware = null,
        ?string $viewsPath = null,
        ?string $viewNamespace = null,
        ?string $assetsPath = null,
        ?string $assetsDestination = null,
        ?string $storagePath = null,
        ?string $storageDestination = null,
        ?string $configPath = null,
        ?string $configDestination = null,
        Closure|array|string|null $beforeInstall = null,
        Closure|array|string|null $afterInstall = null,
        Closure|array|string|null $beforeUninstall = null,
        Closure|array|string|null $afterUninstall = null,
        array $metadata = [],
    ): self {
        return new self(
            key: $key,
            name: $name ?? str($key)->headline()->toString(),
            databaseName: $databaseName ?? str($key)->snake()->append('_demo')->toString(),
            databaseStubPath: $databaseStubPath,
            migrationsPath: $migrationsPath,
            seeders: $seeders,
            routesPath: $routesPath,
            routePrefix: $routePrefix,
            routeNamePrefix: $routeNamePrefix,
            routeMiddleware: $routeMiddleware,
            viewsPath: $viewsPath,
            viewNamespace: $viewNamespace,
            assetsPath: $assetsPath,
            assetsDestination: $assetsDestination,
            storagePath: $storagePath,
            storageDestination: $storageDestination,
            configPath: $configPath,
            configDestination: $configDestination,
            beforeInstall: $beforeInstall,
            afterInstall: $afterInstall,
            beforeUninstall: $beforeUninstall,
            afterUninstall: $afterUninstall,
            metadata: $metadata,
        );
    }

    public static function fromArray(string $key, array $definition): self
    {
        return self::make(
            key: $key,
            name: $definition['name'] ?? null,
            databaseName: $definition['database_name'] ?? null,
            databaseStubPath: $definition['database_stub_path'] ?? null,
            migrationsPath: $definition['migrations_path'] ?? null,
            seeders: $definition['seeders'] ?? [],
            routesPath: $definition['routes_path'] ?? null,
            routePrefix: $definition['route_prefix'] ?? null,
            routeNamePrefix: $definition['route_name_prefix'] ?? null,
            routeMiddleware: $definition['route_middleware'] ?? null,
            viewsPath: $definition['views_path'] ?? null,
            viewNamespace: $definition['view_namespace'] ?? null,
            assetsPath: $definition['assets_path'] ?? null,
            assetsDestination: $definition['assets_destination'] ?? null,
            storagePath: $definition['storage_path'] ?? null,
            storageDestination: $definition['storage_destination'] ?? null,
            configPath: $definition['config_path'] ?? null,
            configDestination: $definition['config_destination'] ?? null,
            beforeInstall: $definition['before_install'] ?? null,
            afterInstall: $definition['after_install'] ?? null,
            beforeUninstall: $definition['before_uninstall'] ?? null,
            afterUninstall: $definition['after_uninstall'] ?? null,
            metadata: $definition['metadata'] ?? [],
        );
    }

    public function safeKey(): string
    {
        return str($this->key)
            ->lower()
            ->replace(['/', '\\', ' ', '.'], '-')
            ->replaceMatches('/[^a-z0-9\-_]/', '-')
            ->replaceMatches('/-+/', '-')
            ->trim('-')
            ->toString();
    }

    public function safeKeySnake(): string
    {
        return str($this->safeKey())->replace('-', '_')->snake()->toString();
    }

    public function connectionName(): string
    {
        return config('package-quick-demo.connection_prefix', 'quick_demo_') . $this->safeKeySnake();
    }

    public function databaseFileName(): string
    {
        return str($this->databaseName)
            ->replace(['/', '\\', ' '], '_')
            ->replaceMatches('/[^A-Za-z0-9\-_\.]/', '_')
            ->finish('.sqlite')
            ->toString();
    }

    public function resolvedRoutePrefix(): string
    {
        $base = trim((string) config('package-quick-demo.route_prefix', 'quick-demo'), '/');

        return trim($this->routePrefix ?: $base . '/' . $this->safeKey(), '/');
    }

    public function resolvedRouteNamePrefix(): string
    {
        $base = (string) config('package-quick-demo.route_name_prefix', 'quick-demo.');
        $base = str($base)->finish('.')->toString();

        return $this->routeNamePrefix ?: $base . $this->safeKeySnake() . '.';
    }

    public function resolvedRouteMiddleware(): array
    {
        $middleware = $this->routeMiddleware ?? config('package-quick-demo.route_middleware', ['web']);

        return is_array($middleware) ? $middleware : [$middleware];
    }

    public function resolvedViewNamespace(): string
    {
        return $this->viewNamespace ?: 'quick-demo-' . $this->safeKey();
    }

    private function validate(): void
    {
        if (trim($this->key) === '') {
            throw new InvalidArgumentException('Demo key cannot be empty.');
        }

        if (trim($this->databaseName) === '') {
            throw new InvalidArgumentException('Demo database name cannot be empty.');
        }

        foreach ($this->seeders as $seeder) {
            if (! is_string($seeder)) {
                throw new InvalidArgumentException('Demo seeders must be class strings.');
            }
        }
    }
}