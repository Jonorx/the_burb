<?php

require_once "../classes/Community.php"; 

$keyword = $_POST['search'] ?? '';

if (trim($keyword) === '') {
    echo "";
    exit;
}

try {
    $community = new Community;

    $results = $community->searchCommunities($keyword);

    if (!empty($results)) {
        foreach ($results as $c) {

            echo '
            <div class="community-item">
                <div class="community-name">' . htmlspecialchars($c['community_name']) . '</div>

                <div class="community-description">'
                    . (!empty($c['community_description']) 
                        ? htmlspecialchars($c['community_description']) 
                        : 'No community description') .
                '</div>

                <div class="community-meta">
                    Moderator: ' 
                        . (!empty($c['moderator_fullname']) 
                            ? htmlspecialchars($c['moderator_fullname']) 
                            : 'No community mod') .
                    ' | Members: ' . (int)$c['member_count'] . '
                </div>

                <a href="#" class="leave-btn btn btn-danger ms-2" 
                   data-community="' . $c['community_id'] . '">Leave</a>

                <a href="#" class="join-btn btn btn-primary" 
                   data-community="' . $c['community_id'] . '">Join</a>
            </div>';
        }
    } else {
        echo "
<div class='no-results' data-bs-theme='dark'>
    <h2>😔 No Communities Found</h2>
    <p>Try adjusting your search or explore trending communities to discover something new!</p>
</div> ";
    }

} catch (Exception $e) {
    echo "<p>Error processing request</p>";
}
