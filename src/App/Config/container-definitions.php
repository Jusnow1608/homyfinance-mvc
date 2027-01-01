<?php

declare(strict_types=1);

use App\Config\Paths;
use Framework\Database;
use Framework\TemplateEngine;

return [
    PDO::class => static function (): PDO {
        $host = $_ENV['DB_HOST'] ?? '';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $name = $_ENV['DB_NAME'] ?? '';
        $user = $_ENV['DB_USER'] ?? '';
        $password = $_ENV['DB_PASS'] ?? '';

        if ($host === '' || $name === '' || $user === '') {
            throw new RuntimeException('Database configuration is incomplete.');
        }

        return new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    },
    Database::class => static fn($container): Database => new Database($container->get(PDO::class)),
    TemplateEngine::class => static fn(): TemplateEngine => new TemplateEngine(Paths::VIEW)
];
