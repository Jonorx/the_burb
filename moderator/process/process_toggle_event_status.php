<?php

session_start();

require_once "../classes/Moderator.php";

$eventId = $_POST['event_id'] ?? 0;

$moderator = new Moderator;
$newStatus = $moderator->toggleEventStatus((int)$eventId);

if($newStatus){
    echo json_encode(['success'=>true, 'new_status'=>$newStatus]);
} else {
    echo json_encode(['success'=>false]);
}
