<?php

require_once "../classes/Comment.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = $_POST['post_id'];

    $handler = new Comment;
    echo $handler->countComments($post_id);
}

