<?php
session_start();

if (!empty($_SESSION['admin_id'])) {
    require_once 'db.php';
    $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, 'deconnexion')");
    $log->execute([$_SESSION['admin_id']]);
}

$_SESSION = [];
session_destroy();

header('Location: admin_login.php');
exit;
