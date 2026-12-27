<div class="container my-4">
    <h1 class="mb-4">Tableau de bord</h1>
    <div class="row g-3">
        <?php foreach ($equipementsParEtat as $etat => $nombre): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5">
                            <span class="badge text-bg-<?= classe_etat($etat) ?>"><?= e($etat) ?></span>
                        </h2>
                        <p class="display-6 mb-0"><?= (int) $nombre ?></p>
                        <p class="text-body-secondary mb-0">équipement(s)</p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a class="btn btn-primary mt-4" href="<?= e(url('/equipements')) ?>">Voir les équipements</a>
</div>
