<?php
/**
 * fichier : data/affiche.php
 * Description : Représentations à l'affiche (spectacles et films)
 * Date : 02/07/2026
 * Auteur : Système de billetterie
 * 
 * Ce fichier retourne un tableau PHP contenant les représentations
 * avec titre, date, salle, description et prix.
 */

return [
    [
        'id'          => 1,
        'titre'       => 'Le Cid',
        'date'        => '2026-07-05 20:00',
        'salle'       => 'grande',
        'description' => 'Tragédie classique de Corneille, mise en scène moderne',
        'prix'        => 35.00,
    ],

    [
        'id'          => 2,
        'titre'       => 'La Belle et la Bête',
        'date'        => '2026-07-08 19:00',
        'salle'       => 'moyenne',
        'description' => 'Spectacle musical familial pour tous les âges',
        'prix'        => 28.00,
    ],

    [
        'id'          => 3,
        'titre'       => 'Jazz Night',
        'date'        => '2026-07-10 21:00',
        'salle'       => 'petite',
        'description' => 'Concert de jazz live avec le quartet de Nina Moreau',
        'prix'        => 22.00,
    ],

    [
        'id'          => 4,
        'titre'       => 'Les Misérables',
        'date'        => '2026-07-12 20:30',
        'salle'       => 'grande',
        'description' => 'Adaptation scénique du roman de Victor Hugo',
        'prix'        => 40.00,
    ],

    [
        'id'          => 5,
        'titre'       => 'Ciné-débat : Le Grand Chemin',
        'date'        => '2026-07-15 18:30',
        'salle'       => 'moyenne',
        'description' => 'Projection du film + débat avec le réalisateur',
        'prix'        => 15.00,
    ],
];