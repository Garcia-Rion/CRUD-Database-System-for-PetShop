<?php

include "config.php";
$query = mysqli_query($conn, "SELECT * FROM product");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetShop Online Store</title>
    <link rel="stylesheet" href="style.css">
</head>             
<body>
    <div class="container">
        <h1>🐾 Pet Store Database</h1>
        <nav style="margin-bottom: 20px;">
            <a href="add.php">Add Product</a>
        </nav>
        <table>
            <tr>
                <th>No.</th>
                <th>Pet/Product</th>
                <th>Description</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>

            <?php


            $no = 1;
            while ($product = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $product['name'] ?></td>
                <td><?= $product['description'] ?></td>
                <td><?= $product['price'] ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="edit.php?id=<?= $product['id'] ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $product['id'] ?>" class="btn-delete">Delete</a>
                     </div>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>
</body>
</html> 