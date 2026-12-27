<?php
$chemin = chemin_courant();
$navigation = [
    ['/',              'Accueil',      $chemin === '/'],
    ['/equipements',   'Équipements',  str_starts_with($chemin, '/equipements')],
    ['/prets/nouveau', 'Nouveau prêt', $chemin === '/prets/nouveau'],
];
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php foreach ($navigation as [$adresse, $libelle, $actif]): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $actif ? 'active' : '' ?>"
                               href="<?= e(url($adresse)) ?>" <?= $actif ? 'aria-current="page"' : '' ?>><?= e($libelle) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button id="switch-theme" class="btn btn-outline-secondary">Thème sombre</button>
            </div>
        </div>
    </nav>
</header>
<main>
    <?php if ($confirmation !== null): ?>
        <div class="container mt-4">
            <div class="alert alert-success mb-0" role="status"><?= e($confirmation) ?></div>
        </div>
    <?php endif; ?>
    <?= $contenu ?>
</main>
<footer class="border-top py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
</footer>
<script src="<?= e(url('/js/switch_theme.js')) ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
