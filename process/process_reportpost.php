<?php

session_start();

require_once '../classes/Report.php';


header('Content-Type: application/json');

try {
    if (!isset($_POST['post_id'], $_POST['reason'])) {
        echo json_encode(['success' => false, 'error' => 'Missing parameters']);
        exit;
    }

    $postId = (int) $_POST['post_id'];
    $reason = trim($_POST['reason']);
    $userId = $_SESSION['user_online'];
    $comId = $_SESSION['current_community'];

    $report = new Report;

    $success = $report->reportItem('post', $postId, $userId, $comId, $reason); 

    echo json_encode(['success' => $success]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}