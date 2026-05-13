<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion Administrateur</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <style>
        body { background: linear-gradient(135deg, #0f766e 0%, #10b981 100%); }
        .login-shell { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .login-panel { width: 100%; max-width: 420px; background: #ffffff; border-radius: 28px; padding: 32px 28px; box-shadow: 0 30px 80px rgba(15, 23, 42, 0.16); }
        .login-panel h1 { font-size: 1.8rem; margin-bottom: 10px; }
        .login-panel p { color: #6b7280; margin-bottom: 28px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #4b5563; font-weight: 700; }
        input { width: 100%; border-radius: 16px; border: 1px solid #e5e7eb; padding: 14px 16px; font-size: 1rem; color: #111827; }
        button { width: 100%; margin-top: 10px; padding: 14px 16px; border-radius: 16px; border: none; background: #10b981; color: #fff; font-weight: 700; cursor: pointer; transition: transform 0.2s ease; }
        button:hover { transform: translateY(-1px); }
        .flash { margin-bottom: 20px; padding: 14px 16px; border-radius: 14px; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
<div class="login-shell">
    <section class="login-panel">
        <h1>Connexion Admin</h1>
        <p>Accédez à l’espace sécurisé de gestion des régimes, activités, codes et utilisateurs.</p>

        <?php if ($err = session()->getFlashdata('error')): ?>
            <?php if (is_array($err)): ?>
                <div class="flash"><?= esc(implode(' ', array_map('strval', $err))) ?></div>
            <?php else: ?>
                <div class="flash"><?= esc((string) $err) ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="post" action="<?= site_url('/admin/login') ?>">
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required autofocus placeholder="admin@regime.local">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" required placeholder="admin123">
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </section>
</div>
</body>
</html>
