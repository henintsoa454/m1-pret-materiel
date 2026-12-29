<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require RACINE . '/app/helpers.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());