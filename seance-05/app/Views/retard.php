<div class="container-fluid my-4">
    <h1 class="mb-4">Prêts en retard</h1>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Emprunteur</th>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>Date de retour prévue</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($prets)): ?>
                <tr><td colspan="4" class="text-center">Aucun prêt en retard</td></tr>
            <?php endif; ?>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['reference']) ?></td>
                    <td><?= e($pret['designation']) ?></td>
                    <td><?= e($pret['date_retour_prevue']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>