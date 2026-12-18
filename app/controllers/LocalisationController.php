<?php
    $points = [
        ['nom' => 'Entrée', 'type' => 'service', 'x' => 52, 'y' => 80],
        ['nom' => 'Accueil', 'type' => 'service', 'x' => 58, 'y' => 77],
        ['nom' => 'Sanitaires', 'type' => 'service', 'x' => 50, 'y' => 47],
        ['nom' => 'Emplacements tentes', 'type' => 'hebergement', 'x' => 62, 'y' => 26],
        ['nom' => 'Chalets', 'type' => 'hebergement', 'x' => 37, 'y' => 8],
        ['nom' => 'Mobil-homes', 'type' => 'hebergement', 'x' => 80, 'y' => 50],
        ['nom' => 'Piscine', 'type' => 'loisir', 'x' => 66, 'y' => 50],
        ['nom' => 'Aire de jeux', 'type' => 'loisir', 'x' => 31, 'y' => 30],
        ['nom' => 'Plage', 'type' => 'loisir', 'x' => 19, 'y' => 38],
        ['nom' => 'Ponton', 'type' => 'loisir', 'x' => 14, 'y' => 32]
        ];

ob_start();
require __DIR__ . '/../views/localisation.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';