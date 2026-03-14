<?php
session_start();

require_once '../classes/Moderator.php';

if (isset($_POST['id'])) {
    $m = new Moderator;
    

    $userId = $_POST['id'];

    $success = $m->suspendMember($userId, $_SESSION['current_community']);

    header('Content-Type: application/json');
    echo json_encode([
        'status' => $success ? 'success' : 'error'
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing member_id or community_id'
    ]);
}
