<?php
session_start();

require_once '../classes/Member.php';

if (isset($_POST['btn'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $communityId = $_POST['communities'] ?? '';

    $userObj = new Member;
    $result = $userObj->login($email, $password, $communityId);

   if ($result === false) {

    if (!isset($_SESSION['errormsg'])) {
        $_SESSION['errormsg'] = "Invalid email or password.";
    }

    header("Location: ../signin.php");
    exit;
}
 elseif ($result === 'community_error') {
        $_SESSION['errormsg'] = "You do not belong to the selected community.";
        header("Location: ../signin.php");
        exit;
    } else {
        // Login success
        $_SESSION['user_online'] = $result['member_id'];
        $_SESSION['member_username'] = $result['member_fullname'];
        $_SESSION['current_community'] = $communityId;

        header("Location: ../profile.php");
        exit;
    }
}
