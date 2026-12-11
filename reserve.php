<?php

/**reserve.php : plan de salle et réservation

Cette page travaille toujours sur une représentation reçue en paramètre (?representation=...). Elle affiche le plan de la salle de cette représentation avec ses disponibilités, et réserve une place pour elle.

Une représentation valide d'abord
Avant tout, validez que l’identifiant de représentation reçu existe. Sans représentation valide, on ne montre pas de plan : on renvoie vers l’accueil. La réservation n’a de sens que rattachée à une représentation précise.

Plan de salle et sélection. La page affiche le plan : les places, regroupées par section et par rangée, avec une distinction visuelle claire entre libre et réservée.

Une place libre est cliquable et affiche le formulaire de réservation pour la représentation et l’identifiant de la place.

Une place réservée n’est pas cliquable (affichez-la grisée, désactivée).

Le formulaire demande au moins le nom et le courriel de la personne.

Validation, réservation et mise à jour des disponibilités. À la soumission (POST), vous validez côté serveur : champs obligatoires non vides, courriel valide, place toujours libre.

Si des erreurs existent, réaffichez le formulaire avec les messages, en conservant la saisie (échappée avec htmlspecialchars).

Si tout est valide, marquez la place comme reserve dans cette représentation, enregistrez le nom, mettez à jour l’état, puis affichez une confirmation. Le plan de salle doit refléter la nouvelle disponibilité.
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


    <main class="container mt-5 text-center">
        <?php
        $representation = null;
        foreach ($a_affiches as $affiche) {
            if ($affiche['id'] == $_GET['representation']) {
                $representation = $affiche;
                break;
            }
        }

        if ($representation === null) {
            header("Location: http://127.0.0.1/erable/");
            exit;
        }

        creeSalle($representation, $salle);

        ?>
    </main>


    <div class="modal fade" id="modalPlace" tabindex="-1" aria-labelledby="modalPlaceLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formReservation" method="POST" action="#">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPlaceLabel">Réservation de place</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <p class="mb-1"><strong>Section :</strong> <span id="placeSection"></span></p>
                            <p class="mb-1"><strong>Rangée :</strong> <span id="placeRangee"></span></p>
                            <p class="mb-1"><strong>Place :</strong> <span id="placePlace"></span></p>
                            <p class="mb-1"><strong>Prix :</strong> <span id="placePrix"></span> $</p>
                            <p class="mb-1"><strong>État :</strong> <span id="placeEtat"></span></p>
                        </div>

                        <input type="hidden" id="placeId" name="place_id">

                        <hr>

                        <!-- Formulaire client -->
                        <div class="mb-3">
                            <label for="nomClient" class="form-label">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nomClient" name="nom" required>
                        </div>

                        <div class="mb-3">
                            <label for="courrielClient" class="form-label">Courriel <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="courrielClient" name="courriel" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Réserver</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <footer>
        <p>&copy; <?php echo date("Y"); ?> - Tous droits réservés</p>
    </footer>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.place-btn').forEach(el => {
            const section = el.getAttribute('data-section');
            const rangee = el.getAttribute('data-rangee');
            const place = el.getAttribute('data-place');
            const prix = el.getAttribute('data-prix');
            const etat = el.getAttribute('data-etat');
            const id = el.getAttribute('data-id');

            // Popover au survol
            const popover = new bootstrap.Popover(el, {
                html: true,
                trigger: 'hover',
                title: `Section ${section}`,
                content: `
            Rangée : ${rangee}<br>
            Place : ${place}<br>
            Prix : ${prix} $<br>
            État : ${etat}`
            });

            // Modal au clic
            el.addEventListener('click', function() {
                popover.hide();

                // Remplir les champs du modal
                document.getElementById('placeId').value = id;
                document.getElementById('placeSection').textContent = section;
                document.getElementById('placeRangee').textContent = rangee;
                document.getElementById('placePlace').textContent = place;
                document.getElementById('placePrix').textContent = prix;
                document.getElementById('placeEtat').textContent = etat;

                // Ouvrir le modal
                const modalPlace = new bootstrap.Modal(document.getElementById('modalPlace'));
                modalPlace.show();
            });
        });
    </script>
</body>

</html>