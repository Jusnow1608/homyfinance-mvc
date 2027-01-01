<?php

declare(strict_types=1);

use App\Config\Paths;
use Dotenv\Dotenv;
use Framework\App;
use Framework\Container;

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once __DIR__ . '/functions.php';

Dotenv::createImmutable(Paths::ROOT)->safeLoad();

$container = new Container();
$container->addDefinitions(require __DIR__ . '/Config/container-definitions.php');
$app = new App($container);
$registerRoutes = require __DIR__ . '/Config/Routes.php';
$registerRoutes($app);

return $app;
