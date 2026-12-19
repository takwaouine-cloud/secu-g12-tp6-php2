

<?php
$id = $_POST['valid'];

$host = 'localhost';
$user = 'root';
$dbname = 'db_persons';
$password = '';
$port = 3306;

$dsn = "mysql:host=$host;dbname=$dbname;port=$port";
$pdo = new PDO($dsn, $user, $password);

$sql = "DELETE FROM person WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    "id" => $id
]);

header("Location: Index.php");
?>