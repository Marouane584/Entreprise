<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélectionner un régime</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #16a34a 0%, #0f766e 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { text-align: center; color: white; margin-bottom: 30px; }
        .header h1 { font-size: 32px; margin-bottom: 8px; }
        .header p { font-size: 16px; opacity: 0.9; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .regime-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s ease; cursor: pointer; border: 2px solid transparent; }
        .regime-card:hover { transform: translateY(-4px); box-shadow: 0 8px 12px rgba(0,0,0,0.15); border-color: #16a34a; }
        .regime-card h3 { color: #0f172a; margin-bottom: 8px; }
        .regime-card .badge { display: inline-block; background: #dbeafe; color: #0c4a6e; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; margin-bottom: 12px; }
        .regime-card .badge.perte { background: #fecaca; color: #7c2d12; }
        .regime-card .badge.prise { background: #c7d2fe; color: #3730a3; }
        .regime-card .badge.ideal { background: #ccfbf1; color: #134e4a; }
        .regime-card .badge.maintenir { background: #fef3c7; color: #78350f; }
        .regime-card p { color: #64748b; font-size: 14px; margin-bottom: 12px; line-height: 1.5; }
        .regime-card .details { display: flex; justify-content: space-between; gap: 10px; margin-bottom: 16px; font-size: 13px; }
        .regime-card .detail-item { flex: 1; }
        .regime-card .detail-label { color: #94a3b8; font-weight: 500; }
        .regime-card .detail-value { color: #16a34a; font-weight: 700; }
        .regime-card button { width: 100%; padding: 10px; background: #16a34a; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .regime-card button:hover { background: #15803d; }
        .back-link { display: inline-block; color: white; text-decoration: none; margin-bottom: 20px; }
        .back-link:hover { text-decoration: underline; }
        .empty { text-align: center; color: white; padding: 40px; }
        .empty p { font-size: 16px; }
    </style>
</head>
<body>
<div class="container">
    <a href="/dashboard" class="back-link">← Retour au tableau de bord</a>

    <div class="header">
        <h1>📖 Sélectionner votre régime</h1>
        <p><?= $objectif ? 'Basé sur votre objectif : ' . esc(str_replace('_', ' ', ucfirst($objectif))) : 'Tous les régimes disponibles' ?></p>
    </div>

    <?php if (empty($regimes)): ?>
        <div class="empty">
            <p>Aucun régime disponible pour votre profil.</p>
            <a href="/dashboard" style="color: white; text-decoration: underline;">Retourner au tableau de bord</a>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($regimes as $regime): ?>
                <div class="regime-card">
                    <span class="badge <?= str_replace('_', ' ', $regime['objectif']) ?>">
                        <?= match($regime['objectif']) {
                            'reduire_mon_poids' => '🔴 Perte de poids',
                            'augmenter_mon_poids' => '🔵 Prise de poids',
                            'atteindre_mon_imc_ideal' => '🟢 IMC idéal',
                            'maintenir' => '🟡 Maintien',
                            default => esc($regime['objectif'])
                        } ?>
                    </span>
                    <h3><?= esc($regime['nom']) ?></h3>
                    <p><?= esc(substr($regime['description'] ?? '', 0, 120)) ?>...</p>
                    
                    <div class="details">
                        <div class="detail-item">
                            <div class="detail-label">Durée</div>
                            <div class="detail-value"><?= esc((string) $regime['duree_jours']) ?> j</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Prix</div>
                            <div class="detail-value"><?= esc(number_format((float) $regime['prix'], 2, ',', ' ')) ?> €</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Variation</div>
                            <div class="detail-value"><?= esc(number_format((float) $regime['variation_poids'], 1, ',', ' ')) ?> kg</div>
                        </div>
                    </div>

                    <form action="/dashboard/save-program" method="POST" style="display: inline-width: 100%;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_regime" value="<?= esc((string) $regime['id_regime']) ?>">
                        <input type="hidden" name="id_activite" value="0">
                        <input type="hidden" name="objectif" value="<?= esc($objectif ?? '') ?>">
                        <button type="submit">Sélectionner ce régime →</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
