


<?php
$nom = $_POST['valNom'];
$prenom = $_POST['valPrenom'];
$points = $_POST['valPoints'];

$host = 'localhost';
$user = 'root';
$dbname = 'db_persons';
$password = '';
$port = 3306;

$dsn = "mysql:host=$host;dbname=$dbname;port=$port";
$pdo = new PDO($dsn, $user, $password);

$sql = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    "nom" => $nom,
    "prenom" => $prenom,
    "points" => $points
]);

header("Location: Index.php");
?>
