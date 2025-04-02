<?php
session_start();
include "../../database/config.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST["token"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    // Passwords match validation
    if ($new_password !== $confirm_password) {
        die("Passwords do not match!");
    }

    // Validate Password Strength
    if (strlen($new_password) < 8) {
        die("Password must be at least 8 characters long!");
    }

    // Hashed password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Token validation and email fetch from user table
    $query = "SELECT email FROM user WHERE reset_token = ? AND token_expiry > NOW()";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $email = $row["email"];

        // Update password in user table
        $update_query = "UPDATE user SET password = ?, reset_token=NULL, token_expiry=NULL WHERE email = ?";
        $update_stmt = $con->prepare($update_query);
        $update_stmt->bind_param("ss", $hashed_password, $email);

        if ($update_stmt->execute()) {
            echo "Password has been reset successfully!";
        } else {
            echo "Something went wrong!";
        }
    } else {
        echo "Invalid or expired token!";
    }
} else {
    echo "Invalid request!";
}
?>
