<?php
// Session handling — see lecture slide on PHP sessions
session_start();

// Initialize default associative array $persons if not yet in session — see lecture slide on arrays & $_SESSION
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}

$persons = $_SESSION['persons'];

// Calculate number of rows and total points dynamically — see lecture slide on loops / array functions
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points += (int)$p["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 6 - CRUD Persons (PHP)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table>
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                    <th class="col_chkbox">Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through $persons to render rows with dynamic row numbers — see lecture slide on foreach loops
                $num = 0;
                foreach ($persons as $index => $person):
                    $num++;
                ?>
                <tr class="row">
                    <td class="col_number"><?= $num ?></td>
                    <td class="col_text"><?= htmlspecialchars($person["nom"]) ?></td>
                    <td class="col_text"><?= htmlspecialchars($person["prenom"]) ?></td>
                    <td class="col_number"><?= (int)$person["points"] ?></td>
                    <td class="col_chkbox">
                        <input type="checkbox" name="selected[]" value="<?= $index ?>">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="container_summary">
        <p id="p1"><?= $lignes ?> ligne(s)</p>
        <p id="p2"></p>
        <p id="p3">Total point(s)= <?= $points ?></p>
    </div>

    <div id="container_btn">
        <a href="formAdd.php"><button type="button" class="btn-add">Ajouter</button></a>
        <a href="formDelete.php"><button type="button" class="btn-del">Supprimer</button></a>
        <a href="dataJson.php"><button type="button" class="btn-consol">Console Tableau</button></a>
    </div>
</body>
</html>