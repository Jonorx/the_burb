<?php
session_start();
require_once '../classes/Moderator.php';

$response = ['success' => false, 'message' => ''];

$moderator = new Moderator;

if (isset($_POST['name'])) {

    $communityId = $_SESSION['current_community'];

    // Get existing community data
    $current = $moderator->getCommunityById($communityId);

    $name = $_POST['name'] !== '' ? $_POST['name'] : $current['community_name'];
    $description = $_POST['description'] !== '' ? $_POST['description'] : $current['community_description'];

    $profilePic = $current['community_profile_url']; // default to existing

    // If a new file was uploaded, replace it
    if (!empty($_FILES['profilePic']['name']) && $_FILES['profilePic']['error'] === UPLOAD_ERR_OK) {
        $filename = time() . '_' . basename($_FILES['profilePic']['name']);
        move_uploaded_file($_FILES['profilePic']['tmp_name'], "../../uploads/community/" . $filename);
        $profilePic = $filename;
    }

    $updated = $moderator->updateCommunity($communityId, $name, $description, $profilePic);

    if ($updated) {
        $response['success'] = true;
        $response['message'] = 'Community updated successfully';
    } else {
        $response['message'] = 'Failed to update community';
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
