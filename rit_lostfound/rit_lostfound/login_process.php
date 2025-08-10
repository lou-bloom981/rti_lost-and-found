<?php
require 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Prepare statement to check user
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // ✅ Login success
                $_SESSION["email"] = $email;
                $_SESSION["user_logged_in"] = true;
                header("Location: index.php");
                exit;
            } else {
                // ❌ Wrong password
                header("Location: login.php?error=pass");
                exit;
            }
        } else {
            // ❌ User not found
            header("Location: login.php?error=user");
            exit;
        }

        $stmt->close();
    } else {
        echo "❌ SQL error: " . $conn->error;
    }

    $conn->close();
}
?>
