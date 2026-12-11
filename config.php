<?php


function creeSalle(array $representation, array $salle)
{
    $salle = $salle[$representation['salle']];
    $places = genererPlaces($salle);

    $sections = [];
    foreach ($places as $place) {
        $sections[$place['section']][$place['rangee']][] = $place;
    }



    foreach ($sections as $nomSection => $rangees) {
        echo "<h2>$nomSection</h2>";

        foreach ($rangees as $numRangee => $placesRangee) {
            echo "<div class='d-flex justify-content-center gap-1 mb-2'>";

            foreach ($placesRangee as $place) {
                $classe = $place['etat'] === 'libre' ? 'bg-secondary' : 'bg-danger';

                echo "<button
                    class='$classe border text-center px-2 place-btn'
                    data-id='{$place['id']}'
                    data-section='{$place['section']}'
                    data-rangee='{$place['rangee']}'
                    data-place='{$place['place']}'
                    data-prix='{$place['prix']}'
                    data-etat='{$place['etat']}'>
                    x
                </button>";
            }

            echo "</div>";
        }
    }
}


function genererPlaces(array $salle): array
{
    $places = [];

    foreach ($salle['sections'] as $nomSection => $section) {
        for ($i = 1; $i <= $section['rangees']; $i++) {
            for ($j = 1; $j <= $section['placesParRangee']; $j++) {
                $id = "$nomSection-$i-$j";

                $places[$id] = [
                    "id"      => $id,
                    "section" => $nomSection,
                    "rangee"  => $i,
                    "place"   => $j,
                    "prix"    => $section['prix'],
                    "etat"    => "libre",
                    "nom"     => null,
                ];
            }
        }
    }
    return $places;
}

function affichePiece(array $a_affiches, array $salle)
{
?>
    <div class="row">
        <?php foreach ($a_affiches as $affiche) : ?>
            <div class="col-md-4 my-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><?= htmlspecialchars($affiche['titre']) ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <?php echo 'Description'; ?>
                            <?= htmlspecialchars($affiche['description']) ?>
                        </p>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item">
                                <strong>Date :</strong><br> <?= htmlspecialchars($affiche['date']) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Salle :</strong> <?= htmlspecialchars($salle[$affiche['salle']]['nom']) ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Prix :</strong> <?= htmlspecialchars($affiche['prix']) ?>
                            </li>
                        </ul>
                        <a href="reserve.php?representation=<?= htmlspecialchars($affiche['id']) ?>" class="btn btn-danger w-100">Réserver</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php
}
