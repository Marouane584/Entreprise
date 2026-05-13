<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Ajouter un paramètre</h2>
        <p style="color: var(--muted); margin-top: 8px;">Gérez des options globales comme le prix Gold et les réductions.</p>
    </div>
    <a href="/admin/parametres" class="btn btn-secondary">Retour à la liste</a>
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
    <form method="post" action="/admin/parametres/store">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="nom">Nom du paramètre *</label>
            <input id="nom" name="nom" value="<?= old('nom') ?>" maxlength="100" required placeholder="gold_price">
        </div>
        <div class="form-group">
            <label for="valeur">Valeur *</label>
            <input id="valeur" name="valeur" value="<?= old('valeur') ?>" maxlength="100" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?= old('description') ?></textarea>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Créer</button>
            <a href="/admin/parametres" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
