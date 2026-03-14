<?php

session_start();

header('Content-Type: application/json');
require_once "../classes/Moderator.php";

$moderator = new Moderator;

$comId = $_SESSION['current_community'];

$id = $_POST['id'] ?? null;

if(!$id || !$comId){
    echo json_encode(["status"=>"error","message"=>"Missing ID or community"]);
    exit;
}

$event = $moderator->getEventById($id, $comId);

if($event){
    echo json_encode($event);
} else {
    echo json_encode(["status"=>"error","message"=>"Event not found"]);
}


