<?php
// Start session — see lecture slide on PHP sessions
session_start();

// Process deletion by 1-based row number ("id") — see lecture slide on $_POST & array functions
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $rowNumber = (int)$_POST["id"];
    $index = $rowNumber - 1;

    if (isset($_SESSION['persons'][$index])) {
        unset($_SESSION['persons'][$index]);
        // Re-index array so row numbers stay sequential — see lecture slide on array_values
        $_SESSION['persons'] = array_values($_SESSION['persons']);
    }
}

// Redirect back to index.php — see lecture slide on header() redirection
header("Location: index.php");
exit;