<?php
session_start();

require_once "../classes/SuperAdmin.php";

$postId = $_POST['post_id'] ?? 0;

$superadmin = new SuperAdmin;
$success = $superadmin->deletePost((int)$postId);

echo json_encode(['success'=>$success]);
