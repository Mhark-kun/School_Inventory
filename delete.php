<?php
// Include database connection
include "connectiondb.php";

// Get item ID from URL
$id = $_GET['id'];

// ==========================================
// ADMIN SECURITY
// ==========================================

// Check if logged-in user is admin
if($_SESSION['role'] != 'admin') {

    // Stop the page
    die("Access Denied");
}

// ==========================================
// SAVE DELETE HISTORY
// ==========================================

// Current user ID
$user = $_SESSION['user_id'];

// Save action into history logs
mysqli_query($conn,
"INSERT INTO activity_logs(user_id, action)
VALUES('$user', 'Deleted a supply')");

// ==========================================
// DELETE ITEM
// ==========================================

// Delete selected record
mysqli_query($conn,
"DELETE FROM supplies WHERE id=$id");

// Redirect back to homepage
header("Location: index.php");
?>