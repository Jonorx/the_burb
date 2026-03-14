<?php
session_start();

require_once "../classes/SuperAdmin.php";

$postId     = $_POST['post_id'] ?? 0;
$newContent = $_POST['new_content'] ?? '';

$superadmin = new SuperAdmin;
$success = $superadmin->editPost((int)$postId, $newContent);

echo json_encode(['success'=>$success]);
