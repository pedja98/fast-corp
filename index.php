<?php
require_once __DIR__ . '/includes/auth.php';
$user = current_user();

$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<h1>Welcome<?= $user ? ', ' . h($user['username']) : '' ?>!</h1>

<?php if ($user): ?>
    <ul>
        <?php if ($user['role'] === 'user'): ?>
            <li><a href="page_a.php">Page A</a> — click "Buy a cow"</li>
            <li><a href="page_b.php">Page B</a> — click "Download"</li>
        <?php endif; ?>
        <?php if ($user['role'] === 'admin'): ?>
            <li><a href="stats.php">Statistics</a> — table of all user events with filters</li>
            <li><a href="reports.php">Reports</a> — chart + table of daily activity counts</li>
        <?php endif; ?>
    </ul>
<?php else: ?>
    <p>Please <a href="login.php">log in</a> or <a href="register.php">register</a> to continue.</p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>