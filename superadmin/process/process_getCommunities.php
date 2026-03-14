<?php
session_start();

require_once '../classes/SuperAdmin.php';

header('Content-Type: application/json');

$communityObj = new SuperAdmin;
$data = $communityObj->getAllCommunitiesInfo();

if ($data) {
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    echo json_encode(["status" => "error", "message" => "No communities found."]);
}
