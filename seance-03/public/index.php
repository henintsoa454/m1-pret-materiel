<?php
require __DIR__ . '/inc/db.php';

$titrePage = 'Tableau de bord';
$pageActive = 'accueil';
$pdo = connecter();

$equipementsParEtat = [
    'Disponible' => 0,
    'Prêté' => 0,
    'En panne' => 0,
];

$stmt = $pdo->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
foreach ($stmt->fetchAll() as $ligne) {
    $equipementsParEtat[$ligne['etat']] = (int) $ligne['nombre'];
}

$couleurs = [
    'Disponible' => 'success',
    'Prêté' => 'warning',
    'En panne' => 'danger',
];

include __DIR__ . '/inc/header.php';
?>
<main>
    <div class="container my-4">
        <h1 class="mb-4">Tableau de bord</h1>
        <div class="row g-3">
            <?php foreach ($equipementsParEtat as $etat => $nombre): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="h5">
                                <span class="badge text-bg-<?= $couleurs[$etat] ?>"><?= e($etat) ?></span>
                            </h2>
                            <p class="display-6 mb-0"><?= $nombre ?></p>
                            <p class="text-body-secondary mb-0">équipement(s)</p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a class="btn btn-primary mt-4" href="liste.php">Voir les équipements</a>
    </div>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>