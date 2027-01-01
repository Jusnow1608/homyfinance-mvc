# HomyFinance MVC

HomyFinance tracks household income and expenses using a custom PHP MVC application.

## Setup

1. Configure Apache's document root to the repository's `public` directory and enable `mod_rewrite` and `.htaccess`.
2. Create the database and import [`database/projekt_bazy_danych.sql`](database/projekt_bazy_danych.sql).
3. Copy `.env.example` to `.env` and set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
4. Run `composer install` from the repository root.

The application targets PHP 8.1 or later and MySQL/MariaDB with PDO enabled.
