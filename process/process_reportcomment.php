<?php

session_start();

require_once "../classes/Comment.php";
require_once "../classes/Report.php";

$comment = new Comment;
$report  = new Report;

$commentId = (int)($_POST['comment_id'] ?? 0);
$userId    = $_SESSION['user_online'];
$comId = $_SESSION['current_community'];
$reason = trim($_POST['reason']);


$commentData = $comment->getCommentById($commentId);

if ($commentData && $commentData['comment_member_id'] != $userId) {
    $success = $report->reportItem('comment', $commentId, $userId, $comId, $reason);
    echo json_encode(['success' => $success]);
} else {
    echo json_encode(['success' => false, 'error' => 'Cannot report your own comment']);
}
