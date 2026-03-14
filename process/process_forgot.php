<?php 

session_start();

require_once "../classes/Member.php";

$m = new Member;

if(isset($_POST['btn'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $confpassword = $_POST['confirm_password'];

    // Check if fields are empty
    if(empty($username) || empty($password) || empty($confpassword)){
        $_SESSION['errormsg'] = "Please all fields are required";
        header("location:../forgot.php");exit;
    }

    // Check if passwords match
    if($password != $confpassword){
        $_SESSION['errormsg'] = "Both passwords must match";
        header("location:../forgot.php");exit;
    }

    // Check if username exists
    $rsp1 = $m->check_username($username);

    if($rsp1 <= 0){
        $_SESSION['errormsg'] = "Username not found";
        header("location:../forgot.php");exit;
    }

    // Reset password
    $rsp2 = $m->reset_password($username, $password);

    if($rsp2){
        $_SESSION['msg'] = "Password reset successfully";
        header("location:../signin.php");exit;
    } else {
        $_SESSION['errormsg'] = "Something went wrong. Try again.";
        header("location:../forgot.php");exit;
    }

} else {
    header("location:../forgot.php");exit;
}
