<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $points = $_POST["points"] ?? "";
    
    if ($nom !== "" && $prenom !== "" && $points !== "" && is_numeric($points)) {
        if (!isset($_SESSION['persons'])) {
            $_SESSION['persons'] = [];
        }

        $_SESSION['persons'][] = [
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => (int)$points
        ];
    }
}

header("Location: index.php");
exit;