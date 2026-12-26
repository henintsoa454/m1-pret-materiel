<?php
    $equipement = null;
    $prets = [];

    $titrePage = "Détails de l'équipement";
    $pageActive = 'liste';
    $erreur404 = false;

    if (!isset($pdo)) {
        require __DIR__ . '/inc/db.php';
        $pdo = connecter();
    }

    $idEquipement = $_GET['id'] ?? null;
    if (!is_string($idEquipement) || !ctype_digit($idEquipement) || (int) $idEquipement < 1) {
        http_response_code(404);
        $erreur404 = true;
    } else {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :equipement');
        $stmt->execute(['equipement' => (int) $idEquipement]);
        $equipement = $stmt->fetch();

        if ($equipement === false) {
            http_response_code(404);
            $erreur404 = true;
        } else {
            $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :equipement ORDER BY date_sortie DESC');
            $stmt->execute(['equipement' => (int) $idEquipement]);
            $prets = $stmt->fetchAll();
        }
    }

    $couleur = [
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        'En panne'   => 'danger'
    ];

include __DIR__ . '/inc/header.php';
?>
<main>
    <div class="container my-4">
        <?php if ($erreur404): ?>
            <div class="alert alert-danger" role="alert">
                <h1 class="h4">Équipement introuvable</h1>
                <p class="mb-0">L’identifiant fourni est invalide ou ne correspond à aucun équipement.</p>
            </div>
        <?php else: ?>
        <a class="btn btn-outline-primary" href="liste.php">Retour à la liste</a>

        <div class="card my-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h1 class="card-title h4 mb-0"><?= e($equipement['designation']) ?></h1>
                    <span class="badge rounded-pill text-bg-<?= e($couleur[$equipement['etat']] ?? 'secondary') ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <p class="card-text text-body-secondary"><?= e($equipement['reference']) ?></p>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?id=<?= e($equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
                <?php endif; ?>
            </div>
        </div>

        <h2 class="h5">Historique des prêts</h2>
        <ul>
            <?php if (empty($prets)): ?>
                <li>Aucun prêt enregistré</li>
            <?php else: ?>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?? e($pret['date_retour_effective']) ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
        <?php endif; ?>
    </div>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>