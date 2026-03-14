<?php
session_start();
require_once "../moderator_guard.php";
require_once "../classes/Moderator.php";

$moderatorId = $_SESSION['moderator_online'];
$moderator   = new Moderator;

if(isset($_FILES['profile_pic'])){
    $result = $moderator->updateProfilePic($moderatorId, $_FILES['profile_pic']);

    if($result['success']){
        $_SESSION['msg'] = $result['message'];
    } else {
        $_SESSION['errormsg'] = $result['message'];
    }
} else {
    $_SESSION['errormsg'] = "No file uploaded.";
}

header("Location: ../index.php");
exit;

