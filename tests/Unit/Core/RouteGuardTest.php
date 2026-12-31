<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use Core\Container;
use Core\RouteGuard;
use Core\Router;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RouteGuardTest extends TestCase
{
    private const GUEST = ['GET /login', 'POST /login', 'POST /logout'];
    private const AUTH = ['GET /', 'GET /perfil', 'POST /perfil/informacion', 'POST /perfil/clave'];

    #[Test]
    public function everyRouteIsAdminUnlessListedAsGuestOrAuth(): void
    {
        $router = new Router(new Container());
        require __DIR__ . '/../../../routes/web.php';

        $guards = $router->guards();
        $this->assertNotEmpty($guards);
        foreach ($guards as $route => $guard) {
            $expected = match (true) {
                in_array($route, self::GUEST, true) => RouteGuard::Guest,
                in_array($route, self::AUTH, true) => RouteGuard::Auth,
                default => RouteGuard::Admin,
            };
            $this->assertSame($expected, $guard, $route);
        }
    }

    #[Test]
    public function dispatchEnforcesTheGuardBeforeTheHandler(): void
    {
        $calls = [];
        $router = new Router(new Container(), function (RouteGuard $guard) use (&$calls): void {
            $calls[] = $guard->name;
        });
        $router->get('/x', function () use (&$calls): void {
            $calls[] = 'handler';
        }, RouteGuard::Admin);

        $router->dispatch('GET', '/x', '/index.php');

        $this->assertSame(['Admin', 'handler'], $calls);
    }
}
