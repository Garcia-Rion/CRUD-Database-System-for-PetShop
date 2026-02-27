<?php

include "config.php";


$id = isset($_GET['id']) ? $_GET['id'] : '';
$product = [
    'name' => '',
    'description' => '',
    'price' => ''
];
if ($id !== '') {
    $query = mysqli_query($conn, "SELECT * FROM product WHERE id = $id");
    if ($query && mysqli_num_rows($query) > 0) {
        $product = mysqli_fetch_assoc($query);
    }
}

?>

<!DOCTYPE html>
<html lang= "en">
    <head >
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Pet/Product</title>
        <link rel="stylesheet" href="style.css">
    </head>

<body>
    <div class="wrapper">
        <div class="form-wrapper modern-form">
            <a href="index.php" class="back-link">&larr; Back to Home</a>
            <h1 class="form-title">Edit Pet/Product</h1>
            <form action="action.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                <div class="modern-input">
                    <input type="text" name="name" id="name" placeholder="Pet/Product Name" value="<?php echo isset($product['name']) ? htmlspecialchars($product['name']) : ''; ?>" required>
                </div>
                <div class="modern-input">
                    <textarea name="description" id="description" rows="3" placeholder="Description" required><?php echo isset($product['description']) ? htmlspecialchars($product['description']) : ''; ?></textarea>
                </div>
                <div class="modern-input">
                    <input type="number" name="price" id="price" min="0" step="0.01" placeholder="Price ($)" value="<?php echo isset($product['price']) ? htmlspecialchars($product['price']) : ''; ?>" required>
                </div>
                <div class="modern-btn-box">
                    <button type="submit" name="update" class="modern-btn-submit">Update Product</button>
                </div>
            </form>
        </div>
    </div>
        <title>Edit Pet/Product</title>
        <link rel="stylesheet" href="style.css">
    </head>

<body>
    <div class="wrapper">
        <div class="form-wrapper modern-form">
            <a href="index.php" class="back-link">&larr; Back to Home</a>
            <h1 class="form-title">Edit Pet/Product</h1>
            <form action="edit.php" method="post">
                <div class="modern-input">
                    <input type="text" name="productname" id="productname" placeholder="Pet/Product Name" value="<?php echo isset($user['productname']) ? htmlspecialchars($user['productname']) : ''; ?>" required>
                </div>
                <div class="modern-input">
                    <textarea name="description" id="description" rows="3" placeholder="Description" required><?php echo isset($user['description']) ? htmlspecialchars($user['description']) : ''; ?></textarea>
                </div>
                <div class="modern-input">
                    <input type="number" name="price" id="price" min="0" step="0.01" placeholder="Price ($)" value="<?php echo isset($user['price']) ? htmlspecialchars($user['price']) : ''; ?>" required>
                </div>
                <div class="modern-btn-box">
                    <button type="submit" class="modern-btn-submit">Save Changes</button>
                    <button type="reset" class="modern-btn-clear">Clear</button>
                </div>
            </form>