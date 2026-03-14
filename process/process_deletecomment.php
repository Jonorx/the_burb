<?php

session_start();

require_once "../classes/Comment.php";


$commentId = (int)($_POST['comment_id'] ?? 0);
$memberId = $_SESSION['user_online']; // logged-in user

$comment = new Comment;
$commentData = $comment->getCommentById($commentId);

if($commentData && $commentData['comment_member_id'] == $memberId){
    $comment->deleteComment($commentId, $memberId);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Not allowed']);
}
