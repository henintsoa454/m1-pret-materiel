<?php
$erreurs = $erreurs ?? [];
$old     = $old     ?? [];

$titrePage = "Nouveau prêt d'équipement";
$pageActive = 'formulaire';

if (!isset($pdo)) {
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
}
if (!isset($equipements)) {
    $equipements = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
}

$equipementSelectionne = $old['equipement'] ?? ($_GET['equipement'] ?? null);
include __DIR__ . '/inc/header.php';
?>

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
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>