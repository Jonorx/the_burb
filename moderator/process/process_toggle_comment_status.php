<?php

session_start();

require_once "../classes/Moderator.php";

$commentId = $_POST['comment_id'] ?? 0;

$moderator = new Moderator;
$newStatus = $moderator->toggleCommentStatus((int)$commentId);

if($newStatus){
    echo json_encode(['success'=>true, 'new_status'=>$newStatus]);
} else {
    echo json_encode(['success'=>false]);
}
