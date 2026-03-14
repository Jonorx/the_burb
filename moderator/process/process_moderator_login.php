<?php

session_start();

require_once "../classes/Moderator.php";
$moderator = new Moderator;

if(isset($_POST['btn'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $comId = $_POST['communities'];
    
    if(empty($email) || empty($password)){
        $_SESSION['errormsg'] = " Email and password cannot be empty";
        header("location:../login.php");
        exit;
    }

    $response = $moderator->login($email, $password, $comId);

    if($response === 'community_error'){
        $_SESSION['errormsg'] = "You are not assigned to this community";
        header("location:../login.php");
        exit;
    }

    if($response){
        $_SESSION['msg'] = "Login successful";
        header("location:../index.php");
        exit;
    }else{
        $_SESSION['errormsg'] = "Email and password do not match";
        header("location:../login.php"); 
        exit;
    }


}
else{
    $_SESSION['errormsg'] = " Please complete the form";
    header("location:../login.php");
}




?>