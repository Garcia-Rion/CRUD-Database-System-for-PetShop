<?php
include "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "DELETE FROM product WHERE id=$id");
    if ($result) {
        header("Location: index.php");
        exit();
    } else {
        echo '<div style="color:red;text-align:center;margin-bottom:16px;">Error deleting product: ' . mysqli_error($conn) . '</div>';
    }
} else {
    echo '<div style="color:red;text-align:center;margin-bottom:16px;">No product ID specified.</div>';
}
?>
