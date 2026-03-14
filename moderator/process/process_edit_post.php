<?php
session_start();

require_once "../classes/Moderator.php";

$postId     = $_POST['post_id'] ?? 0;
$newContent = $_POST['new_content'] ?? '';

$moderator = new Moderator;
$success = $moderator->editPost((int)$postId, $newContent);

echo json_encode(['success'=>$success]);
