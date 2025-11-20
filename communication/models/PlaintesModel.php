  <?php
require_once __DIR__ . '/Database.php';

class PlaintesModel {
    public static function getAll() {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT id_plainte, titre_plainte FROM plainte ORDER BY titre_plainte ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById($id_plainte) {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM plainte WHERE id_plainte = ?");
        $stmt->execute([$id_plainte]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter une plainte.
    // Retourne l'id de la plainte (int) en cas de succès, ou false en cas d'erreur.
    public function add($titre_plainte) {
        $db = Database::connect();

        // Basic validation
        $titre_plainte = trim((string)$titre_plainte);
        if ($titre_plainte === '') return false;

        // If already exists, return existing id
        $check = $db->prepare("SELECT id_plainte FROM plainte WHERE titre_plainte = ? LIMIT 1");
        $check->execute([$titre_plainte]);
        $found = $check->fetch(PDO::FETCH_ASSOC);
        if ($found && isset($found['id_plainte'])) {
            return (int)$found['id_plainte'];
        }

        // Use transaction to compute a safe next id and insert explicitly.
        try {
            if (!$db->inTransaction()) $db->beginTransaction();

            // Re-check inside transaction to avoid race
            $check2 = $db->prepare("SELECT id_plainte FROM plainte WHERE titre_plainte = ? LIMIT 1");
            $check2->execute([$titre_plainte]);
            $found2 = $check2->fetch(PDO::FETCH_ASSOC);
            if ($found2 && isset($found2['id_plainte'])) {
                $db->commit();
                return (int)$found2['id_plainte'];
            }

            $next = $db->query("SELECT COALESCE(MAX(id_plainte), 0) + 1 AS nextid FROM plainte")->fetch(PDO::FETCH_ASSOC);
            $nextId = $next && isset($next['nextid']) ? (int)$next['nextid'] : 1;

            $ins = $db->prepare("INSERT INTO plainte (id_plainte, titre_plainte) VALUES (?, ?)");
            $ok = $ins->execute([$nextId, $titre_plainte]);
            if (!$ok) {
                $db->rollBack();
                return false;
            }

            $db->commit();
            return (int)$nextId;
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            // If duplicate key, try to find the existing record
            try {
                $sel = $db->prepare("SELECT id_plainte FROM plainte WHERE titre_plainte = ? LIMIT 1");
                $sel->execute([$titre_plainte]);
                $res = $sel->fetch(PDO::FETCH_ASSOC);
                if ($res && isset($res['id_plainte'])) {
                    return (int)$res['id_plainte'];
                }
            } catch (Exception $ignore) {}
            return false;
        }
    }
}
?>
