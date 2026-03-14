<?php

session_start();

require_once "../classes/Moderator.php";

$postId = $_POST['post_id'] ?? 0;

$moderator = new Moderator;
$newStatus = $moderator->togglePostStatus((int)$postId);

if($newStatus){
    echo json_encode(['success'=>true, 'new_status'=>$newStatus]);
} else {
    echo json_encode(['success'=>false]);
}
