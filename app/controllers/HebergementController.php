<?php
    $zones = [
        ['nom' => 'Zone campeurs', 'classe' => 'zone-campeurs', 'titre' => 'Tentes et caravanes', 'texte' => 'Emplacements ombragés de 120 m², avec électricité et point d\'eau.', 'prix' => 24, 'page' => 'zone-campeurs'],
        ['nom' => 'Zone famille', 'classe' => 'zone-famille', 'titre' => 'Chalets et mobil-homes', 'texte' => 'De 4 à 6 personnes, avec terrasse et cuisine équipée.', 'prix' => 89, 'page' => 'zone-famille']
        ];

ob_start();
require __DIR__ . '/../views/hebergement.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
