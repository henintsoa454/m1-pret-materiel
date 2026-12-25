<?php
    $equipement = null;
    $prets = [];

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
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="#">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                    <button id="switch-theme" class="btn btn-outline-secondary">Thème sombre</button>
                </div>
            </div>
        </nav>
    </header>
    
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
    <footer class="border-top py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
</footer>
<script src="js/switch_theme.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>