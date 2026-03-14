<?php
session_start();
require_once '../classes/Membership.php';

header('Content-Type: application/json');

if (isset($_POST['community_id'])) {
    $memberId = $_SESSION['user_online'];
    $communityId = intval($_POST['community_id']);

    $membership = new Membership;
    $result = $membership->leaveCommunity($memberId, $communityId);

    if ($result === true) {
        echo json_encode(["status" => "success", "message" => "Left community successfully!"]);
    } elseif ($result === "only_one") {
        echo json_encode(["status" => "error", "message" => "You cannot leave this community because you are only in one. Join another first."]);
    } else {
        echo json_encode(["status" => "error", "message" => "You are not a member of this community."]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid request."]);
