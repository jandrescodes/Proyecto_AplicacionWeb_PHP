<?php

declare(strict_types=1);

namespace Core;

use Closure;

final class Router
{
    /** @var array<string, array<string, array{handler: callable|array{0: class-string, 1: string}, guard: RouteGuard}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    private readonly Closure $enforceGuard;

    public function __construct(private readonly Container $container, ?Closure $enforceGuard = null)
    {
        $this->enforceGuard = $enforceGuard ?? static fn (RouteGuard $guard) => $guard->enforce();
    }

    public function get(string $path, callable|array $handler, RouteGuard $guard): void
    {
        $this->add('GET', $path, $handler, $guard);
    }

    public function post(string $path, callable|array $handler, RouteGuard $guard): void
    {
        $this->add('POST', $path, $handler, $guard);
    }

    /** @return array<string, RouteGuard> indexado por "MÉTODO /ruta" */
    public function guards(): array
    {
        $guards = [];
        foreach ($this->routes as $method => $routes) {
            foreach ($routes as $path => $route) {
                $guards["{$method} {$path}"] = $route['guard'];
            }
        }

        return $guards;
    }

    public function dispatch(string $method, string $uri, string $scriptName): void
    {
        $httpMethod = strtoupper($method);
        $path = $this->resolvePath($uri, $scriptName);
        if (!isset($this->routes[$httpMethod])) {
            ErrorHandler::abort(405);
        }

        $route = $this->routes[$httpMethod][$path] ?? null;

        if ($route === null) {
            foreach ($this->routes as $routesByMethod) {
                if (isset($routesByMethod[$path])) {
                    ErrorHandler::abort(405);
                }
            }

            ErrorHandler::abort(404);
        }

        // El guard corre antes de construir el controlador.
        ($this->enforceGuard)($route['guard']);
        $this->invoke($route['handler']);
    }

    private function add(string $method, string $path, callable|array $handler, RouteGuard $guard): void
    {
        $normalizedPath = $this->normalizePath($path);
        $this->routes[$method][$normalizedPath] = ['handler' => $handler, 'guard' => $guard];
    }

    private function resolvePath(string $uri, string $scriptName): string
    {
        if (isset($_GET['route']) && is_string($_GET['route']) && !str_contains($_GET['route'], '..')) {
            return $this->normalizePath($_GET['route']);
        }

        $path = parse_url($uri, PHP_URL_PATH);
        $path = is_string($path) ? $path : '/';

        $scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        $baseDir = preg_replace('#/public$#', '', $scriptDir) ?: $scriptDir;

        if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        } elseif ($baseDir !== '' && $baseDir !== '/' && str_starts_with($path, $baseDir)) {
            $path = substr($path, strlen($baseDir));
        }

        while (str_starts_with($path, '/public/')) {
            $path = substr($path, strlen('/public'));
        }
        if ($path === '/public') {
            $path = '/';
        }

        $path = preg_replace('#/index\.php$#', '', $path) ?? $path;

        return $this->normalizePath($path);
    }

    private function normalizePath(string $path): string
    {
        $normalized = '/' . trim($path, '/');
        return $normalized === '//' ? '/' : $normalized;
    }

    private function invoke(callable|array $handler): void
    {
        if (is_array($handler) && count($handler) === 2 && is_string($handler[0])) {
            $controller = $this->container->make($handler[0]);
            $method = $handler[1];
            $controller->$method();
            return;
        }

        $handler();
    }
}
