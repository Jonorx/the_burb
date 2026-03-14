<?php
session_start();
    
require_once '../classes/Member.php';

if (isset($_POST['updprofilebtn'])) {
    $userId = $_SESSION['user_online'];

    // Collect submitted data
    $data = [
        'member_fullname' => $_POST['fullname'] ?? null,
        'member_bio'      => $_POST['bio'] ?? null,
        'member_gender'   => $_POST['gender'] ?? null,
        'member_dob'      => $_POST['dob'] ?? null,
    ];

    // Handle file uploads if provided
    if (!empty($_FILES['cover']['name'])) {
        $filename = time() . "_" . $_FILES['cover']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], "../uploads/dp/" . $filename);
        $data['member_avatar_url'] = $filename;
    }

    if (!empty($_FILES['bgcover']['name'])) {
        $filename = time() . "_" . $_FILES['bgcover']['name'];
        move_uploaded_file($_FILES['bgcover']['tmp_name'], "../uploads/bg/" . $filename);
        $data['member_profilebg_url'] = $filename;
    }

    // Update profile
    $profile = new Member;
    $updated = $profile->updateProfile($userId, $data);

    if ($updated) {
        $_SESSION['msg'] = "Profile updated successfully!";
    } else {
        $_SESSION['errormsg'] = "No changes made.";
    }

    header("Location: ../profile.php");
    exit;
}
