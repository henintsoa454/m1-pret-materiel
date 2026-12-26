<?php $pageActive = $pageActive ?? ''; ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titrePage) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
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
                        <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                           href="index.php" <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>"
                           href="liste.php" <?= $pageActive === 'liste' ? 'aria-current="page"' : '' ?>>Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                           href="formulaire.php" <?= $pageActive === 'formulaire' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
                    </li>
                </ul>
                <button id="switch-theme" class="btn btn-outline-secondary">Thème sombre</button>
            </div>
        </div>
    </nav>
</header>