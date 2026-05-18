<?php
// ==========================================
// INCLUDE DATABASE CONNECTION
// ==========================================

// This gives access to:
// - Database connection ($conn)
// - Session variables
include "connectiondb.php";

// ==========================================
// SAVE LOGOUT HISTORY
// ==========================================

// Check if user is logged in
if(isset($_SESSION['user_id'])) {

    // Get current logged-in user ID
    $id = $_SESSION['user_id'];

    // Insert logout action into history logs
    mysqli_query($conn,
    "INSERT INTO activity_logs(user_id, action)
    VALUES('$id', 'Logged out')");
}

// ==========================================
// DESTROY SESSION
// ==========================================

// Remove all session data
session_destroy();

// ==========================================
// REDIRECT TO LOGIN PAGE
// ==========================================

// Send user back to login page
header("Location: login.php");
?>