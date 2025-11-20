 <?php
require_once __DIR__ . '/Database.php';

class Intervention {
    private $id_inter;
    private $date_inter;
    private $description;
    private $statut_intervention;
    private $duree_estime;
    private $id_plainte;

    public function __construct($id_inter = null, $date_inter = null, $description = null, $statut_intervention = null, $duree_estime = null, $id_plainte = null) {
        $this->id_inter = $id_inter;
        $this->date_inter = $date_inter;
        $this->description = $description;
        $this->statut_intervention = $statut_intervention;
        $this->duree_estime = $duree_estime;
        $this->id_plainte = $id_plainte;
    }

    // Récupère toutes les interventions avec jointure sur plainte (titre)
    public static function getAll() {
        $db = Database::connect();
        $sql = "SELECT i.*, p.titre_plainte
                FROM intervention i
                LEFT JOIN plainte p ON i.id_plainte = p.id_plainte
                ORDER BY i.date_inter DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById($id_inter) {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM intervention WHERE id_inter = ?");
        $stmt->execute([$id_inter]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add() {
        $db = Database::connect();
        $stmt = $db->prepare("INSERT INTO intervention (date_inter, description, statut_intervention, duree_estime, id_plainte) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $this->date_inter,
            $this->description,
            $this->statut_intervention,
            $this->duree_estime,
            $this->id_plainte
        ]);
    }

    public function update() {
        $db = Database::connect();
        $stmt = $db->prepare("UPDATE intervention SET date_inter = ?, description = ?, statut_intervention = ?, duree_estime = ?, id_plainte = ? WHERE id_inter = ?");
        return $stmt->execute([
            $this->date_inter,
            $this->description,
            $this->statut_intervention,
            $this->duree_estime,
            $this->id_plainte,
            $this->id_inter
        ]);
    }

    public static function delete($id_inter) {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM intervention WHERE id_inter = ?");
        return $stmt->execute([$id_inter]);
    }
}
?>
