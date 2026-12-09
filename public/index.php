<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$page = $_GET['page'] ?? 'accueil';
if ($page === 'localisation') {
    require __DIR__ . '/../app/controllers/LocalisationController.php';
}
