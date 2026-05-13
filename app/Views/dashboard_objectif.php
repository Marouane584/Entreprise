<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon objectif | RegimeAliment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #047857;
            --primary-light: #d1fae5;
            --bg-main: #f3f4f6;
            --sidebar-bg: #1f2937;
            --text-main: #111827;
            --text-muted: #6b7280;
            --white: #ffffff;
            --border: #e5e7eb;
            --danger: #ef4444;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg-main); color: var(--text-main); min-height: 100vh; display: flex; }
        .sidebar { width: 260px; background: var(--sidebar-bg); color: white; padding: 24px 16px; position: fixed; height: 100vh; }
        .sidebar-brand { font-size: 1.4rem; font-weight: 700; padding-bottom: 24px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 24px; }
        .sidebar-nav { display: flex; flex-direction: column; gap: 4px; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 8px; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { color: white; background: rgba(16,185,129,.2); }
        .main-content { margin-left: 260px; width: calc(100% - 260px); }
        .top-header { background: var(--white); padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); }
        .top-header h2 { font-size: 1.35rem; margin-bottom: 4px; }
        .top-header p { color: var(--text-muted); font-size: 0.92rem; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 10px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-outline { background: transparent; color: var(--text-main); border: 1.5px solid var(--border); }
        .container { padding: 32px; max-width: 900px; margin: 0 auto; }
        .card { background: var(--white); border-radius: 24px; padding: 32px; box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08); border: 1px solid var(--border); }
        .card h3 { margin-bottom: 14px; font-size: 1.4rem; }
        .card p { margin-bottom: 24px; color: var(--text-muted); line-height: 1.6; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 600; }
        .form-control, select { width: 100%; padding: 14px 16px; border: 1px solid var(--border); border-radius: 14px; font-size: 0.95rem; }
        .form-help { margin-top: 8px; color: var(--text-muted); font-size: 0.9rem; }
        .alert { padding: 14px 18px; border-radius: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #14532d; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        @media (max-width: 900px) { .main-content { margin-left: 0; width: 100%; } .sidebar { position: relative; width: 100%; height: auto; } .container { padding: 24px; } }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">Regime<span style="color: var(--primary);">Aliment</span></div>
    <nav class="sidebar-nav">
        <a href="/dashboard" class="sidebar-link"><i class="fa-solid fa-chart-pie"></i> Vue d'ensemble</a>
        <a href="/wallet" class="sidebar-link"><i class="fa-solid fa-wallet"></i> Wallet</a>
        <a href="/gold" class="sidebar-link"><i class="fa-solid fa-crown"></i> Gold</a>
        <a href="/logout" class="sidebar-link"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
    </nav>
</aside>
<div class="main-content">
    <header class="top-header">
        <div>
            <h2>Modifier mon objectif</h2>
            <p>Choisissez un objectif qui correspond à vos besoins et mettez à jour vos recommandations.</p>
        </div>
        <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
            <a href="/dashboard" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Retour au dashboard</a>
            <a href="/" class="btn btn-outline"><i class="fa-solid fa-house"></i> Accueil</a>
        </div>
    </header>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <div class="card">
            <h3>Objectif actuel</h3>
            <p>Votre objectif actuel est : <strong><?= esc($currentObjectif ?? 'Non défini') ?></strong></p>

            <form method="post" action="/dashboard/objectifs">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="objectif">Sélectionnez votre nouvel objectif</label>
                    <select id="objectif" name="objectif" class="form-control" required>
                        <option value="" disabled selected>Choisissez un objectif</option>
                        <?php foreach ($objectifOptions as $option): ?>
                            <option value="<?= esc($option) ?>" <?= $option === ($currentObjectif ?? '') ? 'selected' : '' ?>><?= esc($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-help">Le profil sera mis à jour et vos recommandations s’adapteront immédiatement.</div>
                    <div class="form-help">Vous pouvez changer d'objectif uniquement lorsque votre objectif actuel est atteint.</div>
                    <div class="form-help">Si vous avez déjà acheté un programme pour votre objectif actuel, un nouveau changement nécessite un nouvel achat.</div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Enregistrer l'objectif</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
