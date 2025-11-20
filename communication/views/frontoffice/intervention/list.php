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
    <title>Liste des interventions</title>
    <link href="<?= $APP_BASE ?>/communication/assets/css/front.css" rel="stylesheet">
</head>
<body>

<h2>Liste des interventions</h2>

<?php if (!empty($interventions) && is_array($interventions)): ?>
<table>
    <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Description</th>
        <th>Statut</th>
        <th>Durée estimée</th>
        <th>Plainte</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($interventions as $i): ?>
    <tr>
        <td><?= htmlspecialchars($i['id_inter']) ?></td>
        <td><?= htmlspecialchars($i['date_inter']) ?></td>
        <td><?= htmlspecialchars($i['description']) ?></td>
        <td><?= htmlspecialchars($i['statut_intervention']) ?></td>
        <td><?= htmlspecialchars($i['duree_estime']) ?></td>
        <td><?= htmlspecialchars($i['titre_plainte']) ?></td>
        <td>
            <a href="<?= $APP_BASE ?>/index.php?controller=intervention&action=edit&id=<?= urlencode($i['id_inter']) ?>">Modifier</a>
            <a onclick="return confirm('Supprimer ?')" href="<?= $APP_BASE ?>/index.php?controller=intervention&action=delete&id=<?= urlencode($i['id_inter']) ?>">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php else: ?>
<p>Aucune intervention trouvée.</p>
<?php endif; ?>

<br>
<a href="<?= $APP_BASE ?>/index.php?controller=intervention&action=create">Ajouter intervention</a>

</body>
</html>
