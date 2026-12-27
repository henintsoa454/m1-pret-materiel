<?php

include __DIR__ . '/../src/actions.php';
include __DIR__ . '/../src/config.php';
include __DIR__ . '/../src/db.php';
include __DIR__ . '/../src/helpers.php';
include __DIR__ . '/../src/router.php';

$routes = include __DIR__ . '/../src/routes.php';

$methode = $_SERVER['REQUEST_METHOD'];
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

repartir($methode, $chemin, $routes);