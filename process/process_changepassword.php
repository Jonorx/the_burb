<?php 

session_start();

require_once "../classes/Member.php";

$member = new Member;

if(isset($_POST['btn'])){

    $user_id = $_SESSION['user_online'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $conf_password = $_POST['confirm_password'];

    // Empty fields check
    if(empty($current_password) || empty($new_password) || empty($conf_password)){
        $_SESSION['errormsg'] = "Please all fields are required";
        header("location:../profile.php");exit;
    }

    // New password match check
    if($new_password !== $conf_password){
        $_SESSION['errormsg'] = "Passwords do not match";
        header("location:../profile.php");exit;
    }

    // Verify current password
    $checker = $member->verify_current_password($user_id, $current_password);

    if(!$checker){
        $_SESSION['errormsg'] = "Current password is incorrect";
        header("location:../profile.php");exit;
    }

    // Hash new password
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // Update password
    $rsp = $member->change_password($user_id, $hashed);

    if($rsp){
        $_SESSION['msg'] = "Password changed successfully";
        header("location:../profile.php");exit;
    } else {
        $_SESSION['errormsg'] = "Something went wrong. Try again.";
        header("location:../profile.php");exit;
    }

} else {
    header("location:../profile.php");exit;
}
