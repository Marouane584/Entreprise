<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | RegimeAliment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --primary-light: #d1fae5;
            --gold: #f59e0b;
            --gold-light: #fef3c7;
            --bg-main: #f3f4f6;
            --sidebar-bg: #1f2937;
            --sidebar-active: #111827;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --white: #ffffff;
            --border: #e5e7eb;
            --danger: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body { background-color: var(--bg-main); color: var(--text-main); display: flex; min-height: 100vh; }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            flex-shrink: 0;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: transform 0.3s;
        }

        .sidebar-brand { font-size: 1.4rem; font-weight: 700; padding: 0 12px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 24px; }
        .sidebar-brand span { color: var(--primary); }

        .sidebar-nav { display: flex; flex-direction: column; gap: 4px; flex: 1; }
        
        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px; border-radius: 8px;
            color: rgba(255,255,255,0.6); text-decoration: none;
            font-weight: 500; font-size: 0.95rem; transition: all 0.2s;
        }
        .sidebar-link:hover { color: white; background: rgba(255,255,255,0.05); }
        .sidebar-link.active { color: white; background: var(--primary-dark); box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3); }
        .sidebar-link i { width: 20px; text-align: center; }
        
        .sidebar-footer { margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* TOP HEADER */
        .top-header {
            background: var(--white);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .header-left h2 { font-size: 1.25rem; font-weight: 600; }
        .header-left p { font-size: 0.85rem; color: var(--text-muted); }
        
        .btn {
            padding: 10px 20px; border-radius: 8px; border: none;
            font-weight: 600; cursor: pointer; transition: all 0.2s;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-outline { background: transparent; color: var(--text-main); border: 1.5px solid var(--border); }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }
        .btn-danger { background: var(--danger); color: white; font-size: 0.85rem; padding: 8px 16px; }

        .mobile-menu-btn { display: none; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-main); }

        /* DASHBOARD CONTENT */
        .dashboard-container { padding: 32px; max-width: 1400px; margin: 0 auto; width: 100%; }

        /* ALERTS */
        .alert { padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 0.9rem; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--primary-light); color: var(--primary-dark); }
        .alert-danger { background: #fef2f2; color: var(--danger); }

        /* CARDS GRID */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card {
            background: var(--white); padding: 24px; border-radius: 12px; position: relative;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid var(--border); overflow: hidden;
        }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--primary); }
        .stat-card.gold-card::before { background: var(--gold); }
        .stat-card.wallet-card::before { background: #6366f1; } /* Indigo */
        
        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; font-size: 1.1rem; }
        .stat-icon.green { background: var(--primary-light); color: var(--primary-dark); }
        .stat-icon.gold { background: var(--gold-light); color: var(--gold); }
        .stat-icon.indigo { background: #e0e7ff; color: #4f46e5; }
        
        .stat-label { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 4px; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: var(--text-main); }

        /* SECTIONS GRID */
        .section-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-bottom: 28px; }
        
        .card {
            background: var(--white); border-radius: 12px; padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid var(--border);
        }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 16px; }
        .card-title { font-size: 1.1rem; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .card-title i { color: var(--primary); }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-green { background: var(--primary-light); color: var(--primary-dark); }
        .badge-gold { background: var(--gold-light); color: #b45309; }

        /* RECOMMENDATION DETAILS */
        .detail-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin: 16px 0; }
        .detail-item { background: var(--bg-main); padding: 12px 16px; border-radius: 8px; }
        .detail-label { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 4px; }
        .detail-value { font-weight: 600; color: var(--text-main); }

        /* WALLET CARD */
        .wallet-balance { font-size: 2rem; font-weight: 700; color: #4f46e5; margin: 16px 0; }

        /* CHARTS */
        .charts-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
        .chart-container { height: 300px; position: relative; }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .section-grid, .charts-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-menu-btn { display: block; }
            .dashboard-container { padding: 20px; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">Regime<span>Aliment</span></div>
    <nav class="sidebar-nav">
        <a href="/dashboard" class="sidebar-link active"><i class="fa-solid fa-chart-pie"></i> Vue d'ensemble</a>
        <a href="/wallet" class="sidebar-link"><i class="fa-solid fa-wallet"></i> Mon Wallet</a>
        <a href="/gold" class="sidebar-link"><i class="fa-solid fa-crown"></i> Programme Gold</a>
    </nav>
    <div class="sidebar-footer">
        <a href="/logout" class="sidebar-link" style="color: rgba(255,255,255,0.4);"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOP HEADER -->
    <header class="top-header">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button class="mobile-menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
            <div class="header-left">
                <h2>Bonjour, <?= esc($dashboardName ?? 'Utilisateur') ?></h2>
                <p>Votre suivi santé et financier en un coup d'œil</p>
            </div>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="/" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Retour</a>
            <a href="/dashboard/export-pdf" class="btn btn-outline"><i class="fa-solid fa-file-pdf"></i> PDF</a>
            <a href="/wallet" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Recharger</a>
        </div>
    </header>

    <div class="dashboard-container">
        
        <!-- NOTIFICATIONS -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> <?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <!-- STATS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa-solid fa-heart-pulse"></i></div>
                <div class="stat-label">IMC Actuel</div>
                <div class="stat-value"><?= esc((string) ($imc ?? 0)) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa-solid fa-weight-scale"></i></div>
                <div class="stat-label">Poids</div>
                <div class="stat-value"><?= esc((string) ($poids ?? 0)) ?> kg</div>
            </div>
            <div class="stat-card wallet-card">
                <div class="stat-icon indigo"><i class="fa-solid fa-wallet"></i></div>
                <div class="stat-label">Solde Wallet</div>
                <div class="stat-value"><?= esc((string) ($solde ?? 0)) ?> Ar</div>
            </div>
            <div class="stat-card gold-card">
                <div class="stat-icon gold"><i class="fa-solid fa-crown"></i></div>
                <div class="stat-label">Statut Gold</div>
                <div class="stat-value" style="color: <?= $isGold ? '#b45309' : 'inherit' ?>"><?= $isGold ? 'Activé' : 'Standard' ?></div>
            </div>
        </div>

        <!-- MAIN SECTION: REGIME & WALLET -->
        <div class="section-grid">
            <!-- REGIME RECOMMANDE -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-utensils"></i> Régime Recommandé</div>
                    <span class="badge badge-green">Objectif: <?= esc((string) ($profile['objectif'] ?? 'Non défini')) ?></span>
                </div>
                <?php if (is_array($regime)): ?>
                    <h3 style="margin-bottom: 8px;"><?= esc((string) ($regime['nom'] ?? '')) ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;"><?= esc((string) ($regime['description'] ?? '')) ?></p>
                    
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">Durée estimée</div>
                            <div class="detail-value"><?= esc((string) $regime['duree_jours']) ?> jours</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Variation de poids</div>
                            <div class="detail-value"><?= esc((string) $regime['variation_poids']) ?> kg</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Prix Standard</div>
                            <div class="detail-value"><?= esc((string) ($regime['prix'] ?? '')) ?> Ar</div>
                        </div>
                        <?php if ($isGold && $discountPercent > 0): ?>
                        <div class="detail-item" style="background: var(--gold-light);">
                            <div class="detail-label" style="color: #b45309;">Prix Gold (-<?= $discountPercent ?>%)</div>
                            <div class="detail-value" style="color: #b45309;"><?= esc((string) $finalPrice) ?> Ar</div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px;">
                        <a href="/dashboard/objectifs" class="btn btn-outline" style="flex: 1; justify-content: center;">
                            <i class="fa-solid fa-pen-to-square"></i> Modifier mon objectif
                        </a>
                        <?php if (! $programPurchased): ?>
                            <form method="post" action="/dashboard/buy" style="flex: 1; min-width: 220px;">
                                <?= csrf_field() ?>
                                <button class="btn btn-primary" type="submit" style="width: 100%; justify-content: center;">
                                    <i class="fa-solid fa-cart-shopping"></i> Acheter ce régime
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-success" style="margin-top: 0; width: 100%;"><i class="fa-solid fa-check"></i> Régime déjà acheté</div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p style="color: var(--text-muted);">Aucun régime disponible actuellement.</p>
                <?php endif; ?>
            </div>

            <!-- RIGHT COLUMN: ACTIVITE + WALLET MINI -->
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- ACTIVITE -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="fa-solid fa-dumbbell"></i> Activité Conseillée</div>
                    </div>
                    <?php if (is_array($activity)): ?>
                        <h3 style="margin-bottom: 8px;"><?= esc((string) ($activity['nom'] ?? '')) ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 16px;"><?= esc((string) ($activity['description'] ?? '')) ?></p>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <div class="detail-label">Durée</div>
                                <div class="detail-value"><?= esc((string) $activity['duree_minutes']) ?> min</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Niveau</div>
                                <div class="detail-value"><?= esc((string) ($activity['niveau'] ?? '')) ?></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <p style="color: var(--text-muted);">Aucune activité recommandée.</p>
                    <?php endif; ?>
                </div>

                <!-- RECOMMANDATION TEXT -->
                <?php if (!empty($recommendation)): ?>
                <div class="card" style="background: var(--primary-light); border-color: rgba(16, 185, 129, 0.2);">
                    <div class="card-title" style="font-size: 1rem; color: var(--primary-dark); margin-bottom: 10px;">
                        <i class="fa-solid fa-lightbulb"></i> Conseil IA
                    </div>
                    <p style="font-size: 0.9rem; color: var(--primary-dark); font-weight: 500; line-height: 1.5;">
                        <?= esc((string) $recommendation) ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- CHARTS -->
        <div class="charts-grid">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-chart-line"></i> Historique achats</div>
                </div>
                <div class="chart-container">
                    <canvas id="purchasesChart"></canvas>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-chart-bar"></i> Régimes populaires</div>
                </div>
                <div class="chart-container">
                    <?php if (!empty($chartTopRegimes)): ?>
                        <canvas id="topRegimesChart"></canvas>
                    <?php else: ?>
                        <p style="color: var(--text-muted); font-size: 0.9rem; text-align: center; margin-top: 40px;">Aucune donnée de popularité pour le moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- CHART JS SCRIPTS -->
<script>
    // Palette de couleurs
    const emerald = '#10b981';
    const emeraldBg = 'rgba(16, 185, 129, 0.1)';
    const indigo = '#6366f1';
    const indigoBg = 'rgba(99, 102, 241, 0.1)';

    const chartMonths = <?= json_encode($chartMonths ?? []) ?>;
    const chartPurchases = <?= json_encode($chartPurchases ?? []) ?>;

    const purchasesCanvas = document.getElementById('purchasesChart');
    if (purchasesCanvas) {
        new Chart(purchasesCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: chartMonths,
                datasets: [{
                    label: 'Achats (Ar)',
                    data: chartPurchases,
                    borderColor: emerald,
                    backgroundColor: emeraldBg,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: emerald,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const chartTopRegimes = <?= json_encode($chartTopRegimes ?? []) ?>;
    const topRegimesCanvas = document.getElementById('topRegimesChart');
    if (topRegimesCanvas && Array.isArray(chartTopRegimes) && chartTopRegimes.length > 0) {
        new Chart(topRegimesCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: chartTopRegimes.map(r => r.name),
                datasets: [{
                    label: "Nombre d'achats",
                    data: chartTopRegimes.map(r => r.count),
                    backgroundColor: indigo,
                    borderRadius: 6,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
</script>

</body>
</html>