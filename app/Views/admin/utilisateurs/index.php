<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div style="display:flex; justify-content: space-between; align-items:center; gap:16px; flex-wrap: wrap;">
        <div>
            <h2>Liste des Utilisateurs</h2>
            <p style="color: var(--muted); margin-top: 8px;">Consultez l’IMC, l’objectif, le solde et le statut Gold de chaque utilisateur.</p>
        </div>
        <a href="/admin/utilisateurs/create" class="btn btn-primary">+ Ajouter</a>
    </div>
</div>

<div class="table-card card">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Taille</th>
                <th>Poids</th>
                <th>IMC</th>
                <th>Objectif</th>
                <th>Gold</th>
                <th>Solde</th>
                <th>Inscription</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($utilisateurs)): ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding: 24px; color: var(--muted);">Aucun utilisateur trouvé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($utilisateurs as $user): ?>
                    <tr>
                        <td><?= esc(trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''))) ?></td>
                        <td><?= esc($user['email']) ?></td>
                        <td><?= esc($user['taille'] ?? '—') ?> cm</td>
                        <td><?= esc($user['poids'] ?? '—') ?> kg</td>
                        <td><?= esc($user['imc'] ?? '—') ?></td>
                        <td><?= esc(str_replace('_', ' ', $user['objectif'] ?? '—')) ?></td>
                        <td><span class="badge <?= !empty($user['is_gold']) ? 'badge-success' : 'badge-warning' ?>"><?= !empty($user['is_gold']) ? 'Oui' : 'Non' ?></span></td>
                        <td><?= esc(number_format((float) ($user['solde'] ?? 0), 2, ',', ' ')) ?> Ar</td>
                        <td><?= esc(date('d/m/Y', strtotime($user['date_creation'] ?? 'now'))) ?></td>
                        <td><a class="btn btn-secondary btn-sm" href="/admin/utilisateurs/<?= esc($user['id_utilisateur']) ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
