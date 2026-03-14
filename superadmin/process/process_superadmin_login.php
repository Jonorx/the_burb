<?php

session_start();

require_once "../classes/SuperAdmin.php";
$superadmin = new SuperAdmin;

if(isset($_POST['btn'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if(empty($email) || empty($password)){
        $_SESSION['errormsg'] = " Email and password cannot be empty";
        header("location:../login.php");
        exit;
    }

    $response = $superadmin->login_superadmin($email, $password);

    if($response){
        $_SESSION['msg'] = " Login successful";
        header("location:../index.php");
        exit;
    }else{
        $_SESSION['errormsg'] = " Email and password do not match";
        header("location:../login.php"); 
        exit;
    }

}
else{
    $_SESSION['errormsg'] = " Please complete the form";
    header("location:../login.php");
}




?>