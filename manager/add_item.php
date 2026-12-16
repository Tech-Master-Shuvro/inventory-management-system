<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Manager") {
    header("Location: ../index.php");
    exit();
}
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = trim($_POST['item_name']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    if (!empty($item_name)) {
        $sql = "INSERT INTO items (item_name, quantity, price) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sid", $item_name, $quantity, $price);

        if ($stmt->execute()) {
            header("Location: manager_index.php");
            exit();
        } else {
            $error = "Error adding item!";
        }
    } else {
        $error = "Item name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
        <h4 class="text-center mb-3">Add New Item</h4>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Item Name</label>
                <input type="text" name="item_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" min="0" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="manager_index.php" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-success">Add Item</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
