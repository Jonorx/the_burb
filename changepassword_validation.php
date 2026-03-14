<?php

session_start();


$password = $_GET['password'];
$newPassword = $_GET['new_password'];
$confPassword = $_GET['conf_password'];


if($password===$newPassword){
    echo "<span class='text text-success'><strong>Can't use current password as new password</strong></span>";
}

if($password!=$confPassword){
    echo "<span class='text text-success'><strong> Passwords dont match</strong></span>";
}



