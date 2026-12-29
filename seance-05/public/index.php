<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

Flight::map('methodNotFound', function (): void {
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});

Flight::start();