<?php
    $emplacements = [
        ['titre' => 'Emplacement tente', 'surface' => '120 m²', 'capacite' => "Jusqu'à 6 personnes", 'detail' => 'Ombragé, sol en herbe, électricité en option.', 'prix' => 24],
        ['titre' => 'Emplacement caravane', 'surface' => '120 m²', 'capacite' => "Jusqu'à 6 personnes", 'detail' => 'Borne électrique 10 A et point d\'eau à moins de 20 m.', 'prix' => 28],
        ['titre' => 'Emplacement confort', 'surface' => '140 m²', 'capacite' => "Jusqu'à 6 personnes", 'detail' => 'Électricité, arrivée d\'eau et évacuation sur l\'emplacement.', 'prix' => 34]
        ];

    $equipements = [
        'Sanitaires chauffés à moins de 50 m',
        'Bornes électriques 10 A',
        'Points d\'eau potable',
        'Barbecue collectif',
        'Laverie avec lave-linge et sèche-linge',
        'Wi-Fi gratuit près de l\'accueil'
        ];

    $infos = [
        'Arrivée à partir de 15 h, départ avant 11 h',
        'Une voiture par emplacement',
        'Animaux acceptés en laisse (3 € la nuit)',
        'Calme demandé de 22 h à 7 h'
        ];

ob_start();
require __DIR__ . '/../views/zone-campeurs.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';
