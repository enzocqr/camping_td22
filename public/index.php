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
<<<<<<< HEAD
} elseif ($page === 'hebergement' || $page === 'hebergements') {
    require __DIR__ . '/../app/controllers/HebergementController.php';
} elseif ($page === 'zone-famille') {
    require __DIR__ . '/../app/controllers/ZoneFamilleController.php';
} elseif ($page === 'zone-campeurs' || $page === 'zone-campeur') {
    require __DIR__ . '/../app/controllers/ZoneCampeursController.php';
} else {
    http_response_code(404);
    echo 'Page introuvable';
=======
} else {
    http_response_code(404);
    $content = '<h1>Page introuvable</h1><p>Cette page arrive bientôt.</p>';
    require __DIR__ . '/../app/views/layout/main.php';
>>>>>>> c0224441de2db8c9188e9b562489baf9aba66585
}