<?php
session_start();
require_once "../classes/Post.php";

$p = new Post;

$keyword = $_POST['keyword'] ?? '';  
$communityId = (int)($_SESSION['current_community'] ?? 0);

$res = $p->searchPosts($keyword, $communityId);

header('Content-Type: application/json');
echo json_encode($res);
exit;
