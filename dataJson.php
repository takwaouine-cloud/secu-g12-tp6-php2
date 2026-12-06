<?php
session_start();

$persons = $_SESSION['persons'] ?? [];
$lignes = count($persons);
$points = 0;

// Sum total points 
foreach ($persons as $p) {
    $points += (int)$p["points"];
}

$payload = [
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
];

$jsonOutput = json_encode($payload, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <pre id="json_output"><?= htmlspecialchars($jsonOutput) ?></pre>
    <div id="container_btn">
        <a href="index.php"><button type="button" class="btn-consol">Retour</button></a>
    </div>
</body>
</html>