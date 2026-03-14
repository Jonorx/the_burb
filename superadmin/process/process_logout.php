<?php

session_start();

require_once '../classes/SuperAdmin.php';

$_SESSION['msg'] = "You have logged out succesfully";

$s = new SuperAdmin;


$s->logout();

header('location:../login.php');
exit;















?>