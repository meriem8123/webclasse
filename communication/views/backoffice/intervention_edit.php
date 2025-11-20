<?php
if (!defined('BASE_URL')) {
    $APP_BASE = preg_replace('#/communication.*$#', '', dirname($_SERVER['SCRIPT_NAME']));
    $APP_BASE = $APP_BASE === '/' ? '' : $APP_BASE;
} else {
    $APP_BASE = BASE_URL;
}

// Render page content inside backoffice layout
ob_start();
?>

<div class="p-4">

<h2>Modifier Intervention (Backoffice)</h2>

<form method="POST" action="<?= $APP_BASE ?>/index.php?controller=intervention&action=update">

    <?php
    // Ensure variables are defined and safe to use in the view
    $intervention = isset($intervention) && is_array($intervention) ? $intervention : [];
    $plaintes = isset($plaintes) && is_array($plaintes) ? $plaintes : [];
    ?>
    <input type="hidden" name="id_inter" value="<?= htmlspecialchars($intervention['id_inter'] ?? '') ?>">

    <div class="mb-3">
        <label for="date_inter" class="form-label">Date :</label>
        <input class="form-control" type="date" name="date_inter" id="date_inter" value="<?= htmlspecialchars($intervention['date_inter'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description :</label>
        <textarea class="form-control" name="description" id="description" required><?= htmlspecialchars($intervention['description'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <label for="statut_intervention" class="form-label">Statut :</label>
        <select class="form-select" name="statut_intervention" id="statut_intervention" required>
            <option value="En attente" <?= ($intervention['statut_intervention'] ?? '') == 'En attente' ? 'selected' : '' ?>>En attente</option>
            <option value="En cours" <?= ($intervention['statut_intervention'] ?? '') == 'En cours' ? 'selected' : '' ?>>En cours</option>
            <option value="Terminée" <?= ($intervention['statut_intervention'] ?? '') == 'Terminée' ? 'selected' : '' ?>>Terminée</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="duree_estime" class="form-label">Durée estimée (heures) :</label>
        <input class="form-control" type="number" name="duree_estime" id="duree_estime" min="0" step="0.1" value="<?= htmlspecialchars($intervention['duree_estime'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label for="id_plainte" class="form-label">Plainte :</label>
        <select class="form-select" name="id_plainte" id="id_plainte" required>
            <?php if (!empty($plaintes)): ?>
                <?php foreach ($plaintes as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_plainte']) ?>" <?= ($p['id_plainte'] ?? null) == ($intervention['id_plainte'] ?? null) ? 'selected' : '' ?>><?= htmlspecialchars($p['titre_plainte'] ?? '') ?></option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">(Aucune plainte disponible)</option>
            <?php endif; ?>
        </select>
    </div>

    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-secondary" href="<?= $APP_BASE ?>/index.php?controller=intervention&action=backoffice">Annuler</a>
</form>

</div>

<?php
$page_body = ob_get_clean();
require __DIR__ . '/layout.php';
?>
