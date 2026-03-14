<?php

if(!isset($_SESSION['current_community'])){
    $_SESSION['errormsg'] = "You need to be a community member in to accesss this page";
    header("location:signin.php");
    exit;
}












