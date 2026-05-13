<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Modifier le code</h2>
        <p style="color: var(--muted); margin-top: 8px;">Mettez à jour le montant, le statut ou la date d’expiration.</p>
    </div>
    <a href="/admin/codes" class="btn btn-secondary">Retour à la liste</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <ul style="margin-top:10px; list-style: disc inside; color: var(--text);">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="post" action="/admin/codes/<?= esc($code['id_code']) ?>/update">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Code</label>
            <input value="<?= esc($code['code']) ?>" disabled>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="montant">Montant (Ar) *</label>
                <input id="montant" type="number" name="montant" step="0.01" min="0.01" value="<?= esc($code['montant']) ?>" required>
            </div>
            <div class="form-group">
                <label for="statut">Statut *</label>
                <select id="statut" name="statut" required>
                    <option value="disponible" <?= $code['statut'] === 'disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="utilise" <?= in_array($code['statut'], ['utilise', 'utilisé'], true) ? 'selected' : '' ?>>Utilise</option>
                    <option value="invalide" <?= $code['statut'] === 'invalide' ? 'selected' : '' ?>>Invalide</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="date_expiration">Date d'expiration *</label>
            <input id="date_expiration" type="date" name="date_expiration" value="<?= esc($code['date_expiration']) ?>" required>
        </div>
        <div class="form-help">Ce code est actuellement <strong><?= esc(ucfirst($code['statut'])) ?></strong>.</div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/admin/codes" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
