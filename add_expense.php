<?php
// 1. Connection server bridge setup
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 2. Data input parameters allocation
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['date'];

    // 3. Core SQL Database Insertion String Execution Block
    $insert_sql = "INSERT INTO expenses (amount, category, date) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($stmt, "dss", $amount, $category, $date);
    
    if (mysqli_stmt_execute($stmt)) {
        // SUCCESS LOOP: Microsecond redirection straight back to Dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error saving data, Boss!: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    header("Location: dashboard.php");
    exit();
}
?>