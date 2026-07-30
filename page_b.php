<?php
require_once __DIR__ . '/includes/auth.php';
require_user_role('user');

$userId = $_SESSION['user']['id'];
log_event($conn, $userId, 'view-page', 'page_b');

$pageTitle = 'Page B';
require __DIR__ . '/includes/header.php';
?>
<h1>Page B</h1>

<div class="panel">
    <form method="post" action="download.php">
        <?= csrf_field() ?>
        <button type="submit" class="btn-primary">Download</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
