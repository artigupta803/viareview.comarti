<?php
session_start();
include "../../database/config.php"; // Database Connection

if (isset($_GET["token"])) {
    $token = $_GET["token"];
    
    // Token को user टेबल से चेक करें
    $query = "SELECT email FROM user WHERE reset_token = ? AND token_expiry > NOW()";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['reset_token'] = $token;
        echo "Token is valid! You can reset your password now.";
    } else {
        echo "Invalid or expired token!";
    }
} else {
    echo "No token provided!";
}
?>
