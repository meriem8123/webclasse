<?php
require_once __DIR__ . '/../../models/PlaintesModel.php';

class PlainteController {

    public function index() {
        $plaintes = PlaintesModel::getAll();
        require __DIR__ . '/../../views/frontoffice/plainte/list.php';
    }

    public function create() {
        require __DIR__ . '/../../views/frontoffice/plainte/add.php';
    }

    public function store() {
        $titre = $_POST['titre_plainte'] ?? null;
        if ($titre) {
            $model = new PlaintesModel();
            $model->add($titre);
            header("Location: " . (defined('BASE_URL')?BASE_URL:'') . "/index.php?controller=plainte&action=index");
            exit;
        } else {
            echo "Titre manquant.";
        }
    }
}
?>
