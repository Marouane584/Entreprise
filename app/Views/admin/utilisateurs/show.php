<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card">
    <div style="display:flex; justify-content: space-between; align-items:center; gap:16px; flex-wrap: wrap;">
        <div>
            <h2>Détails de l’utilisateur</h2>
            <p style="color: var(--muted); margin-top: 8px;">Informations de profil, objectif et statut Gold.</p>
        </div>
        <a href="/admin/utilisateurs" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>

<div class="form-card">
    <div class="form-grid">
        <div class="form-group">
            <label>Nom</label>
            <div><?= esc(trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? ''))) ?></div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <div><?= esc($utilisateur['email']) ?></div>
        </div>

        <div class="form-group">
            <label>IMC</label>
            <div><?= esc($utilisateur['imc'] ?? 'Non défini') ?></div>
        </div>

        <div class="form-group">
            <label>Objectif</label>
            <div><?= esc(str_replace('_', ' ', $utilisateur['objectif'] ?? 'Non défini')) ?></div>
        </div>

        <div class="form-group">
            <label>Solde</label>
            <div><?= esc(number_format((float) ($utilisateur['solde'] ?? 0), 2, ',', ' ')) ?> Ar</div>
        </div>

        <div class="form-group">
            <label>Date d’inscription</label>
            <div><?= esc(isset($utilisateur['date_creation']) ? date('d/m/Y H:i', strtotime($utilisateur['date_creation'])) : '—') ?></div>
        </div>

        <div class="form-group">
            <label>Statut Gold</label>
            <div><span class="badge <?= !empty($utilisateur['is_gold']) ? 'badge-success' : 'badge-warning' ?>"><?= !empty($utilisateur['is_gold']) ? 'Gold' : 'Standard' ?></span></div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
