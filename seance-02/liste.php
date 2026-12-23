<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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
                            <a class="nav-link" href="index.html">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                        </li>
                    </ul>
                    <button id="switch-theme" class="btn btn-outline-secondary">Thème sombre</button>
                </div>
            </div>
        </nav>
    </header>
    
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
    <footer class="border-top py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
</footer>
<script src="js/switch_theme.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>