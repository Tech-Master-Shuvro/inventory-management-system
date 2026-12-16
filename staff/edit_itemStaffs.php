<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Staff") {
    header("Location: ../index.php");
    exit();
}
include('../manager/db_connect.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: staff_index.php");
    exit();
}

$sql = "SELECT * FROM items WHERE item_id = $id";
$result = $conn->query($sql);
$item = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $update = "UPDATE items SET quantity='$quantity', price='$price', last_updated=NOW() WHERE item_id=$id";
    if ($conn->query($update)) {
        header("Location: staff_index.php");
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
    <title>Edit Item (Staff)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4>Modify Item Data (Staff Access)</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($item['item_name']) ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="<?= $item['quantity'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" name="price" class="form-control" value="<?= $item['price'] ?>" required>
                </div>
                <button type="submit" class="btn btn-success">Save Changes</button>
                <a href="staff_index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
