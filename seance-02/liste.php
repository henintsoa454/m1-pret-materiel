<?php
require __DIR__ . '/inc/db.php';

$titrePage = "Liste des équipements";
$pageActive = 'liste';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$couleur = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger'
];
require __DIR__ . '/inc/header.php';
?>
<main>
    <div class="container-fluid my-4">
        <h1 class="mb-4">Équipements</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($equipements)): ?>
                <tr><td colspan="4" class="text-center">Aucun équipement trouvé</td></tr>
            <?php endif; ?>
            <?php foreach ($equipements as $eq): ?>
                <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge rounded-pill text-bg-<?= $couleur[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>    
    
    </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>