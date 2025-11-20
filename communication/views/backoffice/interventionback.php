<?php
// `$interventions` should be provided by the controller (`InterventionController::backoffice()`).
// If not set, provide an empty array to avoid notices.
$interventions = $interventions ?? [];

// Capture the page body then render inside the backoffice layout wrapper.
ob_start();
?>

<div class="container-fluid">
    <div class="bo-card">
        <h1>Pilotage des interventions</h1>
        <p class="text-muted">Vue d'ensemble des interventions — données issues de la base.</p>
    </div>

    <div class="bo-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Liste des interventions</h3>
            <a class="btn btn-primary" href="index.php?controller=intervention&action=create">Ajouter</a>
        </div>

        <?php if (!empty($interventions) && is_array($interventions)): ?>
        <table class="bo-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th>Durée estimée</th>
                    <th>Plainte</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($interventions as $i): ?>
                <tr>
                    <td><?= htmlspecialchars($i['id_inter']) ?></td>
                    <td><?= htmlspecialchars($i['date_inter']) ?></td>
                    <td><?= htmlspecialchars($i['description']) ?></td>
                    <td><?= htmlspecialchars($i['statut_intervention']) ?></td>
                    <td><?= htmlspecialchars($i['duree_estime']) ?></td>
                    <td><?= htmlspecialchars($i['titre_plainte']) ?></td>
                    <td>
                        <a href="index.php?controller=intervention&action=edit&id=<?= urlencode($i['id_inter']) ?>" class="btn btn-sm btn-warning">✏</a>
                        <a href="index.php?controller=intervention&action=delete&id=<?= urlencode($i['id_inter']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette intervention ?');">🗑</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Aucune intervention trouvée.</p>
        <?php endif; ?>
    </div>
</div>

<?php
$page_body = ob_get_clean();
require __DIR__ . '/layout.php';
?>
