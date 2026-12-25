<?php
require __DIR__ . '/inc/db.php';

$titrePage = "Liste des équipements";
$pageActive = 'liste';

$recherche = $_GET['designation'] ?? null;

$equipements = [];

if (!isset($pdo)) {
    $pdo = connecter();
}

if ($recherche) {
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE :designation ORDER BY reference");
    $stmt->execute(['designation' => '%' . $recherche . '%']);
    $equipements = $stmt->fetchAll();
} else {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}

$couleur = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger'
];
include __DIR__ . '/inc/header.php';
?>
<main>
    <div class="container-fluid my-4">
        <form class="d-flex m-2" role="search" action="liste.php" method="get">
            <input class="form-control me-2" type="search" placeholder="Équipement" aria-label="Search" name="designation"/>
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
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
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>