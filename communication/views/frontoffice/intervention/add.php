<?php
// Ensure a usable base URL even if this view is opened directly (not via index.php)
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
    <title>Ajouter une Intervention</title>
    <link href="<?= $APP_BASE ?>/communication/assets/css/front.css" rel="stylesheet">
</head>
<body>

<h2 style="text-align:center;">Ajouter Intervention</h2>

<?php if (!empty($_GET['error'])): ?>
    <div style="width:400px;margin:10px auto;color:#a00;font-weight:bold;"> 
        <?php
            $err = $_GET['error'];
            if ($err === 'no_plainte') echo 'Veuillez choisir une plainte existante ou en créer une nouvelle.';
            elseif ($err === 'plainte_create') echo 'Erreur lors de la création de la plainte. Réessayez.';
            elseif ($err === 'invalid_plainte') echo 'Identifiant de plainte invalide.';
            else echo 'Erreur inconnue.';
        ?>
    </div>
<?php endif; ?>

<form class="intervention-form" method="POST" action="<?= $APP_BASE ?>/index.php?controller=intervention&action=store">
    
    <label for="date_inter">Date :</label>
    <input type="date" name="date_inter" id="date_inter" required>

    <label for="description">Description :</label>
    <textarea name="description" id="description" required></textarea>

    <label for="statut_intervention">Statut :</label>
    <select name="statut_intervention" id="statut_intervention" required>
        <option value="En attente">En attente</option>
        <option value="En cours">En cours</option>
        <option value="Terminée">Terminée</option>
    </select>

    <label for="duree_estime">Durée estimée (heures) :</label>
    <input type="number" name="duree_estime" id="duree_estime" step="0.1" min="0" required>

    <!-- Choix de la plainte existante (ou créer une nouvelle) -->
    <label for="id_plainte">Plainte existante (ou créer une nouvelle) :</label>
    <select name="id_plainte" id="id_plainte">
        <option value="">-- Choisir une plainte --</option>
        <?php if (!empty($plaintes) && is_array($plaintes)): ?>
            <?php foreach ($plaintes as $p): ?>
                <option value="<?= htmlspecialchars($p['id_plainte']) ?>"><?= htmlspecialchars($p['titre_plainte']) ?></option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>

    <!-- Ou créer une nouvelle plainte en saisissant un label -->
    <label for="plainte_label">Nouvelle plainte (si non listée) :</label>
    <input type="text" name="plainte_label" id="plainte_label" placeholder="Saisir un titre de plainte...">


    <button type="submit">Ajouter</button>
</form>

<script>
// Client-side validation: ensure either an existing plainte is chosen or a new plainte label is provided
document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('form');
    var selectPlainte = document.getElementById('id_plainte');
    var inputPlainteLabel = document.getElementById('plainte_label');

    form.addEventListener('submit', function(e) {
        var selectVal = selectPlainte ? selectPlainte.value.trim() : '';
        var labelVal = inputPlainteLabel ? inputPlainteLabel.value.trim() : '';

        if (selectVal === '' && labelVal === '') {
            e.preventDefault();
            alert('Veuillez choisir une plainte existante ou saisir un nouveau titre de plainte.');
            return false;
        }

        // Ensure required fields (date, description, statut, duree_estime) are filled (HTML5 required covers most)
        var dateEl = document.getElementById('date_inter');
        var descEl = document.getElementById('description');
        var statutEl = document.getElementById('statut_intervention');
        var dureeEl = document.getElementById('duree_estime');
        if (!dateEl.value || !descEl.value.trim() || !statutEl.value || !dureeEl.value) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires : date, description, statut et durée estimée.');
            return false;
        }
    });
});
</script>

</body>
</html>
