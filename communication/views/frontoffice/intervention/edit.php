<?php
if (!defined('BASE_URL')) {
    $APP_BASE = preg_replace('#/communication.*$#', '', dirname($_SERVER['SCRIPT_NAME']));
    $APP_BASE = $APP_BASE === '/' ? '' : $APP_BASE;
} else {
    $APP_BASE = BASE_URL;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Intervention</title>
    <link href="<?= $APP_BASE ?>/communication/assets/css/front.css" rel="stylesheet">
</head>
<body>

<h2 style="text-align:center;">Modifier Intervention</h2>

<form class="intervention-form" method="POST" action="<?= $APP_BASE ?>/index.php?controller=intervention&action=update">

    <input type="hidden" name="id_inter" value="<?= htmlspecialchars($intervention['id_inter']) ?>">

    <label for="date_inter">Date :</label>
    <input type="date" name="date_inter" id="date_inter" value="<?= htmlspecialchars($intervention['date_inter']) ?>" required>

    <label for="description">Description :</label>
    <textarea name="description" id="description" required><?= htmlspecialchars($intervention['description']) ?></textarea>

    <label for="statut_intervention">Statut :</label>
    <select name="statut_intervention" id="statut_intervention" required>
        <option value="En attente" <?= $intervention['statut_intervention'] == 'En attente' ? 'selected' : '' ?>>En attente</option>
        <option value="En cours" <?= $intervention['statut_intervention'] == 'En cours' ? 'selected' : '' ?>>En cours</option>
        <option value="Terminée" <?= $intervention['statut_intervention'] == 'Terminée' ? 'selected' : '' ?>>Terminée</option>
    </select>

    <label for="duree_estime">Durée estimée (heures) :</label>
    <input type="number" name="duree_estime" id="duree_estime" min="1" value="<?= htmlspecialchars($intervention['duree_estime']) ?>" required>

    <label for="id_plainte">Plainte :</label>
    <select name="id_plainte" id="id_plainte" required>
        <?php foreach ($plaintes as $p): ?>
            <option value="<?= htmlspecialchars($p['id_plainte']) ?>" <?= $p['id_plainte'] == $intervention['id_plainte'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['titre_plainte']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Modifier</button>
</form>

</body>
</html>
