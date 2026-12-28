<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function champ(array $source, string $nom): string
{
    $valeur = $source[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function afficher_formulaire(array $saisie = [], array $erreurs = []): void
{
    $vide = ['emprunteur' => '', 'email' => '', 'equipement' => '', 'date_sortie' => '', 'date_retour' => '', 'remarques' => ''];
    $equipements = connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'saisie'      => array_merge($vide, $saisie),
        'erreurs'     => $erreurs,
    ], "Nouveau prêt d'équipement");
}

function valider_pret(PDO $pdo, array $saisie): array
{
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est requis";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Email de l'emprunteur invalide";
    }
    if ($saisie['equipement'] === '') {
        $erreurs[] = 'Veuillez sélectionner un équipement';
    } elseif (!checkEquipementDisponibility($pdo, (int) $saisie['equipement'])) {
        $erreurs[] = "L'équipement n'est pas disponible";
    }
    if ($saisie['date_sortie'] === '' || $saisie['date_retour'] === '') {
        $erreurs[] = 'Les dates de sortie et de retour sont requises';
    } elseif ($saisie['date_sortie'] >= $saisie['date_retour']) {
        $erreurs[] = 'La date de sortie doit être antérieure à la date de retour';
    } elseif (!dateAvalaible($pdo, $saisie['date_sortie'], $saisie['date_retour'])) {
        $erreurs[] = 'Les dates de prêt ne sont pas disponibles';
    }

    return $erreurs;
}

function enregistrer_retour(PDO $pdo, int $pret, int $equipement): bool
{
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :jour WHERE id = :id AND date_retour_effective IS NULL');
        $stmt->execute(['jour' => date('Y-m-d'), 'id' => $pret]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté'");
        $stmt->execute(['id' => $equipement]);

        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function checkEquipementDisponibility(PDO $pdo, int $equipement):bool {
    $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = :equipement');
    $stmt->execute(['equipement' => $equipement]);

    return $stmt->fetchColumn() === 'Disponible';
}

function dateAvalaible(PDO $pdo, string $date_sortie, string $date_retour):bool {
    $stmt = $pdo->prepare('SELECT date_sortie, date_retour_prevue FROM prets');
    $stmt->execute();
    $dates = $stmt->fetchAll();
    foreach($dates as $date) {
        if($date_sortie >= $date['date_sortie'] && $date_sortie <= $date['date_retour_prevue']) {
            return false;
        }
        if($date_retour >= $date['date_sortie'] && $date_retour <= $date['date_retour_prevue']) {
            return false;
        }
    }
    return true;
}

function insertPret(PDO $pdo,
 string $emprunteur, string $email, int $equipement, string $date_sortie, string $date_retour, string $remarques):bool {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES (:emprunteur, :email, :equipement, :date_sortie, :date_retour, NULL, :remarques)');
        $stmt->execute([
            'emprunteur' => $emprunteur,
            'email' => $email,
            'equipement' => $equipement,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques,
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :equipement AND etat = 'Disponible'");
        $stmt->execute(['equipement' => $equipement]);
        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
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
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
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

function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    $confirmation = retirer_message();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin), true, 303);
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}
