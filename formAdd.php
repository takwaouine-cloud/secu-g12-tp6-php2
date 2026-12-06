<?php
// Start session — see lecture slide on PHP sessions
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="form_container">
        <!-- Form submits data via POST to addPerson.php — see lecture slide on HTML forms & $_POST -->
        <form action="addPerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_nom">Nom:</label>
                <input type="text" id="form_nom" class="form_field" name="nom" required>
            </div>
            <div class="form_group">
                <label class="form_label" for="form_prenom">Prénom:</label>
                <input type="text" id="form_prenom" class="form_field" name="prenom" required>
            </div>
            <div class="form_group">
                <label class="form_label" for="form_points">Points:</label>
                <input type="number" id="form_points" class="form_field" name="points" required>
            </div>
            <div id="container_btn">
                <button type="submit" class="btn-add">Ajouter</button>
                <a href="index.php"><button type="button">Annuler</button></a>
            </div>
        </form>
    </div>
</body>
</html>