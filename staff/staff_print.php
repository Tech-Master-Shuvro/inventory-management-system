<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Staff") {
    header("Location: ../index.php");
    exit();
}
include('db_connect.php');

// Set timezone to India
date_default_timezone_set('Asia/Kolkata');

// Fetch all items
$sql = "SELECT * FROM items ORDER BY item_id ASC";
$result = $conn->query($sql);

// Generate timestamp at page load
$print_time = date("d M Y, h:i:s A");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Report - Staff View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h3>Inventory Report (Staff Copy)</h3>
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
                <th>Reorder Level</th>
                <th>Last Updated</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['item_id'] ?></td>
                        <td><?= htmlspecialchars($row['item_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= $row['price'] ?></td>
                        <td><?= $row['reorder_level'] ?></td>
                        <td><?= $row['last_updated'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No items found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-4">
        <p class="text-end"><strong>Printed On:</strong> <?= $print_time ?></p>
    </div>

    <div class="text-center no-print mt-4">
        <a href="staff_index.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
