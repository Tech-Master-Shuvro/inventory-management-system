<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Manager") {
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
$generated_time = date("d M Y, h:i:s A");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Report - Manager View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white">
<div class="container mt-4">
    <div class="no-print text-end mb-3">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
        <a href="manager_index.php" class="btn btn-secondary">⬅️ Back</a>
    </div>

    <h2 class="text-center mb-4">Inventory Report (Manager Copy)</h2>

    <table class="table table-bordered">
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
                <tr><td colspan="6" class="text-center">No items available</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="text-end mt-3"><strong>Report Generated On:</strong> <?= $generated_time ?></p>
</div>
</body>
</html>
