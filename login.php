<?php
// ==========================================
// INCLUDE DATABASE CONNECTION
// ==========================================
include "connectiondb.php";

// ==========================================
// CHECK IF LOGIN BUTTON WAS CLICKED
// ==========================================

if(isset($_POST['login'])) {

    // Get username and password from form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ==========================================
    // FIND USER USING USERNAME
    // ==========================================

    $result = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

    // Convert result into associative array
    $user = mysqli_fetch_assoc($result);

    // ==========================================
    // VERIFY PASSWORD
    // ==========================================

    // Check if:
    // 1. User exists
    // 2. Password is correct
    if($user && password_verify($password, $user['password'])) {

        // ==========================================
        // SAVE USER DATA INTO SESSION
        // ==========================================

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];

        // ==========================================
        // SAVE LOGIN HISTORY
        // ==========================================

        mysqli_query($conn,
        "INSERT INTO activity_logs(user_id, action)
        VALUES('{$user['id']}', 'Logged in')");

        // ==========================================
        // REDIRECT TO DASHBOARD
        // ==========================================

        header("Location: index.php");

        exit();

    } else {

        // Error message
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <!-- Browser title -->
    <title>Login</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">

</head>
<body>

<!-- ==========================================
     LOGIN CONTAINER
========================================== -->

<div class="auth-container">

    <div class="auth-card">

        <!-- Login Title -->
        <h2>Login Account</h2>

        <!-- Error Message -->
        <?php if(isset($error)) { ?>

            <div class="error-message">
                <?= $error ?>
            </div>

        <?php } ?>

        <!-- ==========================================
             LOGIN FORM
        ========================================== -->

        <form method="POST">

            <!-- Username -->
            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Enter username"
                required
            >

            <!-- Password -->
            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <!-- Login Button -->
            <button name="login">

                Login

            </button>

        </form>

        <!-- Register Link -->
        <p>

            Don't have an account?

            <a href="register.php">

                Register Here

            </a>

        </p>

    </div>

</div>

</body>
</html>