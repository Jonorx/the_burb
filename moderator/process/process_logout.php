<?php

session_start();

require_once '../classes/Moderator.php';

$_SESSION['msg'] = "You have logged out succesfully";

$m = new Moderator;


$m->logout();

header('location:../login.php');
exit;















?>