<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

global $conn;

if (current_user()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$usernameValue = '';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameValue = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (!validate_csrf_token($csrfToken)) {
        $errors[] = 'Invalid security token. Please try again';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $usernameValue);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row && password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            rotate_csrf_token();

            $_SESSION['user'] = [
                'id' => $row['id'],
                'username' => $row['username'],
                'role' => $row['role'],
            ];
            log_event($conn, $row['id'], 'login');
            header('Location: index.php');
            exit;
        }

        $errors[] = 'Invalid username or password';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<h1>Log in</h1>

<?php if ($flash): ?>
    <div class="alert alert-success"><?= h($flash) ?></div>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
<?php endforeach; ?>

<form method="post" class="form-card">
    <?= csrf_field() ?>
    <label>Username
        <input type="text" name="username" value="<?= h($usernameValue) ?>" required>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <button type="submit">Log in</button>
</form>

<p>No account yet? <a href="register.php">Register</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>