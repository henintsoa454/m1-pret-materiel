<?php
function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'confirmation' => retirer_message()]);
}

function erreur(int $code, string $message): never
{
    Flight::response()->status($code);
    afficher('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    Flight::stop($code);
    exit;
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        'En panne'   => 'danger',
        default      => 'secondary',
    };
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function deposer_message(string $texte): void
{
    $_SESSION['message'] = $texte;
}

function retirer_message(): ?string
{
    $texte = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $texte;
}
