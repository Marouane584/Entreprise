<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $title = $title ?? 'Section'; ?>
    <title><?= esc($title) ?></title>
</head>
<body style="font-family:Arial,sans-serif;padding:32px;">
    <h1><?= esc($title) ?></h1>
    <p>Cette section sera reliée au CRUD complet dans l'étape suivante.</p>
    <p><a href="/admin/dashboard">Retour au tableau de bord</a></p>
</body>
</html>