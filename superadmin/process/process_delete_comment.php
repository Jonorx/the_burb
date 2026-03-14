<?php
session_start();

require_once "../classes/SuperAdmin.php";

$commentId = $_POST['comment_id'] ?? 0;

$superadmin = new SuperAdmin;
$success = $superadmin->deleteComment((int)$commentId);

echo json_encode(['success'=>$success]);
