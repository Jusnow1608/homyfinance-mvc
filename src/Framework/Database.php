<?php

declare(strict_types=1);

namespace Framework;

use PDO;

final class Database
{
    public function __construct(private PDO $connection) {}

    public function connection(): PDO
    {
        return $this->connection;
    }
}
