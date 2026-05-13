<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Gestion des Paramètres</h2>
        <p style="color: var(--muted); margin-top: 8px;">Configurez les prix Gold, réductions et autres paramètres globaux.</p>
    </div>
    <a href="/admin/parametres/create" class="btn btn-primary">+ Ajouter un paramètre</a>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Valeur</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($parametres)): ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding: 24px; color: var(--muted);">Aucun paramètre n'a encore été défini.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($parametres as $param): ?>
                    <tr>
                        <td><strong><?= esc($param['nom']) ?></strong></td>
                        <td><?= esc($param['valeur']) ?></td>
                        <td><?= esc($param['description'] ?? '—') ?></td>
                        <td style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                            <a class="btn btn-secondary btn-sm" href="/admin/parametres/<?= esc($param['id_parametre']) ?>/edit">Modifier</a>
                            <form method="post" action="/admin/parametres/<?= esc($param['id_parametre']) ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce paramètre ?');">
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
