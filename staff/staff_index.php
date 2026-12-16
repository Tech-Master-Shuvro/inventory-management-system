<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Staff") {
    header("Location: ../index.php");
    exit();
}
include('db_connect.php');


$sql = "SELECT * FROM items ORDER BY item_id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard | Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Staff Dashboard</span>
        <div>
            <span class="text-white me-3">Role: Staff</span>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-center mb-4">View and Modify Inventory</h3>

    <div class="mb-3 text-end">
        <a href="staff_print.php" class="btn btn-secondary">🖨️ Print Items</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
                <th>Reorder Level</th>
                <th>Status</th>
                <th>Last Updated</th>
                <th>Modify</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): 
                    $status = "";
                    $rowClass = "";
                    if ($row['quantity'] <= $row['reorder_level']) {
                        $status = "⚠️ Low Stock";
                        $rowClass = "table-danger";
                    } else {
                        $status = "✅ Sufficient";
                        $rowClass = "table-success";
                    }
                ?>
                    <tr class="<?= $rowClass ?>">
                        <td><?= $row['item_id'] ?></td>
                        <td><?= htmlspecialchars($row['item_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= $row['price'] ?></td>
                        <td><?= $row['reorder_level'] ?></td>
                        <td><?= $status ?></td>
                        <td><?= $row['last_updated'] ?></td>
                        <td>
                            <a href="edit_itemStaffs.php?id=<?= $row['item_id'] ?>" class="btn btn-warning btn-sm">Modify</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">No items found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php

$lowStockQuery = "SELECT item_name FROM items WHERE quantity <= reorder_level";
$lowStockResult = $conn->query($lowStockQuery);
if ($lowStockResult->num_rows > 0) {
    echo "<script>alert('⚠️ Notice: Some items are below their reorder level!');</script>";
}
?>
</body>
</html>
