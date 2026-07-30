<?php
require_once __DIR__ . '/includes/auth.php';

require_login();
require_post();
require_csrf_token();

log_event($conn, $_SESSION['user']['id'], 'logout');

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
