<?php
    $activites = [
        ['titre' => 'Piscine chauffée', 'texte' => 'Ouverte de mai à septembre, avec un bassin pour les enfants.'],
        ['titre' => 'Plage du lac', 'texte' => 'Baignade surveillée en juillet et août, avec un ponton pour pêcher.'],
        ['titre' => 'Aire de jeux', 'texte' => 'Toboggans et balançoires pour les enfants de 3 à 12 ans.'],
        ['titre' => 'Randonnées et vélo', 'texte' => 'Cinq circuits balisés au départ du camping, de 4 à 25 km.'],
        ['titre' => 'Pétanque et ping-pong', 'texte' => 'Terrain et tables en accès libre, matériel prêté sur demande.'],
        ['titre' => 'Soirées du mardi', 'texte' => 'Concert ou quiz en juillet et août, sur la place du camping.']
        ];

ob_start();
require __DIR__ . '/../views/activites.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';