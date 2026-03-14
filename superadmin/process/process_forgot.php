<?php 

session_start();

require_once "../classes/SuperAdmin.php";

$s = new SuperAdmin;

if(isset($_POST['btn'])){

    $email = $_POST['email'];
    $password = $_POST['password'];
    $confpassword = $_POST['confirm_password'];

    // Empty fields check
    if(empty($email) || empty($password) || empty($confpassword)){
        $_SESSION['errormsg'] = "Please all fields are required";
        header("location:../forgot_password.php");exit;
    }

    // Password match check
    if($password !== $confpassword){
        $_SESSION['errormsg'] = "Passwords do not match";
        header("location:../forgot_password.php");exit;
    }

    // Attempt password reset
    $rsp = $s->reset_password($email, $password);

    if($rsp){
        $_SESSION['msg'] = "Password reset successfully";
        header("location:../login.php");exit;
    } else {
        // If reset_password() already set an error message, keep it
        if(!isset($_SESSION['errormsg'])){
            $_SESSION['errormsg'] = "An error occurred while resetting password";
        }
        header("location:../forgot_password.php");exit;
    }

} else {
    header("location:../forgot_password.php");exit;
}
