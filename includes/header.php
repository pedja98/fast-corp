<?php

/** @var array|null */
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? h($pageTitle) . ' - ' : '' ?>Fast Corporate</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-brand"><a href="index.php">Fast Corporate</a></div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <?php if ($user): ?>

                <?php if ($user['role'] === 'user'): ?>
                    <a href="page_a.php">Page A</a>
                    <a href="page_b.php">Page B</a>
                <?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="stats.php">Statistics</a>
                    <a href="reports.php">Reports</a>
                <?php endif; ?>
                <span class="nav-user">Signed in as <strong><?= h($user['username']) ?></strong> (<?= h($user['role']) ?>)</span>
                <form method="post" action="logout.php" class="nav-form">
                    <?= csrf_field() ?>
                    <button type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <main class="container">