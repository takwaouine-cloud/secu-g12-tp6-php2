


<?php
$host = 'localhost';
$user = 'root';
$dbname = 'db_persons';
$password = '';
$port = 3306;

$dsn = "mysql:host=$host;dbname=$dbname;port=$port";
$pdo = new PDO($dsn, $user, $password);

$rows = $pdo->query("SELECT * FROM person")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows);
?>