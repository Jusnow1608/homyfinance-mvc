<?php

declare(strict_types=1);

namespace App\Middleware;

final class CsrfGuardMiddleware
{
    public function process(callable $next): void
    {
        if (!validCsrfToken()) {
            http_response_code(419);
            echo 'The form expired. Please go back and try again.';
            return;
        }

        $next();
    }
}
