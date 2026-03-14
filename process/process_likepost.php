<?php
session_start();
require_once '../classes/Post.php';


header('Content-Type: application/json');

if (isset($_POST['post_id'])) {
    $memberId = $_SESSION['user_online'];
    $postId = intval($_POST['post_id']);

    $post = new Post;
    $result = $post->likePost($postId, $memberId);

    if ($result) {
        echo json_encode(["status" => "success", "message" => "Post liked!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Could not like post."]);
    }
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid request."]);
