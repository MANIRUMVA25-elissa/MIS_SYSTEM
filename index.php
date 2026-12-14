<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/teachers/view.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard/index.php');
} else {
    header('Location: auth/login.php');
}
exit;
