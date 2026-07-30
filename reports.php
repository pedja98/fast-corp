<?php
require_once __DIR__ . '/includes/auth.php';
require_user_role('admin');

$sql = "SELECT
            DATE(created_at) AS day,
            SUM(CASE WHEN action = 'view-page'    AND details = 'page_a'  THEN 1 ELSE 0 END) AS views_a,
            SUM(CASE WHEN action = 'view-page'    AND details = 'page_b'  THEN 1 ELSE 0 END) AS views_b,
            SUM(CASE WHEN action = 'button-click' AND details = 'buy_cow' THEN 1 ELSE 0 END) AS clicks_cow,
            SUM(CASE WHEN action = 'button-click' AND details = 'download' THEN 1 ELSE 0 END) AS clicks_download
        FROM events
        GROUP BY DATE(created_at)
        ORDER BY day ASC";

$result = $conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);

$labels = [];
$viewsA = [];
$viewsB = [];
$clicksCow = [];
$clicksDownload = [];

foreach ($rows as $row) {
    $labels[] = $row['day'];
    $viewsA[] = (int) $row['views_a'];
    $viewsB[] = (int) $row['views_b'];
    $clicksCow[] = (int) $row['clicks_cow'];
    $clicksDownload[] = (int) $row['clicks_download'];
}

$pageTitle = 'Reports';
require __DIR__ . '/includes/header.php';
?>
<h1>Activity Reports</h1>

<div class="panel">
    <canvas id="reportChart" height="100"></canvas>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Page A views</th>
            <th>Page B views</th>
            <th>"Buy a cow" clicks</th>
            <th>Download clicks</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="5">No data yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= h($row['day']) ?></td>
                <td><?= (int) $row['views_a'] ?></td>
                <td><?= (int) $row['views_b'] ?></td>
                <td><?= (int) $row['clicks_cow'] ?></td>
                <td><?= (int) $row['clicks_download'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('reportChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
            { label: 'Page A views', data: <?= json_encode($viewsA) ?>, borderColor: '#3b82f6', tension: 0.2 },
            { label: 'Page B views', data: <?= json_encode($viewsB) ?>, borderColor: '#10b981', tension: 0.2 },
            { label: '"Buy a cow" clicks', data: <?= json_encode($clicksCow) ?>, borderColor: '#f59e0b', tension: 0.2 },
            { label: 'Download clicks', data: <?= json_encode($clicksDownload) ?>, borderColor: '#ef4444', tension: 0.2 }
        ]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
