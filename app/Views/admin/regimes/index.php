<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Gestion des Régimes</h2>
        <p style="color: var(--muted); margin-top: 8px;">Ajouter, éditer ou supprimer des régimes avec des informations complètes.</p>
    </div>
    <a href="/admin/regimes/create" class="btn btn-primary">+ Ajouter un régime</a>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Objectif</th>
                <th>Durée</th>
                <th>Prix</th>
                <th>Variation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($regimes)): ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 24px; color: var(--muted);">Aucun régime n'a encore été créé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($regimes as $regime): ?>
                    <?php
                        $duree = max(1, (int) ($regime['duree_jours'] ?? 1));
                        $prix = (float) ($regime['prix'] ?? 0);
                        $prixParJour = $prix / $duree;
                        $variation = (float) ($regime['variation_poids'] ?? 0);
                        $variationLabel = ($variation > 0 ? '+' : '') . number_format($variation, 2, ',', ' ') . ' kg';
                    ?>
                    <tr>
                        <td><strong><?= esc($regime['nom']) ?></strong></td>
                        <td><?= esc(str_replace('_', ' ', $regime['objectif'])) ?></td>
                        <td><?= esc((string) $regime['duree_jours']) ?> j</td>
                        <td><?= esc(number_format((float) $regime['prix'], 0, ',', ' ')) ?> Ar</td>
                        <td><?= esc((string) $regime['variation_poids']) ?> kg</td>
                        <td style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                            <a class="btn btn-secondary btn-sm" href="/admin/regimes/<?= esc($regime['id_regime']) ?>/edit">Modifier</a>
                            <form method="post" action="/admin/regimes/<?= esc($regime['id_regime']) ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce régime ?');">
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
