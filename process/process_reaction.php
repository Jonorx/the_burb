<?php

session_start();

require_once '../classes/Reaction.php';


$reactionHandler = new Reaction;

$postId   = (int)($_POST['post_id'] ?? 0);
$memberId = (int)($_SESSION['user_online'] ?? 0); 
$type     = $_POST['type'] ?? '';

$response = [];

if ($postId && $memberId && in_array($type, ['like','dislike'])) {
    $ok = $reactionHandler->react($postId, $memberId, $type);
    $status = $reactionHandler->getStatus($postId, $memberId);
    $response = [
        'success' => $ok,
        'status'  => $status
    ];
} else {
    $response = [
        'success' => false,
        'error'   => 'Invalid parameters'
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
