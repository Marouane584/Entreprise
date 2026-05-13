<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Historique des achats de régimes</h2>
        <p style="color: var(--muted); margin-top: 8px;">Consultez qui a acheté quel régime et les montants payés.</p>
    </div>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Email</th>
                <th>Régime</th>
                <th>Prix initial</th>
                <th>Réduction</th>
                <th>Prix final</th>
                <th>Date d'achat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($achats)): ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding: 24px; color: var(--muted);">Aucun achat de régime enregistré.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($achats as $achat): ?>
                    <tr>
                        <td><?= esc(trim(($achat['user_prenom'] ?? '') . ' ' . ($achat['user_nom'] ?? ''))) ?></td>
                        <td><?= esc($achat['user_email'] ?? '—') ?></td>
                        <td><?= esc($achat['regime_nom'] ?? '—') ?></td>
                        <td><?= esc(number_format((float) $achat['prix_initial'], 0, ',', ' ')) ?> Ar</td>
                        <td><?= esc(number_format((float) $achat['reduction'], 0, ',', ' ')) ?> Ar</td>
                        <td><?= esc(number_format((float) $achat['prix_final'], 0, ',', ' ')) ?> Ar</td>
                        <td><?= esc(date('d/m/Y H:i', strtotime($achat['date_achat'] ?? 'now'))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
