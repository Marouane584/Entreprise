<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - RegimeAliment</title>
    
    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --primary-light: #d1fae5;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
            --error-bg: #fef2f2;
            --error-text: #ef4444;
            --success-bg: #d1fae5;
            --success-text: #065f46;
            --glass-bg: rgba(255, 255, 255, 0.90);
            --glass-border: rgba(255, 255, 255, 0.5);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url('https://images.unsplash.com/photo-1518459031867-a89b944bffe0?auto=format&fit=crop&w=1800&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 20px;
        }

        /* Dark Overlay on background image */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.85), rgba(17, 24, 39, 0.75));
            z-index: 0;
        }

        /* Floating Decorative Elements */
        .float-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.15);
            backdrop-filter: blur(10px);
            z-index: 1;
            animation: float 6s ease-in-out infinite;
        }
        .c1 { width: 300px; height: 300px; top: -50px; left: -50px; }
        .c2 { width: 150px; height: 150px; bottom: 10%; right: 5%; animation-delay: 2s; }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* GLASS CARD CONTAINER */
        .login-card {
            position: relative;
            z-index: 10;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HEADER */
        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .admin-access {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 20;
        }
        .admin-access a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.75);
            color: var(--text-main);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(229, 231, 235, 0.9);
            transition: all 0.2s ease;
        }
        .admin-access a:hover {
            background: white;
            color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
        }
        .brand {
            display: inline-block;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-main);
            text-decoration: none;
            margin-bottom: 24px;
        }
        .brand span { color: var(--primary); }

        .card-label {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--primary-light); color: var(--primary-dark);
            padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
            margin-bottom: 16px;
        }
        .section-title { font-size: 1.6rem; font-weight: 700; color: var(--text-main); }
        .section-subtitle { font-size: 0.9rem; color: var(--text-muted); margin-top: 8px; }

        /* ALERTS */
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.85rem; display: flex; align-items: center; gap: 10px; }
        .alert-danger { background: var(--error-bg); color: var(--error-text); }
        .alert-success { background: var(--success-bg); color: var(--success-text); }

        /* FORM */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.875rem; font-weight: 600; color: var(--text-main); margin-bottom: 8px; }
        
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.9rem; transition: color 0.2s; }
        
        .form-input {
            width: 100%; padding: 14px 16px 14px 46px;
            background: rgba(255, 255, 255, 0.6); border: 1.5px solid var(--border-color);
            border-radius: 12px; font-size: 0.95rem; outline: none; transition: all 0.2s;
        }
        .form-input:focus { border-color: var(--primary); background: white; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15); }
        .form-input:focus + i, .form-input:focus ~ i { color: var(--primary); } /* Icon color change on focus */

        .btn-submit {
            width: 100%; padding: 16px; border: none; border-radius: 12px;
            font-size: 1rem; font-weight: 700; cursor: pointer; transition: all 0.3s;
            background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        .btn-submit:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 12px 28px rgba(16, 185, 129, 0.4); }

        /* FOOTER */
        .auth-footer { margin-top: 28px; text-align: center; font-size: 0.9rem; color: var(--text-muted); }
        .text-link { color: var(--primary); text-decoration: none; font-weight: 600; transition: color 0.2s; }
        .text-link:hover { color: var(--primary-dark); text-decoration: underline; }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .login-card { padding: 32px 24px; border-radius: 20px; }
            .brand { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <!-- Floating Decorations -->
    <div class="float-circle c1"></div>
    <div class="float-circle c2"></div>

    <!-- MAIN CARD -->
    <div class="login-card">
        <div class="admin-access">
            <a href="/admin/login"><i class="fa-solid fa-user-shield"></i> Connexion admin</a>
        </div>
        
        <!-- Header inside card -->
        <div class="card-header">
            <p class="section-subtitle">Connectez-vous pour poursuivre votre parcours santé.</p>
        </div>

        <!-- Notifications -->
        <?php $loginError = session()->getFlashdata('error'); ?>
        <?php $loginSuccess = session()->getFlashdata('success'); ?>
        <?php if (is_string($loginError) && $loginError !== ''): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= esc($loginError) ?></div>
        <?php endif; ?>
        <?php if (is_string($loginSuccess) && $loginSuccess !== ''): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= esc($loginSuccess) ?></div>
        <?php endif; ?>

        <!-- Form -->
        <form action="/login" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="email">Adresse email</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" class="form-input" placeholder="votre@email.com" required>
                    <i class="fa-solid fa-envelope"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>

            <button class="btn-submit" type="submit">
                Se connecter <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <div class="auth-footer">
            Pas encore de compte ? <a href="/register" class="text-link">Créer un compte</a>
        </div>
    </div>

</body>
</html>