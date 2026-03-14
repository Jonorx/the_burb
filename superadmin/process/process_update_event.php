<?php

session_start();

header('Content-Type: application/json');
require_once "../classes/Moderator.php";
$moderator = new Moderator;

$id = $_POST['event_id'] ?? null;
$title = $_POST['event_title'] ?? null;
$desc = $_POST['event_description'] ?? null;
$location = $_POST['event_location'] ?? null;
$date = $_POST['event_date'] ?? null;
$time = $_POST['event_time'] ?? null;

$imagePath = null;
if(isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0){
    $targetDir = "../../uploads/event/";
    $imagePath = $targetDir . basename($_FILES["event_image"]["name"]);
    move_uploaded_file($_FILES["event_image"]["tmp_name"], $imagePath);
}

$success = $moderator->updateEvent($id, $title, $desc, $location, $date, $time, $imagePath);

if($success){
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>"Failed to update event"]);
}
