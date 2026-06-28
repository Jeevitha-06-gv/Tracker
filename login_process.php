<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    if (empty($username) || empty($password)) {
        header("Location: intex.php?error=Please fill all fields, Boss!");
        exit();
    }
    $query = "SELECT id, username, password FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            header("Location: intex.php?error=Invalid Password, Boss!");
            exit();
        }
    } else {
        header("Location: intex.php?error=No user found with that username!");
        exit();
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    header("Location: intex.php");
    exit();
}
?>