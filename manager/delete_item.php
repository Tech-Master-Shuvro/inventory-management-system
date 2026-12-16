<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "Manager") {
    header("Location: ../index.php");
    exit();
}
include('db_connect.php');

if (!isset($_GET['id'])) {
    header("Location: manager_index.php");
    exit();
}

$id = intval($_GET['id']);

$sql = "DELETE FROM items WHERE item_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manager_index.php");
    exit();
} else {
    echo "Error deleting record!";
}
?>
