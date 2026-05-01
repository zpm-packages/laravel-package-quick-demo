<?php

namespace ZPMLabs\LaravelPackageQuickDemo\Support;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use InvalidArgumentException;

class HookRunner
{
    public function __construct(
        private readonly Application $app,
    ) {}

    public function run(Closure|array|string|null $hook, QuickDemoContext $context): void
    {
        if ($hook === null) {
            return;
        }

        if ($hook instanceof Closure) {
            $hook($context);

            return;
        }

        if (is_array($hook)) {
            [$class, $method] = $hook;

            $this->app->make($class)->{$method}($context);

            return;
        }

        if (is_string($hook)) {
            $instance = $this->app->make($hook);

            if (! method_exists($instance, 'handle')) {
                throw new InvalidArgumentException("Hook [{$hook}] must have a handle method.");
            }

            $instance->handle($context);
        }
    }
}