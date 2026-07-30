<?php
require_once __DIR__ . '/includes/auth.php';

require_user_role('admin');

$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo   = trim($_GET['date_to'] ?? '');
$username = trim($_GET['user'] ?? '');
$action   = trim($_GET['action'] ?? '');

$validActions = ['login', 'logout', 'registration', 'view-page', 'button-click'];

$where = [];
$params = [];
$types = '';

if ($dateFrom !== '') {
    $where[] = 'e.created_at >= ?';
    $params[] = $dateFrom . ' 00:00:00';
    $types .= 's';
}
if ($dateTo !== '') {
    $where[] = 'e.created_at <= ?';
    $params[] = $dateTo . ' 23:59:59';
    $types .= 's';
}
if ($username !== '') {
    $where[] = 'u.username LIKE ?';
    $params[] = '%' . $username . '%';
    $types .= 's';
}
if ($action !== '' && in_array($action, $validActions, true)) {
    $where[] = 'e.action = ?';
    $params[] = $action;
    $types .= 's';
}

$sql = 'SELECT e.created_at, u.username, e.action, e.details
        FROM events e
        LEFT JOIN users u ON u.id = e.user_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY e.created_at DESC LIMIT 500';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'Statistics';
require __DIR__ . '/includes/header.php';
?>
<h1>User Activity Statistics</h1>

<form method="get" class="filter-bar">
    <label>Date from
        <input type="date" name="date_from" value="<?= h($dateFrom) ?>">
    </label>
    <label>Date to
        <input type="date" name="date_to" value="<?= h($dateTo) ?>">
    </label>
    <label>User
        <input type="text" name="user" placeholder="username" value="<?= h($username) ?>">
    </label>
    <label>Action
        <select name="action">
            <option value="">All</option>
            <?php foreach ($validActions as $a): ?>
                <option value="<?= h($a) ?>" <?= $action === $a ? 'selected' : '' ?>><?= h($a) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit">Filter</button>
    <a href="stats.php" class="btn-secondary">Reset</a>
</form>

<p class="hint"><?= count($rows) ?> event(s) shown (max 500).</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>User</th>
            <th>Action</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="4">No events found.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= h($row['created_at']) ?></td>
                <td><?= h($row['username']) ?></td>
                <td><?= h($row['action']) ?></td>
                <td><?= h($row['details'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>
