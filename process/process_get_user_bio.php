<?php
require_once "../classes/Member.php";

$userId = $_POST['user_id'] ?? 0;

if (!$userId) {
    echo "Invalid user.";
    exit;
}

$user = new Member;
$data = $user->getUserBio((int)$userId);

$avatar = !empty($data['member_avatar_url']) 
    ? $data['member_avatar_url'] 
    : 'burb1848388484.webp';

if (!empty($data)) {
    echo "
         <div class='user-bio-box'>
        <img src='uploads/dp/$avatar' class='bio-profile-pic'>

        <h3>" . htmlspecialchars($data['member_fullname']) . "</h3>

        <p>" . 
            (!empty($data['member_bio']) 
                ? htmlspecialchars($data['member_bio']) 
                : "This user has no bio yet."
            ) 
        . "</p> 
    </div>
    ";
} else {
    echo "Member not found.";
}
