<?php
require_once __DIR__ . '/includes/auth.php';
require_user_role('user');

$userId = $_SESSION['user']['id'];

log_event($conn, $userId, 'view-page', 'page_a');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_cow'])) {
    header('Content-Type: application/json');

    if (!validate_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Invalid security token']);
        exit;
    }

    log_event($conn, $userId, 'button-click', 'buy_cow');
    echo json_encode(['success' => true]);
    exit;
}

$csrfToken = generate_csrf_token();

$pageTitle = 'Page A';
require __DIR__ . '/includes/header.php';
?>
<h1>Page A</h1>

<div class="panel">
    <button type="button" id="buyCowBtn" class="btn-primary">Buy a cow</button>
    <p class="thank-you" id="thankYouMsg" style="display:none;">thankYou</p>
</div>

<script>
document.getElementById('buyCowBtn').addEventListener('click', function () {
    const btn = document.getElementById('buyCowBtn');
    const msg = document.getElementById('thankYouMsg');

    btn.style.display = 'none';
    msg.style.display = 'block';

    fetch(window.location.href, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            buy_cow: '1',
            csrf_token: <?= json_encode($csrfToken) ?>
        }).toString()
    }).catch(function (err) {
        console.error('Failed to log buy_cow event:', err);
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>