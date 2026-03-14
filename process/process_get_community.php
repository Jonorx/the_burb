<?php
session_start();

require_once '../classes/Community.php';

header('Content-Type: application/json');

if (isset($_POST['community_id'])) {
    $communityId = intval($_POST['community_id']);

    $communityObj = new Community;
    $data = $communityObj->getCommunityDetails($communityId);

    if ($data) {
        echo json_encode(["status" => "success", "data" => $data]);
    } else {
        echo json_encode(["status" => "error", "message" => "Community not found."]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid request."]);
