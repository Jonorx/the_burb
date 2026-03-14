<?php

session_start();

require_once "../classes/SuperAdmin.php";

$postId = $_POST['post_id'] ?? 0;

$superadmin = new SuperAdmin;
$newStatus = $superadmin->togglePostStatus((int)$postId);

if($newStatus){
    echo json_encode(['success'=>true, 'new_status'=>$newStatus]);
} else {
    echo json_encode(['success'=>false]);
}
