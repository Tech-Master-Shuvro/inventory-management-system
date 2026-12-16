<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Manager") {
    header("Location: ../index.php");
    exit();
}
include('db_connect.php');


$sql = "SELECT * FROM items ORDER BY item_id ASC";
$result = $conn->query($sql);


$suggestionQuery = "
    SELECT item_name, quantity, reorder_level, 
    ((reorder_level - quantity) / reorder_level) AS shortage_ratio
    FROM items 
    WHERE quantity < reorder_level 
    ORDER BY shortage_ratio DESC";
$suggestionResult = $conn->query($suggestionQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard | Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Manager Dashboard</span>
        <div>
            <span class="text-white me-3">Role: Manager</span>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h3 class="text-center mb-4">Manage Inventory Items</h3>

    
    <?php if ($suggestionResult->num_rows > 0): ?>
        <div class="alert alert-warning">
            <h5><b> Stock Replenishment Suggestions</b></h5>
            <p>The following items are below their reorder levels and need attention:</p>
            <table class="table table-sm table-bordered bg-light">
                <thead class="table-secondary">
                    <tr>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Reorder Level</th>
                        <th>Shortage (%)</th>
                        <th>Restock Urgency</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($s = $suggestionResult->fetch_assoc()): 
                        $shortagePercent = round(($s['shortage_ratio'] * 100), 1);
                        $urgency = ($shortagePercent > 70) ? "🔴 Critical" :
                                   (($shortagePercent > 40) ? "🟠 High" : "🟡 Moderate");
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($s['item_name']) ?></td>
                            <td><?= $s['quantity'] ?></td>
                            <td><?= $s['reorder_level'] ?></td>
                            <td><?= $shortagePercent ?>%</td>
                            <td><?= $urgency ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    
    <div class="mb-3 text-end">
        <a href="add_item.php" class="btn btn-success">+ Add New Item</a>
        <a href="manager_print.php" class="btn btn-secondary">🖨️ Print Items</a>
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
                <th>Action</th>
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
                            <a href="edit_itemManagers.php?id=<?= $row['item_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_item.php?id=<?= $row['item_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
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
// Popup alert for low stock
$lowStockQuery = "SELECT item_name FROM items WHERE quantity <= reorder_level";
$lowStockResult = $conn->query($lowStockQuery);
if ($lowStockResult->num_rows > 0) {
    echo "<script>alert('⚠️ Some items are below their reorder level! Check replenishment suggestions.');</script>";
}
?>
</body>
</html>
