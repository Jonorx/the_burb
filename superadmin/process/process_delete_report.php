<?php
header('Content-Type: application/json');
require_once "../classes/SuperAdmin.php";
$moderator = new SuperAdmin;

$id = $_POST['id'] ?? null;
if(!$id){ echo json_encode(["status"=>"error","message"=>"Missing ID"]); exit; }

$success = $moderator->deleteReport($id);

if($success){
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to delete report"]);
}
