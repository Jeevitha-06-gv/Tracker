<?php
// Database connection-ah ulla kondu varom
require_once 'db.php';

if (isset($_GET['id'])) {
    $expense_id = intval($_GET['id']);

    // Database-la irundhu particular row-ah thookura SQL Query
    $delete_query = "DELETE FROM expenses WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, "i", $expense_id);

    if (mysqli_stmt_execute($stmt)) {
        // Delete aayi mudichathum thirumba Dashboard-ke thooki adichidum
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting record, Boss!: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    header("Location: dashboard.php");
    exit();
}
?>