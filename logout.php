<?php
// 1. Session start panni activate panrom
session_start();

// 2. Clear all session parameters 
$_SESSION = array();

// 3. Destroy session parameters from memory pool
session_destroy();

// 4. Clean-ah index.php (Login page)-ku redirect
header("Location: intex.php?success=Logged out successfully, Boss!");
exit();
?>