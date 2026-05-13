<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="admin-grid">
    <div class="card">
        <h2>Ajouter un utilisateur</h2>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="<?= site_url('/admin/utilisateurs/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= esc(set_value('nom')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= esc(set_value('prenom')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= esc(set_value('email')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>

                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select id="genre" name="genre" required>
                        <option value="">Sélectionner</option>
                        <option value="masculin" <?= set_value('genre') === 'masculin' ? 'selected' : '' ?>>Masculin</option>
                        <option value="feminin" <?= set_value('genre') === 'feminin' ? 'selected' : '' ?>>Féminin</option>
                        <option value="autre" <?= set_value('genre') === 'autre' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="taille">Taille (cm)</label>
                    <input type="number" step="0.1" id="taille" name="taille" value="<?= esc(set_value('taille')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="poids">Poids (kg)</label>
                    <input type="number" step="0.1" id="poids" name="poids" value="<?= esc(set_value('poids')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="imc">IMC</label>
                    <input type="number" step="0.01" id="imc" name="imc" value="<?= esc(set_value('imc')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="objectif">Objectif</label>
                    <input type="text" id="objectif" name="objectif" value="<?= esc(set_value('objectif')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="solde">Solde (Ar)</label>
                    <input type="number" step="0.01" id="solde" name="solde" value="<?= esc(set_value('solde', 0)) ?>" required>
                </div>

                <div class="form-group">
                    <label for="is_gold">Statut Gold</label>
                    <select id="is_gold" name="is_gold">
                        <option value="0" <?= set_value('is_gold') === '0' ? 'selected' : '' ?>>Standard</option>
                        <option value="1" <?= set_value('is_gold') === '1' ? 'selected' : '' ?>>Gold</option>
                    </select>
                </div>
            </div>

            <div class="action-row">
                <a class="btn btn-secondary" href="<?= site_url('/admin/utilisateurs') ?>">Retour</a>
                <button type="submit" class="btn btn-primary">Créer l'utilisateur</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
