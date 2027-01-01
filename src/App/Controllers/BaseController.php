<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;

abstract class BaseController
{
    public function __construct(protected TemplateEngine $view) {}

    protected function render(string $template, array $data = []): void
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        echo $this->view->render($template, $data + [
            'flash' => $flash,
            'old' => $flash['old'] ?? [],
            'csrf' => csrfToken(),
            'userName' => $_SESSION['username'] ?? ''
        ]);
    }

    protected function flash(string $key, mixed $value): void
    {
        $_SESSION['flash'][$key] = $value;
    }

    protected function forgetOldInput(): void
    {
        unset($_SESSION['flash']['old']);
    }

    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
    }
}
