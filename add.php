<?php
// ==========================================
// INCLUDE DATABASE CONNECTION
// ==========================================
include "connectiondb.php";

// ==========================================
// LOGIN PROTECTION
// ==========================================

if(!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

// ==========================================
// SAVE ITEM
// ==========================================

if(isset($_POST['save'])) {

    // Get form data
    $item = $_POST['item'];
    $category = $_POST['category'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];

    // Insert into database
    mysqli_query($conn, "

        INSERT INTO supplies
        (item_name, category, quantity, price)

        VALUES
        ('$item','$category','$qty','$price')

    ");

    // Save history log
    $user = $_SESSION['user_id'];

    mysqli_query($conn,
    "INSERT INTO activity_logs(user_id, action)
    VALUES('$user', 'Added new supply')");

    // Redirect
    header("Location: index.php");

    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Supply</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

</head>
<body>

<!-- ==========================================
     FORM CONTAINER
========================================== -->

<div class="auth-container">

    <div class="auth-card">

        <!-- Page Title -->
        <h2>Add School Supply</h2>

        <!-- ==========================================
             ADD FORM
        ========================================== -->

        <form method="POST">

            <!-- Item Name -->
            <label>Item Name</label>

            <input
                type="text"
                name="item"
                placeholder="Enter item name"
                required
            >

            <!-- Category -->
            <label>Category</label>

            <input
                type="text"
                name="category"
                placeholder="Enter category"
                required
            >

            <!-- Quantity -->
            <label>Quantity</label>

            <input
                type="number"
                name="quantity"
                placeholder="Enter quantity"
                required
            >

            <!-- Price -->
            <label>Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                placeholder="Enter price"
                required
            >

            <!-- Save Button -->
            <button name="save">

                Save Supply

            </button>

        </form>

        <br>

        <!-- Back Button -->
        <a href="index.php" class="add-btn">

            Back to Dashboard

        </a>

    </div>

</div>

</body>
</html>