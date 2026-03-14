<?php

if(!isset($_SESSION['superadmin_online'])){
    $_SESSION['errormsg'] = "You need to be logged in to accesss this page";
    header("location:login.php");
    exit;
}












