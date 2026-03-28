<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-danger mb-4">
    <div class="container">
        <span class="navbar-brand">Activity Logs</span>
        <a href="dashboard.php" class="btn btn-light btn-sm">Back</a>
    </div>
</nav>
<div class="container">
    <h2>System Activities</h2>
    <div class="list-group">
    <?php
    $stmt = $pdo->query("SELECT * FROM activities ORDER BY id DESC");
    $activities = $stmt->fetchAll();

    if(count($activities) > 0):
        foreach($activities as $row):
    ?>
        <div class="list-group-item">
            <p class="mb-0"><?= htmlspecialchars($row['activity']) ?></p>
            <small class="text-muted"><?= $row['created_at'] ?? '' ?></small>
        </div>
    <?php 
        endforeach;
    else:
    ?>
        <p>No activities recorded.</p>
    <?php endif; ?>
    </div>
</div>
</body>
</html>