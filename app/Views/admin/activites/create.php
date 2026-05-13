<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Ajouter une activité</h2>
        <p style="color: var(--muted); margin-top: 8px;">Définissez le niveau, la durée et les calories pour chaque activité.</p>
    </div>
    <a href="/admin/activites" class="btn btn-secondary">Retour à la liste</a>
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
    <form method="post" action="/admin/activites/store">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="nom">Nom de l’activité *</label>
            <input id="nom" name="nom" value="<?= old('nom') ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" required><?= esc((string) old('description')) ?></textarea>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="duree_minutes">Durée quotidienne (minutes) *</label>
                <input id="duree_minutes" type="number" name="duree_minutes" min="1" value="<?= old('duree_minutes') ?>" required>
            </div>
            <div class="form-group">
                <label for="calories">Calories brûlées *</label>
                <input id="calories" type="number" name="calories" min="1" value="<?= old('calories') ?>" required>
            </div>
            <div class="form-group">
                <label for="niveau">Niveau *</label>
                <select id="niveau" name="niveau" required>
                    <option value="">Sélectionner un niveau</option>
                    <option value="débutant" <?= old('niveau') === 'débutant' ? 'selected' : '' ?>>Débutant</option>
                    <option value="moyen" <?= old('niveau') === 'moyen' ? 'selected' : '' ?>>Moyen</option>
                    <option value="avancé" <?= old('niveau') === 'avancé' ? 'selected' : '' ?>>Avancé</option>
                </select>
            </div>
            <div class="form-group">
                <label for="objectif">Objectif concerné *</label>
                <select id="objectif" name="objectif" required>
                    <option value="">Sélectionner un objectif</option>
                    <option value="augmenter_mon_poids" <?= old('objectif') === 'augmenter_mon_poids' ? 'selected' : '' ?>>Augmenter mon poids</option>
                    <option value="reduire_mon_poids" <?= old('objectif') === 'reduire_mon_poids' ? 'selected' : '' ?>>Reduire mon poids</option>
                    <option value="atteindre_mon_imc_ideal" <?= old('objectif') === 'atteindre_mon_imc_ideal' ? 'selected' : '' ?>>Atteindre mon IMC ideal</option>
                </select>
            </div>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/admin/activites" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
