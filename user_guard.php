<?php

if(!isset($_SESSION['user_online'])){
    $_SESSION['errormsg'] = "You need to be logged in to accesss this page";
    header("location:signin.php");
    exit;
}












?>