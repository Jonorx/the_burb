<?php
session_start();
require_once '../classes/Membership.php';

header('Content-Type: application/json');

if (isset($_POST['community_id'])) {
    $memberId = $_SESSION['user_online'];
    $communityId = intval($_POST['community_id']);

    $membership = new Membership;
    $result = $membership->joinCommunity($memberId, $communityId);

    if ($result === true) {
        echo json_encode(["status" => "success", "message" => "Joined community successfully!"]);
    } elseif ($result === "already_member") {
        echo json_encode(["status" => "error", "message" => "You are already a member of this community."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Something went wrong."]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid request."]);
