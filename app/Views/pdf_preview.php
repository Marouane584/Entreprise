<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aperçu PDF</title>
    <link rel="stylesheet" href="/assets/css/brand.css">
</head>
<body>
<div class="page-shell pdf-preview">
    <header class="site-header">
        <a class="brand" href="/">Regime<span>Aliment</span></a>
        <div class="print-actions">
            <button class="button primary" type="button" onclick="window.print()">Télécharger en PDF</button>
            <a class="button secondary" href="/dashboard">Retour au dashboard</a>
        </div>
    </header>

    <div class="pdf-header">
        <div>
            <span class="card-label">Mon programme</span>
            <h1 class="section-title">Résumé santé</h1>
            <p class="section-description">IMC, objectif, régime et activité rassemblés dans un document simple à télécharger.</p>
        </div>
    </div>

    <?php $profile = $profile ?? []; ?>
    <?php $regime = $regime ?? null; ?>
    <?php $activity = $activity ?? null; ?>

    <div class="pdf-grid">
        <div class="pdf-card">
            <h2>Profil utilisateur</h2>
            <p><strong>Nom :</strong> <?= esc(trim(($profile['nom'] ?? '') . ' ' . ($profile['prenom'] ?? ''))) ?></p>
            <p><strong>Email :</strong> <?= esc($profile['email'] ?? 'N/A') ?></p>
            <p><strong>Taille :</strong> <?= esc((string) ($profile['taille'] ?? 0)) ?> cm</p>
            <p><strong>Poids :</strong> <?= esc((string) ($profile['poids'] ?? 0)) ?> kg</p>
            <p><strong>IMC :</strong> <?= esc((string) ($profile['imc'] ?? 0)) ?></p>
            <p><strong>Objectif :</strong> <?= esc($profile['objectif'] ?? 'Non défini') ?></p>
            <p><strong>Gold :</strong> <?= (isset($profile['is_gold']) && $profile['is_gold']) ? 'Oui' : 'Non' ?></p>
            <p><strong>Solde :</strong> <?= esc((string) ($profile['solde'] ?? 0)) ?> Ar</p>
        </div>

        <div class="pdf-card">
            <h2>Régime recommandé</h2>
            <?php if (is_array($regime)): ?>
                <p><strong><?= esc($regime['nom']) ?></strong></p>
                <p><?= esc($regime['description']) ?></p>
                <p><strong>Durée :</strong> <?= esc((string) $regime['duree_jours']) ?> jours</p>
                <p><strong>Prix :</strong> <?= esc((string) $regime['prix']) ?> Ar</p>
                <p><strong>Variation de poids :</strong> <?= esc((string) $regime['variation_poids']) ?> kg</p>
            <?php else: ?>
                <p>Aucun régime recommandé.</p>
            <?php endif; ?>
        </div>

        <div class="pdf-card pdf-card-wide">
            <h2>Activité sportive</h2>
            <?php if (is_array($activity)): ?>
                <p><strong><?= esc($activity['nom']) ?></strong></p>
                <p><?= esc($activity['description']) ?></p>
                <p><strong>Durée :</strong> <?= esc((string) $activity['duree_minutes']) ?> minutes</p>
                <p><strong>Niveau :</strong> <?= esc($activity['niveau']) ?></p>
            <?php else: ?>
                <p>Aucune activité recommandée.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
