<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) . ' - ' : '' ?>Régime Alimentaire</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?= base_url('/') ?>" class="navbar-brand">🥗 Régime+</a>
            <ul class="navbar-nav">
                <?php if (session('user_id')): ?>
                    <li><a href="<?= base_url('/dashboard') ?>">Tableau de bord</a></li>
                    <li><a href="<?= base_url('/wallet') ?>">Wallet</a></li>
                    <li><a href="<?= base_url('/gold') ?>">Gold</a></li>
                    <?php if (session('user_role') === 'admin'): ?>
                        <li><a href="<?= base_url('/admin') ?>">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('/logout') ?>">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="<?= base_url('/login') ?>">Connexion</a></li>
                    <li><a href="<?= base_url('/register') ?>">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer style="background: var(--dark); color: #fff; padding: 32px 20px; text-align: center; margin-top: 48px;">
        <p>&copy; 2026 Régime Alimentaire. Tous droits réservés.</p>
    </footer>
</body>
</html>
