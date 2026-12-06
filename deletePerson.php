<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $rowNumber = (int)$_POST["id"];
    $index = $rowNumber - 1;

    if (isset($_SESSION['persons'][$index])) {
        unset($_SESSION['persons'][$index]);
        $_SESSION['persons'] = array_values($_SESSION['persons']);
    }
}

header("Location: index.php");
exit;