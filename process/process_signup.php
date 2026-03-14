<?php
session_start();

require_once "../classes/Member.php";

$member = new Member;

if(isset($_POST['btn'])){
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $dob = $_POST['dob'];
    $password = $_POST['password'];
    $password_confirmation = $_POST['password_confirmation'];
    $community_id = $_POST['communities'];

    if(empty($fullname) || empty($username) || empty($email) || empty($password) || empty($password_confirmation) || empty($gender) || empty($dob) || empty($community_id)){
        $_SESSION['errormsg'] = "You have to fill in all fields";
        header("location:../signup.php");
        exit;
    }
     if($password!=$password_confirmation){
        $_SESSION['errormsg'] = "The two passwords must match";
        header("location:../signup.php");
        exit;
    }

    $rsp = $member->register_user($fullname, $username, $email, $password, $dob, $gender, $community_id);

    if($rsp){
        $_SESSION['msg'] = "An account has been created for you";
        header('location:../signin.php');
        exit;
    }
   
    else{
        $_SESSION['errormsg'] = "Oops, something happened, please try again";
        header('location:../signup.php');
        exit;
    }

   
    



}
else{
    $_SESSION['errormsg'] = "You have to complete the form";
    
    header("location:../signup.php");
    
    exit;
}




?>