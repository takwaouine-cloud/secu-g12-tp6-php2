<?php
// Start session to access and modify $_SESSION['persons'] — see lecture slide on PHP sessions
session_start();

// Check request method and non-empty fields — see lecture slide on $_POST & superglobals
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $points = $_POST["points"] ?? "";

    if ($nom !== "" && $prenom !== "" && $points !== "" && is_numeric($points)) {
        if (!isset($_SESSION['persons'])) {
            $_SESSION['persons'] = [];
        }

        // Append new associative array to session list — see lecture slide on array manipulation
        $_SESSION['persons'][] = [
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => (int)$points
        ];
    }
}

// Redirect back to index.php — see lecture slide on header() redirection
header("Location: index.php");
exit;