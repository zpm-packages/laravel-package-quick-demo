<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Support;

class QuickDemoContext
{
    public function __construct(
        public readonly DemoDefinition $definition,
        public readonly string $databasePath,
        public readonly string $connectionName,
        public readonly string $routePrefix,
        public readonly string $routeNamePrefix,
        public readonly string $viewNamespace,
        public readonly ?string $assetsDestination,
        public readonly ?string $storageDestination,
        public readonly ?string $configDestination,
        public readonly array $options = [],
    ) {}
}