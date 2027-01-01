<?php

declare(strict_types=1);

namespace App\Middleware;

final class GuestOnlyMiddleware
{
    public function process(callable $next): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirectTo('/');
        }

        $next();
    }
}
