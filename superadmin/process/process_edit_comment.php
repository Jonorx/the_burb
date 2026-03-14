<?php
session_start();

require_once "../classes/SuperAdmin.php";

$commentId     = $_POST['comment_id'] ?? 0;
$newContent = $_POST['new_content'] ?? '';

$superadmin = new SuperAdmin;
$success = $superadmin->editComment((int)$commentId, $newContent);

echo json_encode(['success'=>$success]);
