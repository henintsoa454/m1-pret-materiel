<div class="container my-4">
    <h1 class="mb-4">Nouveau prêt</h1>
    <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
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
            <input type="text" class="form-control" id="emprunteur" name="emprunteur" placeholder="Rakoto" value="<?= e($saisie['emprunteur']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="<?= e($saisie['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= $saisie['equipement'] === (string) $eq['id'] ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($saisie['date_sortie']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($saisie['date_retour']) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
</div>
