<?php
    $hebergements = [
        ['titre' => 'Chalet 4 personnes', 'surface' => '35 m²', 'capacite' => '2 chambres, 4 personnes', 'detail' => 'Cuisine équipée, salle d\'eau et terrasse couverte.', 'prix' => 89],
        ['titre' => 'Mobil-home 6 personnes', 'surface' => '40 m²', 'capacite' => '3 chambres, 6 personnes', 'detail' => 'Cuisine équipée, salon et terrasse avec salon de jardin.', 'prix' => 109],
        ['titre' => 'Mobil-home premium', 'surface' => '45 m²', 'capacite' => '3 chambres, 6 personnes', 'detail' => 'Climatisation, deux salles d\'eau et lave-vaisselle.', 'prix' => 129]
        ];

    $equipements = [
        'Cuisine équipée (plaques, four, réfrigérateur)',
        'Terrasse avec salon de jardin',
        'Télévision',
        'Place de parking devant l\'hébergement',
        'Linge de lit en option (12 € par lit)',
        'Ménage de fin de séjour en option (60 €)'
        ];

    $proximite = [
        ['titre' => 'Aire de jeux', 'texte' => 'Toboggans et balançoires pour les 3 à 12 ans, au cœur de la zone.'],
        ['titre' => 'Piscine chauffée', 'texte' => 'Avec un bassin pour les enfants, à deux minutes à pied.'],
        ['titre' => 'Plage du lac', 'texte' => 'Baignade surveillée en juillet et août.']
        ];

    $infos = [
        'Arrivée à partir de 15 h, départ avant 11 h',
        'En juillet et août, location à la semaine du samedi au samedi',
        'Caution de 300 € à l\'arrivée',
        'Lits bébé et chaises hautes prêtés sur demande'
        ];

ob_start();
require __DIR__ . '/../views/zone-famille.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
