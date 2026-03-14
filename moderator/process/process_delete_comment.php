<?php
session_start();

require_once "../classes/Moderator.php";

$commentId = $_POST['comment_id'] ?? 0;

$moderator = new Moderator;
$success = $moderator->deleteComment((int)$commentId);

echo json_encode(['success'=>$success]);
