<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/controllers/accueil.php';

$routes = [
    'accueil' => 'accueil',
];

$page = $_GET['page'] ?? 'accueil';

if (isset($routes[$page])) {
    $routes[$page]();
} elseif ($page === 'localisation') {
    require __DIR__ . '/../app/controllers/LocalisationController.php';
} elseif ($page === 'activites') {
    require __DIR__ . '/../app/controllers/ActivitesController.php';
} else {
    http_response_code(404);
    echo 'Page introuvable';
}