<?php
session_start();

$manager_password = "manager123";
$staff_password = "staff123";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $password = $_POST['password'];

    if ($role === "Manager" && $password === $manager_password) {
        $_SESSION['role'] = "Manager";
        header("Location: manager/manager_index.php");
        exit();
    } elseif ($role === "Staff" && $password === $staff_password) {
        $_SESSION['role'] = "Staff";
        header("Location: staff/staff_index.php");
        exit();
    } else {
        $error = "Invalid role or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg">
                <div class="card-header text-black text-center">
                    <h4>Inventory Management Login</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger text-center"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Select Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">-- Choose Role --</option>
                                <option value="Manager">Manager</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Enter Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
                <div class="card-footer text-center text-muted small">
                    &copy; <?= date("Y") ?> Inventory System
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
