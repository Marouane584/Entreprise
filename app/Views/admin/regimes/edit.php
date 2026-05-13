<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
    <div>
        <h2>Modifier le régime</h2>
        <p style="color: var(--muted); margin-top: 8px;">Mettez à jour le régime et sa composition nutritionnelle.</p>
    </div>
    <a href="/admin/regimes" class="btn btn-secondary">Retour à la liste</a>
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
    <form method="post" action="/admin/regimes/<?= esc($regime['id_regime']) ?>/update">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="nom">Nom du régime *</label>
            <input id="nom" name="nom" value="<?= esc($regime['nom']) ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" required><?= esc((string) $regime['description']) ?></textarea>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="objectif">Objectif *</label>
                <select id="objectif" name="objectif" required>
                    <option value="">Sélectionner un objectif</option>
                    <option value="augmenter_mon_poids" <?= $regime['objectif'] === 'augmenter_mon_poids' ? 'selected' : '' ?>>Augmenter mon poids</option>
                    <option value="reduire_mon_poids" <?= $regime['objectif'] === 'reduire_mon_poids' ? 'selected' : '' ?>>Réduire mon poids</option>
                    <option value="atteindre_mon_imc_ideal" <?= $regime['objectif'] === 'atteindre_mon_imc_ideal' ? 'selected' : '' ?>>Atteindre mon IMC idéal</option>
                </select>
            </div>
            <div class="form-group">
                <label for="duree_jours">Durée (jours) *</label>
                <input id="duree_jours" type="number" name="duree_jours" min="1" value="<?= esc($regime['duree_jours']) ?>" required>
            </div>
            <div class="form-group">
                <label for="prix">Prix (Ar) *</label>
                <input id="prix" type="number" name="prix" step="0.01" min="0.01" value="<?= esc($regime['prix']) ?>" required>
            </div>
        </div>
        <div class="form-grid">
            <div class="form-group">
                <label for="variation_poids">Variation de poids estimée (kg)</label>
                <input id="variation_poids" type="number" name="variation_poids" step="0.1" value="<?= esc($regime['variation_poids']) ?>">
            </div>
            <div class="form-group">
                <label for="pourcentage_viande">% Viande</label>
                <input id="pourcentage_viande" type="number" name="pourcentage_viande" min="0" max="100" step="0.1" value="<?= esc($regime['pourcentage_viande']) ?>">
            </div>
            <div class="form-group">
                <label for="pourcentage_poisson">% Poisson</label>
                <input id="pourcentage_poisson" type="number" name="pourcentage_poisson" min="0" max="100" step="0.1" value="<?= esc($regime['pourcentage_poisson']) ?>">
            </div>
            <div class="form-group">
                <label for="pourcentage_volaille">% Volaille</label>
                <input id="pourcentage_volaille" type="number" name="pourcentage_volaille" min="0" max="100" step="0.1" value="<?= esc($regime['pourcentage_volaille']) ?>">
            </div>
            <div class="hint">Total actuel: <strong id="sumPct">0.0%</strong></div>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/admin/regimes" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
