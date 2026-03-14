<?php

require_once '../classes/SuperAdmin.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $communityId = $_POST['community_id'] ?? null;

    if (!$communityId) {
        echo json_encode(['success' => false, 'message' => 'Missing community ID.']);
        exit;
    }

    $superAdmin = new SuperAdmin;
    echo json_encode($superAdmin->deleteCommunity($communityId));
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
