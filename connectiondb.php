<?php
// ==========================================
// DATABASE CONNECTION + SESSION
// ==========================================

// Connect to MySQL database
// Parameters:
// localhost = server
// root = MySQL username
// "" = MySQL password (empty in XAMPP default)
// school_inventory = database name
$conn = mysqli_connect("localhost", "root", "", "school_inventory");

// Check if connection failed
if (!$conn) {

    // Stop the program and show message
    die("Database Connection Failed");
}

// Start session
// Session is used for login system
session_start();
?>