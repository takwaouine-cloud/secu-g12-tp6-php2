



<?php

$host = "localhost";
$user = "root";
$dbname = "db_persons";
$password = "";
$port = 3306;

$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn,$user,$password);

$stmt = $pdo->query("select * from person;");

?>

<table border="1">
    <?php
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    ?>
        <tr>
            <td><?php echo $row['nom']; ?></td>
            <td><?php echo $row['prenom']; ?></td>
            <td><?php echo $row['points']; ?></td>
        </tr>
    <?php
    }
    ?>
</table>
