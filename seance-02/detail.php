<?php
    $equipement = null;
    $prets = [];

    $titrePage = "Détails de l'équipement";
    $pageActive = 'liste';

    if (!isset($pdo)) {
        require __DIR__ . '/inc/db.php';
        $pdo = connecter();
    }

    $idEquipement = $_GET['id'] ?? null;
    if (!$idEquipement) {
        header('Location: liste.php');
        exit;
    }else{
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = :equipement');
        $stmt->execute(['equipement' => $idEquipement]);
        $equipement = $stmt->fetch();

        $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :equipement ORDER BY date_sortie DESC');
        $stmt->execute(['equipement' => $idEquipement]);
        $prets = $stmt->fetchAll();
    }

    $couleur = [
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        'En panne'   => 'danger'
    ];

require __DIR__ . '/inc/header.php';
?>
<main>
    <div class="container my-4">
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
    </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>