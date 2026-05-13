<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Historique des paiements Gold</h2>
        <p style="color: var(--muted); margin-top: 8px;">Suivez les abonnements Gold, les montants payés et leurs dates.</p>
    </div>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Email</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Date de paiement</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($paiements)): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 24px; color: var(--muted);">Aucun paiement Gold enregistré.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($paiements as $paiement): ?>
                    <tr>
                        <td><?= esc(trim(($paiement['user_prenom'] ?? '') . ' ' . ($paiement['user_nom'] ?? ''))) ?></td>
                        <td><?= esc($paiement['user_email'] ?? '—') ?></td>
                        <td><?= esc(number_format((float) $paiement['montant'], 0, ',', ' ')) ?> Ar</td>
                        <td><span class="badge <?= $paiement['statut'] === 'completed' ? 'badge-success' : 'badge-warning' ?>"><?= esc(ucfirst($paiement['statut'] ?? '—')) ?></span></td>
                        <td><?= esc(date('d/m/Y H:i', strtotime($paiement['date_paiement'] ?? 'now'))) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
