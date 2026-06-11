<?php
session_start();

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'Test file works!',
    'method' => $_SERVER['REQUEST_METHOD'],
    'session_exists' => isset($_SESSION['user_id']),
    'session_data' => $_SESSION ?? []
]);
?>