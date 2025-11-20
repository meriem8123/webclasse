<?php
// Définit la constante BASE_PATH pointant vers le dossier communication (à adapter selon ta structure)
define("BASE_PATH", __DIR__ . "/communication/");

// Définit BASE_URL automatiquement à partir du script actif (ex: '/webclasse')
$scriptDir = str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');
// Si on est à la racine, $scriptDir peut être '' ou '/'; normaliser en '' ou '/name'
if ($scriptDir === '' || $scriptDir === '/') {
    define('BASE_URL', '');
} else {
    define('BASE_URL', $scriptDir);
}

// Récupère les paramètres 'controller' et 'action' depuis l'URL, avec valeurs par défaut
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'intervention';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Formate le nom de la classe contrôleur, ex: 'intervention' -> 'InterventionController'
$controllerClass = ucfirst($controller) . "Controller";

// Définit le chemin complet vers le fichier contrôleur
$controllerFile = BASE_PATH . "controllers/" . $controllerClass . ".php";

// Vérifie que le fichier du contrôleur existe
if (!file_exists($controllerFile)) {
    // Affiche une erreur claire et arrête le script
    http_response_code(404);
    die("Erreur 404 : Le contrôleur demandé n'existe pas. ($controllerFile)");
}

// Inclut le fichier du contrôleur
require_once $controllerFile;

// Vérifie que la classe existe
if (!class_exists($controllerClass)) {
    http_response_code(500);
    die("Erreur 500 : La classe du contrôleur '$controllerClass' n'existe pas.");
}

// Instancie le contrôleur
$controllerObj = new $controllerClass();

// Vérifie que la méthode action existe dans le contrôleur
if (!method_exists($controllerObj, $action)) {
    http_response_code(404);
    die("Erreur 404 : L'action '$action' n'existe pas dans le contrôleur '$controllerClass'.");
}

// Appelle la méthode action
$controllerObj->$action();
?>
