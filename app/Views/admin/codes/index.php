<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Gestion des Codes de Recharge</h2>
        <p style="color: var(--muted); margin-top: 8px;">Créer et suivre les codes disponibles, invalidés ou utilisés.</p>
    </div>
    <a href="/admin/codes/create" class="btn btn-primary">+ Ajouter un code</a>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Expiration</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($codes)): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 24px; color: var(--muted);">Aucun code n'est enregistré pour le moment.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($codes as $code): ?>
                    <tr>
                        <td><strong><?= esc($code['code']) ?></strong></td>
                        <td><?= esc(number_format((float) $code['montant'], 0, ',', ' ')) ?> Ar</td>
                        <td><span class="badge <?= $code['statut'] === 'disponible' ? 'badge-success' : ($code['statut'] === 'utilisé' ? 'badge-warning' : 'badge-danger') ?>"><?= esc(ucfirst($code['statut'])) ?></span></td>
                        <td><?= esc(date('d/m/Y', strtotime($code['date_expiration']))) ?></td>
                        <td style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                            <a class="btn btn-secondary btn-sm" href="/admin/codes/<?= esc($code['id_code']) ?>/edit">Modifier</a>
                            <?php if ($code['statut'] === 'disponible'): ?>
                                <form method="post" action="/admin/codes/<?= esc($code['id_code']) ?>/invalidate" style="display:inline;" onsubmit="return confirm('Invalider ce code ?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Invalider</button>
                                </form>
                            <?php endif; ?>
                            <form method="post" action="/admin/codes/<?= esc($code['id_code']) ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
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
