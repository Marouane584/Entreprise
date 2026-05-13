
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - RegimeAliment</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
    <script src="https://kit.fontawesome.com/a8e674325d.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="page-shell">
    <header class="site-header">
        <a class="brand" href="/">Regime<span>Aliment</span></a>
        <nav class="nav-links">
            <a href="/">Accueil</a>
            <a href="/login">Connexion</a>
        </nav>
    </header>

    <section class="auth-section auth-layout">
        <div class="auth-card">
            <span class="card-label">Créer un compte</span>
            <div class="step-indicator">
                <div class="step active">1</div>
                <div class="step-label">Informations personnelles</div>
            </div>
            <h2 class="section-title">Étape 1 sur 2</h2>
            <p class="section-description">Rejoignez-nous et commencez votre parcours vers une meilleure santé.</p>
            <?php $registerError = session()->getFlashdata('error'); ?>
            <?php if (is_string($registerError) && $registerError !== ''): ?>
                <div class="alert alert-danger"><?= esc($registerError) ?></div>
            <?php endif; ?>
            <form action="/register/step1" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Entrez votre email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password" placeholder="Créez un mot de passe" required>
                </div>
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select name="genre" id="genre" required>
                        <option value="">Sélectionner votre genre</option>
                        <option value="masculin">Masculin</option>
                        <option value="feminin">Féminin</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <button class="button primary" type="submit">Suivant</button>
            </form>
            <div class="section-description" style="margin-top: 18px; font-size: 0.95rem;">
                Vous avez déjà un compte ? <a href="/login" class="text-link">Se connecter</a>
            </div>
        </div>

        <div class="auth-panel">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80" alt="Nourriture saine">
            <div class="panel-copy">
                <span class="card-label">Votre santé, notre priorité</span>
                <h3>Des programmes adaptés à vos besoins et à vos objectifs.</h3>
                <ul class="info-list">
                    <li>Régimes personnalisés</li>
                    <li>Activités adaptées</li>
                    <li>Suivi personnalisé</li>
                </ul>
            </div>
        </div>
    </section>
</div>
</body>
</html>
