<?php
// ==========================================
// INCLUDE DATABASE CONNECTION
// ==========================================

// This gives access to:
// - Database connection ($conn)
// - Session variables
include "connectiondb.php";

// ==========================================
// CHECK IF REGISTER BUTTON WAS CLICKED
// ==========================================

if(isset($_POST['register'])) {

    // ==========================================
    // GET FORM DATA
    // ==========================================

    // Full name input
    $fullname = $_POST['fullname'];

    // Username input
    $username = $_POST['username'];

    // Encrypt password for security
    // password_hash converts password into encrypted format
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    // Get selected role
    // Possible values:
    // - admin
    // - staff
    $role = $_POST['role'];

    // ==========================================
    // INSERT USER INTO DATABASE
    // ==========================================

    mysqli_query($conn, "

        INSERT INTO users
        (fullname, username, password, role)

        VALUES
        ('$fullname', '$username', '$password', '$role')

    ");

    // ==========================================
    // REDIRECT TO LOGIN PAGE
    // ==========================================

    header("Location: login.php");

    // Stop script
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

    <!-- Browser title -->
    <title>Register</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">

</head>
<body>

<!-- ==========================================
     REGISTER FORM
========================================== -->

<form method="POST">

    <!-- Page title -->
    <h2>Register Account</h2>

    <!-- Full Name -->
    <label>Full Name</label>

    <input
        type="text"
        name="fullname"
        required
    >

    <br><br>

    <!-- Username -->
    <label>Username</label>

    <input
        type="text"
        name="username"
        required
    >

    <br><br>

    <!-- Password -->
    <label>Password</label>

    <input
        type="password"
        name="password"
        required
    >

    <br><br>

    <!-- ==========================================
     ROLE SELECTION
========================================== -->

<label>Role</label>

<select name="role" required>

    <option value="">
        Select Role
    </option>

    <option value="staff">
        Staff
    </option>

    <option value="admin">
        Admin
    </option>

</select>

<br><br>

    <!-- Register Button -->
    <button name="register">

        Register

    </button>

    <br><br>

    <!-- Login Link -->
    <a href="login.php">

        Already have an account?

    </a>

</form>

</body>
</html>