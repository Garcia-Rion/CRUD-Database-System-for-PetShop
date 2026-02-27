<!DOCTYPE html>
<html lang= "en">
    <head >
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Pet/Product</title>
        <link rel="stylesheet" href="style.css">
    </head>

<body>
    <div class="wrapper">
        <div class="form-wrapper modern-form">
            <a href="index.php" class="back-link">&larr; Back to Home</a>
            <h1 class="form-title">Add Pet/Product</h1>
            <form action="action.php" method="post" autocomplete="off">
                <div class="modern-input">
                    <input type="text" name="name" id="name" placeholder="Pet/Product Name" value="" required>
                </div>
                <div class="modern-input">
                    <textarea name="description" id="description" rows="3" placeholder="Description" required></textarea>
                </div>
                <div class="modern-input">
                    <input type="number" name="price" id="price" min="0" step="0.01" placeholder="Price ($)" value="" required>
                </div>
                <div class="modern-btn-box">
                    <button type="submit" name="add" class="modern-btn-submit">Add Product</button>
                    <button type="reset" class="modern-btn-clear">Clear</button>
                </div>
            </form>
        </div>
    </div>

<?php
include "config.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['productname']) ? trim($_POST['productname']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $price = isset($_POST['price']) ? trim($_POST['price']) : '';

    if ($name === '' || $description === '' || $price === '') {
        echo '<div style="color:red;text-align:center;margin-bottom:16px;">All fields are required.</div>';
    } else {
        $name = mysqli_real_escape_string($conn, $name);
        $description = mysqli_real_escape_string($conn, $description);
        $price = mysqli_real_escape_string($conn, $price);
        $sql = "INSERT INTO product (name, description, price) VALUES ('$name', '$description', '$price')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
            exit();
        } else {
            echo '<div style=\"color:red;text-align:center;margin-bottom:16px;\">Error: ' . mysqli_error($conn) . '</div>';
        }
    }
}
?>

            <form action="action.php" method="post" autocomplete="off">
                <div class="modern-input">
                    <input type="text" name="name" id="name" placeholder="Pet/Product Name" value="" required>
                </div>
                <div class="modern-input">
                    <textarea name="description" id="description" rows="3" placeholder="Description" required></textarea>
                </div>
                <div class="modern-input">
                    <input type="number" name="price" id="price" min="0" step="0.01" placeholder="Price ($)" value="" required>
                </div>
                <div class="modern-btn-box">
                    <button type="submit" name="add" class="modern-btn-submit">Add Product</button>
                    <button type="reset" class="modern-btn-clear">Clear</button>
                </div>
            </form>
        </div>
    </div>

<!-- Remove PHP insert logic from here, handled in action.php -->