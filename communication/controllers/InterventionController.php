 <?php
require_once __DIR__ . '/../models/InterventionModel.php';

require_once __DIR__ . '/../models/PlaintesModel.php';
class InterventionController {

    // Liste frontoffice
    public function index() {
        $interventions = Intervention::getAll();
        require __DIR__ . '/../views/frontoffice/intervention/list.php';
    }

    // Formulaire ajout
    public function create() {
        $plaintes = PlaintesModel::getAll();
        require __DIR__ . '/../views/frontoffice/intervention/add.php';
    }

    // Stocke l'intervention envoyée depuis add.php
    public function store() {
        $date_inter = $_POST['date_inter'] ?? null;
        $description = $_POST['description'] ?? null;
        $statut = $_POST['statut_intervention'] ?? null;
        $duree = $_POST['duree_estime'] ?? null;

        // Accept either selected id_plainte or new plainte_label
        $id_plainte = $_POST['id_plainte'] ?? '';
        $plainte_label = trim($_POST['plainte_label'] ?? '');

        if ($plainte_label !== '') {
            $pm = new PlaintesModel();
            $newId = $pm->add($plainte_label); // add() returns id or false
            if ($newId) {
                $id_plainte = (int)$newId;
            } else {
                header("Location: index.php?controller=intervention&action=create&error=plainte_create");
                exit;
            }
        }

        if ($id_plainte === '' || $id_plainte === null) {
            header("Location: index.php?controller=intervention&action=create&error=no_plainte");
            exit;
        }

        $id_plainte = (int)$id_plainte;

        $inter = new Intervention(null, $date_inter, $description, $statut, $duree, $id_plainte);
        $ok = $inter->add();

        if ($ok) {
            header("Location: index.php?controller=intervention&action=index&success=1");
            exit;
        } else {
            echo "Erreur lors de l'ajout de l'intervention.";
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: index.php?controller=intervention&action=index"); exit; }
        $intervention = Intervention::getById($id);
        if (!$intervention) { header("Location: index.php?controller=intervention&action=index&error=not_found"); exit; }
        $plaintes = PlaintesModel::getAll();
        require __DIR__ . '/../views/frontoffice/intervention/edit.php';
    }

    public function update() {
        $id = $_POST['id_inter'] ?? null;
        if (!$id) { header("Location: index.php?controller=intervention&action=index"); exit; }
        $inter = new Intervention($id,
            $_POST['date_inter'] ?? null,
            $_POST['description'] ?? null,
            $_POST['statut_intervention'] ?? null,
            $_POST['duree_estime'] ?? null,
            $_POST['id_plainte'] ?? null
        );
        $ok = $inter->update();
        header("Location: index.php?controller=intervention&action=index");
        exit;
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) { Intervention::delete($id); }
        header("Location: index.php?controller=intervention&action=index");
        exit;
    }

    // Backoffice
    public function backoffice() {
        $interventions = Intervention::getAll();
        require __DIR__ . '/../views/backoffice/interventionback.php';
    }
}

?>
