<?php
require_once "../classes/Moderator.php";

$communityId = $_POST['community_id'] ?? 0;

if (!$communityId) {
    echo "Invalid community.";
    exit;
}

$community = new Moderator;
$data = $community->getCommunityInfo((int)$communityId);

if (!empty($data)) {

    echo "
    <div class='community-info-box'>

        <div class='text-center mb-3'>
            " . (
                !empty($data['community_profile_url'])
                ? "<img src='../uploads/community/" . htmlspecialchars($data['community_profile_url']) . "' 
                     alt='Community Image' 
                     class='img-fluid rounded' 
                     style='max-height: 200px; object-fit: cover;'>"
                : "<div class='text-muted'>No community image</div>"
            ) . "
        </div>

        <h2>" . htmlspecialchars($data['community_name']) . "</h2>

        <p>" . 
            (!empty($data['community_description']) 
                ? htmlspecialchars($data['community_description']) 
                : "No description available."
            ) 
        . "</p>

        <p><strong>Moderator:</strong> " . 
            (!empty($data['moderator_fullname']) 
                ? htmlspecialchars($data['moderator_fullname']) 
                : "No moderator assigned"
            ) 
        . "</p>

        <p><strong>Members:</strong> " . (int)$data['member_count'] . "</p>
    </div>
";


} else {
    echo "Community not found.";
}
