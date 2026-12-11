<?php

/**
 * index.php : accueil et pièces à l’affiche
 * La page d’accueil présente les pièces à l’affiche et constitue le point d’entrée de la plateforme. C’est elle qui choisit la représentation pour laquelle on réservera.
 *
 * Présenter les représentations à l’affiche : pour chacune, un titre, une courte description, sa date et la salle concernée.
 *
 * Pour chaque représentation, offrir un lien « Réserver une place » vers reserve.php, en transportant l’identifiant de la représentation :

 * <a href="reserve.php?representation=erabliere-2026-05-01">Réserver une place</a>

 * Astuce
 * Les représentations à l’affiche peuvent vivre dans data/affiche.php (titre, date, salle), au même titre que la configuration de la salle dans data/salle.php.
 */

$a_affiches = require_once 'data/affiche.php';
$salle = require_once 'data/salle.php';
$config = require_once  'config.php';


//variables
$titre = "Ma page web";

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titre; ?></title>

    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <header class="navbar">
        <h1><?php echo $titre; ?></h1>
    </header>

    <main class="container mt-5">
        <?php affichePiece($a_affiches, $salle); ?>
    </main>




    <footer>
        <p>&copy; <?php echo date("Y"); ?> - Tous droits réservés</p>
    </footer>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>