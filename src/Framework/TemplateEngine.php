<?php

declare(strict_types=1);

namespace Framework;

use RuntimeException;

final class TemplateEngine
{
    public function __construct(private string $basePath) {}

    public function render(string $template, array $data = []): string
    {
        $path = $this->basePath . DIRECTORY_SEPARATOR . $template;
        if (!is_file($path)) {
            throw new RuntimeException("Template not found: {$template}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        try {
            include $path;
            return (string) ob_get_clean();
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
    }
}
