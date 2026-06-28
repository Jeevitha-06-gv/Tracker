<?php
// 1. Connection bridge-ah ulla kondu varom
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Form data extraction with basic sanitization
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation loop check
    if (empty($username) || empty($password)) {
        header("Location: register.php?error=All fields are required, Boss!");
        exit();
    }

    // 3. Cyber-Security Check: User already exist-ah nu paarkuroom
    $check_user = "SELECT id FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $check_user);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        // User already register panni iruntha back redirect matrix
        header("Location: register.php?error=Username already taken, Boss!");
        exit();
    }
    mysqli_stmt_close($stmt);

    // 4. Secure Encryption: Password Hash loop via Bcrypt algorithm
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // 5. Database Insertion using Prepared Statements (SQL Injection Protection)
    $insert_query = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);
    
    if (mysqli_stmt_execute($stmt)) {
        // Registration Success! Login page-ku redirect pannidalam
        header("Location: index.php?success=Account created successfully, Login here!");
        exit();
    } else {
        header("Location: register.php?error=Something went wrong. Try again!");
        exit();
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    header("Location: register.php");
    exit();
}
?>