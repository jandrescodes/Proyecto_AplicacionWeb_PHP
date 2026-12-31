<?php

declare(strict_types=1);

namespace Core;

enum RouteGuard
{
    case Guest;
    case Auth;
    case Admin;

    public function enforce(): void
    {
        match ($this) {
            self::Guest => null,
            self::Auth => \Core\Auth::requireLogin(),
            self::Admin => \Core\Auth::requireAdmin(),
        };
    }
}
