<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Gestion des Activités</h2>
        <p style="color: var(--muted); margin-top: 8px;">Créer et administrer les routines sportives proposées aux utilisateurs.</p>
    </div>
    <a href="/admin/activites/create" class="btn btn-primary">+ Ajouter une activité</a>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Objectif</th>
                <th>Niveau</th>
                <th>Durée</th>
                <th>Calories</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($activites)): ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 24px; color: var(--muted);">Aucune activité n'a encore été créée.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($activites as $activite): ?>
                    <tr>
                        <td><strong><?= esc($activite['nom']) ?></strong></td>
                        <td><?= esc(str_replace('_', ' ', $activite['objectif'])) ?></td>
                        <td><span class="badge"><?= esc(ucfirst($activite['niveau'])) ?></span></td>
                        <td><?= esc((string) $activite['duree_minutes']) ?> min</td>
                        <td><?= esc((string) $activite['calories']) ?> kcal</td>
                        <td style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                            <a class="btn btn-secondary btn-sm" href="/admin/activites/<?= esc($activite['id_activite']) ?>/edit">Modifier</a>
                            <form method="post" action="/admin/activites/<?= esc($activite['id_activite']) ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
