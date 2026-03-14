<?php
session_start();
require_once "../superadmin_guard.php";
require_once "../classes/SuperAdmin.php";

$superadminId = $_SESSION['superadmin_online'];
$superadmin   = new SuperAdmin;

if(isset($_FILES['profile_pic'])){
    $result = $superadmin->updateProfilePic($superadminId, $_FILES['profile_pic']);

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

