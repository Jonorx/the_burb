<?php
require_once '../classes/Moderator.php';

if (isset($_POST['community_id'])) {
    $moderator = new Moderator;
    error_log("Community ID received: " . $_POST['community_id']);
    $members = $moderator->getCommunityMembers($_POST['community_id']);

    header('Content-Type: application/json');
    echo json_encode([
        'status' => $members ? 'success' : 'error',
        'data'   => $members
    ]);
    exit;
}

header('Content-Type: application/json');
echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
