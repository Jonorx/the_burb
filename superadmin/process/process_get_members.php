<?php
require_once '../classes/SuperAdmin.php';

if (isset($_POST['community_id'])) {
    $superAdmin = new SuperAdmin;
    error_log("Community ID received: " . $_POST['community_id']);
    $members = $superAdmin->getCommunityMembers($_POST['community_id']);

    header('Content-Type: application/json');
    echo json_encode([
        'status' => $members ? 'success' : 'error',
        'data'   => $members
    ]);
    exit;
}

header('Content-Type: application/json');
echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
