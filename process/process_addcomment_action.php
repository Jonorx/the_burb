<?php
session_start();
require_once "../classes/Comment.php";

$memberId = $_SESSION['user_online'] ?? null;
$communityId = $_SESSION['current_community'] ?? null;

if (!$memberId) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$comment = new Comment;

if ($_POST['action'] === 'add') {
    $postId = (int)($_POST['post_id'] ?? 0);
    $content = trim($_POST['comment_content'] ?? '');

    $ok = $comment->addComment($postId, $memberId, $content, $communityId);
    $comments = $comment->getComments($postId);

    header('Content-Type: application/json');
    echo json_encode(['success' => $ok, 'comments' => $comments]);
    exit;
}




