<?php
session_start();

require_once "../classes/Moderator.php";

$postId = $_POST['post_id'] ?? 0;

$moderator = new Moderator;
$success = $moderator->deletePost((int)$postId);

echo json_encode(['success'=>$success]);
