<?php


include "config.php";

if (isset($_POST['add'])){
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $price = isset($_POST['price']) ? trim($_POST['price']) : '';

    if ($name === '' || $description === '' || $price === '') {
        echo '<div style="color:red;text-align:center;margin-bottom:16px;">All fields are required.</div>';
        exit;
    }
    $name = mysqli_real_escape_string($conn, $name);
    $description = mysqli_real_escape_string($conn, $description);
    $price = mysqli_real_escape_string($conn, $price);
    mysqli_query($conn, "INSERT INTO product (name, description, price) VALUES ('$name', '$description', '$price')"); 
    header("Location: index.php");
    exit;
}
// update action
if (isset($_POST['update'])){
    $id = $_POST['id'];
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $price = isset($_POST['price']) ? trim($_POST['price']) : '';

    if ($name === '' || $description === '' || $price === '') {
        echo '<div style="color:red;text-align:center;margin-bottom:16px;">All fields are required.</div>';
        exit;
    }
    $name = mysqli_real_escape_string($conn, $name);
    $description = mysqli_real_escape_string($conn, $description);
    $price = mysqli_real_escape_string($conn, $price);
    mysqli_query($conn, "UPDATE product SET name='$name', description='$description', price='$price' WHERE id=$id"); 
    header("Location: index.php");
    exit;
}