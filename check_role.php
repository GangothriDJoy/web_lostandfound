<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['redirect' => 'loginregister.html']);
    exit;
}

if ($_SESSION['role'] === 'admin') {
    echo json_encode(['redirect' => 'admindash.php']);
} else {
    echo json_encode(['redirect' => 'dashboard.php']);
}
?>
