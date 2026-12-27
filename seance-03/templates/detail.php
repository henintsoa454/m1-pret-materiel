<div class="container my-4">
    <a class="btn btn-outline-primary" href="<?= e(url('/equipements')) ?>">Retour à la liste</a>

    <div class="card my-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h1 class="card-title h4 mb-0"><?= e($equipement['designation']) ?></h1>
                <span class="badge rounded-pill text-bg-<?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
            </div>
            <p class="card-text text-body-secondary"><?= e($equipement['reference']) ?></p>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a href="<?= e(url('/prets/nouveau?equipement=' . $equipement['id'])) ?>" class="btn btn-primary">Emprunter</a>
            <?php endif; ?>
        </div>
    </div>

    <h2 class="h5">Historique des prêts</h2>
    <ul>
        <?php if (empty($prets)): ?>
            <li>Aucun prêt enregistré</li>
        <?php endif; ?>
        <?php foreach ($prets as $pret): ?>
            <li class="mb-2">
                <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                <?php if ($pret['date_retour_effective'] !== null): ?>
                    (rendu le <?= e($pret['date_retour_effective']) ?>)
                <?php else: ?>
                    <form class="d-inline" action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
                        <button class="btn btn-sm btn-outline-success" type="submit">Enregistrer le retour</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
