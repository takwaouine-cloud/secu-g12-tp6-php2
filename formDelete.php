<?php
// Start session — see lecture slide on PHP sessions
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="form_container">
        <!-- Form sends row number / id via POST to deletePerson.php — see lecture slide on forms -->
        <form action="deletePerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_id">N° (ID) de la ligne à supprimer:</label>
                <input type="number" id="form_id" class="form_field" name="id" min="1" required>
            </div>
            <div id="container_btn">
                <button type="submit" class="btn-del">Supprimer</button>
                <a href="index.php"><button type="button">Annuler</button></a>
            </div>
        </form>
    </div>
</body>
</html>