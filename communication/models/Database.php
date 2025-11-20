<?php
class Database {
    private static $host = "localhost";       // Modifie ici
    private static $db_name = "webclasse";      // Modifie ici
    private static $username = "root";        // Modifie ici
    private static $password = "";            // Modifie ici
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=".self::$host.";dbname=".self::$db_name,
                    self::$username,
                    self::$password
                );
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}
?>
