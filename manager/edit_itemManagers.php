<?php
include('db_connect.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Manager") {
    header("Location: ../index.php");
    exit();
}


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM items WHERE item_id = '$id'";
    $result = $conn->query($query);
    $item = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $reorder_level = $_POST['reorder_level'];
    $last_updated = date("Y-m-d H:i:s");

    $updateQuery = "UPDATE items SET 
        item_name='$item_name',
        quantity='$quantity',
        price='$price',
        reorder_level='$reorder_level',
        last_updated='$last_updated'
        WHERE item_id='$id'";

    if ($conn->query($updateQuery)) {
        header("Location: manager_index.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item (Manager)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Edit Item (Manager)</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Item Name</label>
                    <input type="text" name="item_name" class="form-control" value="<?= htmlspecialchars($item['item_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="<?= $item['quantity'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Price (₹)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?= $item['price'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Reorder Level</label>
                    <input type="number" name="reorder_level" class="form-control" value="<?= $item['reorder_level'] ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-success">Update Item</button>
                <a href="manager_index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
