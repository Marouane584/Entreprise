<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Ajouter un code de recharge</h2>
        <p style="color: var(--muted); margin-top: 8px;">Créez un code unique pour recharger les porte-monnaie des utilisateurs.</p>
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
    <form method="post" action="/admin/codes/store">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="code">Code *</label>
            <input id="code" name="code" value="<?= old('code') ?>" maxlength="50" required placeholder="EXEMPLE123">
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="montant">Montant (Ar) *</label>
                <input id="montant" type="number" name="montant" step="0.01" min="0.01" value="<?= old('montant') ?>" required>
            </div>
            <div class="form-group">
                <label for="date_expiration">Date d'expiration *</label>
                <input id="date_expiration" type="date" name="date_expiration" value="<?= old('date_expiration') ?>" required>
            </div>
        </div>
        <div class="form-help">Entrez une date d’expiration pour limiter le temps de validité du code.</div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Créer</button>
            <a href="/admin/codes" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
