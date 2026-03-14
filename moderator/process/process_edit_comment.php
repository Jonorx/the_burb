<?php
session_start();

require_once "../classes/Moderator.php";

$commentId     = $_POST['comment_id'] ?? 0;
$newContent = $_POST['new_content'] ?? '';

$moderator = new Moderator;
$success = $moderator->editComment((int)$commentId, $newContent);

echo json_encode(['success'=>$success]);
