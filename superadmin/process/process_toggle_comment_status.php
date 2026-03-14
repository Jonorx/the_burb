<?php

session_start();

require_once "../classes/SuperAdmin.php";

$commentId = $_POST['comment_id'] ?? 0;

$superadmin = new SuperAdmin;
$newStatus = $superadmin->toggleCommentStatus((int)$commentId);

if($newStatus){
    echo json_encode(['success'=>true, 'new_status'=>$newStatus]);
} else {
    echo json_encode(['success'=>false]);
}
