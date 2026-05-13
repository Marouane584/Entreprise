<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélectionner une activité</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { text-align: center; color: white; margin-bottom: 30px; }
        .header h1 { font-size: 32px; margin-bottom: 8px; }
        .header p { font-size: 16px; opacity: 0.9; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .activite-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s ease; cursor: pointer; border: 2px solid transparent; }
        .activite-card:hover { transform: translateY(-4px); box-shadow: 0 8px 12px rgba(0,0,0,0.15); border-color: #2563eb; }
        .activite-card h3 { color: #0f172a; margin-bottom: 8px; }
        .activite-card .badge { display: inline-block; background: #dbeafe; color: #0c4a6e; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; margin-bottom: 12px; }
        .activite-card .badge.facile { background: #d1fae5; color: #065f46; }
        .activite-card .badge.intermediaire { background: #fef3c7; color: #78350f; }
        .activite-card .badge.avance { background: #fee2e2; color: #991b1b; }
        .activite-card p { color: #64748b; font-size: 14px; margin-bottom: 12px; line-height: 1.5; }
        .activite-card .details { display: flex; justify-content: space-between; gap: 10px; margin-bottom: 16px; font-size: 13px; }
        .activite-card .detail-item { flex: 1; }
        .activite-card .detail-label { color: #94a3b8; font-weight: 500; }
        .activite-card .detail-value { color: #2563eb; font-weight: 700; }
        .activite-card button { width: 100%; padding: 10px; background: #2563eb; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .activite-card button:hover { background: #1d4ed8; }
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
        <h1>🏃 Sélectionner votre activité</h1>
        <p><?= $objectif ? 'Basé sur votre objectif : ' . esc(str_replace('_', ' ', ucfirst($objectif))) : 'Toutes les activités disponibles' ?></p>
    </div>

    <?php if (empty($activites)): ?>
        <div class="empty">
            <p>Aucune activité disponible pour votre profil.</p>
            <a href="/dashboard" style="color: white; text-decoration: underline;">Retourner au tableau de bord</a>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($activites as $activite): ?>
                <div class="activite-card">
                    <span class="badge <?= esc($activite['niveau']) ?>">
                        <?= match($activite['niveau']) {
                            'facile' => '🟢 Facile',
                            'intermediaire' => '🟡 Intermédiaire',
                            'avance' => '🔴 Avancé',
                            default => esc($activite['niveau'])
                        } ?>
                    </span>
                    <h3><?= esc($activite['nom']) ?></h3>
                    <p><?= esc(substr($activite['description'] ?? '', 0, 120)) ?>...</p>
                    
                    <div class="details">
                        <div class="detail-item">
                            <div class="detail-label">Durée</div>
                            <div class="detail-value"><?= esc((string) $activite['duree_minutes']) ?> min</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Calories</div>
                            <div class="detail-value"><?= esc((string) $activite['calories']) ?> kcal</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Objectif</div>
                            <div class="detail-value"><?= match($activite['objectif']) {
                                'reduire_mon_poids' => '💪',
                                'augmenter_mon_poids' => '📚',
                                'atteindre_mon_imc_ideal' => '⚖️',
                                'maintenir' => '✨',
                                default => '🎯'
                            } ?></div>
                        </div>
                    </div>

                    <form action="/dashboard/save-program" method="POST" style="display: inline-width: 100%;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_regime" value="0">
                        <input type="hidden" name="id_activite" value="<?= esc((string) $activite['id_activite']) ?>">
                        <input type="hidden" name="objectif" value="<?= esc($objectif ?? '') ?>">
                        <button type="submit">Sélectionner cette activité →</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
