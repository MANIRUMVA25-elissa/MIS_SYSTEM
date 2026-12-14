<?php
require_once __DIR__ . '/session.php';
if (empty($_SESSION['user_id'])) {
    header('Location: /MIS_SYSTEM/auth/login.php');
    exit;
}
