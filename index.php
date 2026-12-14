
<?php
// index.php — front controller

require_once __DIR__ . '/controllers/LivreController.php';

// Table de routage : action => méthode HTTP attendue
$routes = [
    'liste' => 'GET',
    'formulaire' => 'GET',
    'enregistrer' => 'POST',
    'supprimer' => 'POST',
];

$action = $_GET['action'] ?? 'liste';

$methode = $_SERVER['REQUEST_METHOD'];

if (!array_key_exists($action, $routes)) {
    http_response_code(404);
    exit('Page introuvable');
}

if ($routes[$action] !== $methode) {
    http_response_code(405);
    exit('Méthode non autorisée');
}

try {
    $controleur = new LivreController();

    $controleur->$action();

} catch (PDOException $e) {

    http_response_code(500);

    exit('Erreur de base de données : ' .
         htmlspecialchars($e->getMessage()));
}
