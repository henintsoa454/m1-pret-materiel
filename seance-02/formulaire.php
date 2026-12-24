<?php
$erreurs = $erreurs ?? [];
$old     = $old     ?? [];

if (!isset($pdo)) {
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
}
if (!isset($equipements)) {
    $equipements = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
}

$equipementSelectionne = $old['equipement'] ?? ($_GET['equipement'] ?? null);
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
            <h1 class="mb-4">Nouveau prêt</h1>
            <form action="traitement_formulaire.php" method="post">
            <?php if (!empty($erreurs)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($erreurs as $erreur): ?>
                            <li><?= e($erreur) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" placeholder="Rakoto" value="<?= e($old['emprunteur'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="<?= e($old['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="equipement" class="form-label">Équipement</label>
               <select class="form-select" aria-label="Equipement" id="equipement" name="equipement">
                <?php foreach ($equipements as $eq): ?>
                    <?php if($equipementSelectionne == $eq['id']): ?>
                        <option value="<?= $eq['id'] ?>" <?= ($equipementSelectionne == $eq['id']) ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                    <?php else: ?>
                        <option value="<?= $eq['id'] ?>"><?= e($eq['designation']) ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
                </select>
            </div>    
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($old['date_sortie'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($old['date_retour'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($old['remarques'] ?? '') ?></textarea>
            </div>
                <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
            </form>
        </div>
</main>

<footer class="border-top py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
</footer>
<script src="js/switch_theme.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>