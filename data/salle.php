<?php
/**
 * fichier : data/salle.php
 * Description : Configuration des salles du cinéma/théâtre
 * Date : 02/07/2026
 * Auteur : Système de billetterie
 * 
 * Ce fichier retourne un tableau PHP contenant la configuration
 * de chaque salle (capacité, disposition des sièges, etc.)
 */

return [
    'petite' => [
        'id'          => 'petite',
        'nom'         => 'Salle Pablo Picasso',
        'description' => 'Petite salle intimiste avec vue scène rapprochée',
        'sections' => [
            'Parterre' => ['rangees' => 5, 'placesParRangee' => 10, 'prix' => 40.00],
        ],
    ],

    'moyenne' => [
        'id'          => 'moyenne',
        'nom'         => 'Salle Lumière',
        'description' => 'Salle polyvalente, scène et écran',
        'sections' => [
            'Parterre'  => ['rangees' => 8, 'placesParRangee' => 15, 'prix' => 56.00],
            'Mezzanine' => ['rangees' => 4, 'placesParRangee' => 15, 'prix' => 40.00],
        ],
    ],

    'grande' => [
        'id'          => 'grande',
        'nom'         => 'Salle Jean Renoir',
        'description' => 'Grande salle de spectacle avec balkon',
        'sections' => [
            'Parterre'  => ['rangees' => 12, 'placesParRangee' => 25, 'prix' => 75.00],
            'Mezzanine' => ['rangees' => 5,  'placesParRangee' => 25, 'prix' => 55.00],
            'Balcon'    => ['rangees' => 3,  'placesParRangee' => 25, 'prix' => 40.00],
        ],
    ],
];