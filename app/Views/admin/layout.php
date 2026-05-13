<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RegimeAliment Back Office</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div>
            <a href="/admin/dashboard" class="admin-brand">🍃 RegimeAliment</a>
            <p style="margin-top: 18px; color: #c4f5d8; font-size: 0.95rem; line-height: 1.6; max-width: 220px;">
                Gérer les utilisateurs, régimes, activités, codes et paramètres dans un espace moderne et vert.
            </p>
        </div>

        <?php $currentPath = service('uri')->getPath(); ?>
        <nav>
            <a href="/admin/dashboard" class="admin-link <?= in_array($currentPath, ['admin', 'admin/dashboard']) ? 'active' : '' ?>">Dashboard</a>
            <a href="/admin/utilisateurs" class="admin-link <?= strpos($currentPath, 'admin/utilisateurs') === 0 ? 'active' : '' ?>">Utilisateurs</a>
            <a href="/admin/regimes" class="admin-link <?= strpos($currentPath, 'admin/regimes') === 0 ? 'active' : '' ?>">Régimes</a>
            <a href="/admin/activites" class="admin-link <?= strpos($currentPath, 'admin/activites') === 0 ? 'active' : '' ?>">Activités</a>
            <a href="/admin/codes" class="admin-link <?= strpos($currentPath, 'admin/codes') === 0 ? 'active' : '' ?>">Codes</a>
            <a href="/admin/paiements-gold" class="admin-link <?= strpos($currentPath, 'admin/paiements-gold') === 0 ? 'active' : '' ?>">Paiements Gold</a>
            <a href="/admin/achats" class="admin-link <?= strpos($currentPath, 'admin/achats') === 0 ? 'active' : '' ?>">Achats</a>
            <a href="/admin/parametres" class="admin-link <?= strpos($currentPath, 'admin/parametres') === 0 ? 'active' : '' ?>">Paramètres</a>
        </nav>

        <div class="sidebar-footer">
            <p>Connecté en tant que :</p>
            <strong><?= esc(session('user_name') ?? 'Administrateur') ?></strong>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <h1>Back Office RegimeAliment</h1>
                <p style="color: var(--muted); margin-top: 8px;">Espace de gestion complet pour l’application de régime et suivi sportif.</p>
                <div class="admin-topnav">
                    <a href="/admin/dashboard" class="admin-topnav-link <?= in_array($currentPath, ['admin', 'admin/dashboard']) ? 'active' : '' ?>">Dashboard</a>
                    <a href="/admin/utilisateurs" class="admin-topnav-link <?= strpos($currentPath, 'admin/utilisateurs') === 0 ? 'active' : '' ?>">Utilisateurs</a>
                    <a href="/admin/regimes" class="admin-topnav-link <?= strpos($currentPath, 'admin/regimes') === 0 ? 'active' : '' ?>">Régimes</a>
                    <a href="/admin/activites" class="admin-topnav-link <?= strpos($currentPath, 'admin/activites') === 0 ? 'active' : '' ?>">Activités</a>
                    <a href="/admin/codes" class="admin-topnav-link <?= strpos($currentPath, 'admin/codes') === 0 ? 'active' : '' ?>">Codes</a>
                    <a href="/admin/parametres" class="admin-topnav-link <?= strpos($currentPath, 'admin/parametres') === 0 ? 'active' : '' ?>">Paramètres</a>
                </div>
            </div>
            <div style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                <a href="/" class="admin-button">Retour au site</a>
                <div class="admin-profile">
                    <div class="admin-profile-avatar">A</div>
                <div class="admin-profile-details">
                    <strong><?= esc(session('user_name') ?? 'Admin') ?></strong>
                    <small><a href="/admin/logout" style="color: var(--primary);">Se déconnecter</a></small>
                </div>
            </div>
        </header>

        <main class="admin-container">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
</body>
</html>
