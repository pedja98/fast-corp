<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

global $conn;

if (current_user()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';

// SECURITY NOTE (intentional, for this project): letting the
// registrant pick their own role, including 'admin', is normally
// a privilege-escalation bug — in a real app, role assignment
// must be done by an existing admin, never by the registration
// form itself. It's left in here on purpose so accounts (incl.
// admin accounts) can be created through the GUI instead of
// direct SQL inserts, since seeding the database this way is
// more convenient for the exam/demo.
$role = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    $role = (string) ($_POST['role'] ?? 'user');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (!validate_csrf_token($csrfToken)) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    if (empty($username)) {
        $errors[] = 'Username not defined';
    }
    if (empty($password)) {
        $errors[] = 'Password not defined';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }

    if (!$errors) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors[] = 'Username is already taken';
        }
        $stmt->close();
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $hash, $role);
        $stmt->execute();
        $newUserId = $conn->insert_id;
        $stmt->close();

        log_event($conn, $newUserId, 'registration');

        $_SESSION['flash'] = 'Registration successful. You can now log in.';
        header('Location: login.php');
        exit;
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<h1>Create an account</h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
<?php endforeach; ?>

<form method="post" class="form-card">
    <?= csrf_field() ?>
    <label>Username
        <input type="text" name="username" value="<?= h($username) ?>" required >
    </label>
    <label>Password
        <input type="password" name="password" required >
    </label>
    <label>Confirm password
        <input type="password" name="confirm_password" required >
    </label>
    <label>Role
        <select name="role">
            <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Log in</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>