<?php
session_start();
require_once '../classes/Post.php';


header('Content-Type: application/json');

if (isset($_POST['post_id'])) {
    $memberId = $_SESSION['user_online'];
    $postId = intval($_POST['post_id']);

    $post = new Post;
    $result = $post->dislikePost($postId, $memberId);

    if ($result) {
        echo json_encode(["status" => "success", "message" => "Post disliked!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Could not dislike post."]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid request."]);
