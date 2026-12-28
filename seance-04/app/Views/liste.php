<div class="container-fluid my-4">
    <form class="d-flex m-2" role="search" action="<?= e(url('/equipements')) ?>" method="get">
        <input class="form-control me-2" type="search" placeholder="Équipement" aria-label="Rechercher" name="designation" value="<?= e($recherche) ?>">
        <button class="btn btn-outline-success" type="submit">Rechercher</button>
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
                    <td><span class="badge rounded-pill text-bg-<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . $eq['id'])) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
