<?php

require_once "../classes/Comment.php";

$comment = new Comment;

if ($_POST['action'] === 'view_all') {
    $postId = (int)($_POST['post_id'] ?? 0);
    $comments = $comment->getComments($postId);

    error_log("PostId: $postId");
    error_log("Comments: " . print_r($comments, true));

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'comments' => $comments, 'post_id' => $postId]);
    exit;
}

if ($_POST['action'] === 'get') {
    $postId = (int)($_POST['post_id'] ?? 0);
    $comments = $comment->getComments($postId);

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'comments' => $comments]);
    exit;
}

if ($_POST['action'] === 'get_paginated') {
    $postId = (int)($_POST['post_id'] ?? 0);
    $limit  = (int)($_POST['limit'] ?? 10);
    $offset = (int)($_POST['offset'] ?? 0);

    $comments = $comment->getComments($postId, $limit, $offset);
    $hasMore = count($comments) === $limit;
    echo json_encode([
        'success' => true,
        'comments' => $comments,
        'post_id' => $postId,
        'has_more' => $hasMore
    ]);

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'comments' => $comments, 'post_id' => $postId]);
    exit;
}



