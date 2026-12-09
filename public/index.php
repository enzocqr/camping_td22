<?php
require_once __DIR__ . '/../app/controllers/accueil.php';


$routes = [
    'accueil' => 'accueil',
];

$page = $_GET['page'] ?? 'accueil';

if (isset($routes[$page])) {
    $routes[$page]();
} else {
    http_response_code(404);
    echo 'Page introuvable';
}