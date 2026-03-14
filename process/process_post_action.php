<?php
session_start();

require_once "../classes/Member.php";
require_once "../classes/Post.php";
require_once "../classes/Utility.php";
require_once "../classes/Comment.php";

$m = new Member;
$p = new Post;
$c = new Comment;

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'create') {
        $post_content = Utility::clean_text($_POST['content']);
        $memberId = $_SESSION['user_online'];
        $communityId = $_SESSION['current_community'];

        // Create post and get new post ID
        $newPostId = $p->create_post($post_content, $memberId, $communityId);

        // Get member details
        $mem = $m->getMemberFullProfile($memberId);

        // Get avatar
        $det = $m->get_member_avatar($memberId);

        // Build response
        $data = [
            'post_id' => $newPostId,
            'post_content' => $post_content,
            'user_image_url' => !empty($det['member_avatar_url']) 
                ? $det['member_avatar_url'] 
                : 'burb1848388484.webp',
            'user_name' => $mem['member_fullname'],
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
