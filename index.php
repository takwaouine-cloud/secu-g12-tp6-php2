<?php
$host = 'localhost';
$user = 'root';
$dbname = 'db_persons';
$password = '';
$port = 3306;

$dsn = "mysql:host=$host;dbname=$dbname;port=$port";
$pdo = new PDO($dsn, $user, $password);

$personnes = $pdo->query("SELECT * FROM person")->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($personnes as $p) {
    $total += $p['points'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Index</title>
    <style>
        *{font-family: "Helvetica Neue", Arial, sans-serif;}
        table { border-collapse: collapse; width: 700px; }
        th { background: #1f78c1; color: white; padding: 6px; border: 1px solid #ccc; }
        td { padding: 6px; border: 1px solid #ccc; }
        p{ margin-top : 0px; width: 690px; height:30px; padding: 5px; background-color : rgb(202, 202, 202);}
        .btns { margin-top: 10px; }
        .btns a, .btns button { padding: 6px 10px; color: white; text-decoration: none; border: none; cursor: pointer; border-radius : 5px;}
        .add { background: green; }
        .edit { background: #333; }
        .del { background: red; }
        .cons { background: orange; }
    </style>
</head>
<body>

<table>
    <tr>
        <th>N°</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Points</th>
    </tr>
    <?php foreach ($personnes as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['nom'] ?></td>
        <td><?= $p['prenom'] ?></td>
        <td><?= $p['points'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<p><?= count($personnes) ?> ligne(s) — Total point(s)= <?= $total ?></p>

<div class="btns">
    <button class="cons" onclick="showConsole()">Console Tableau</button>
    <a class="del" href="formDelete.php">Supprimer</a>
    <a class="edit" href="formUpdate.php">Modifier</a>
    <a class="add" href="formAdd.php">Ajouter</a>
</div>

<pre id="out"></pre>


<script>
function showConsole() {
    fetch("dateJson.php")
        .then(r => r.json())
        .then(data => {
            console.log(data);
            document.getElementById("out").textContent = JSON.stringify(data, null, 2);
        });
}
</script>

</body>
</html>