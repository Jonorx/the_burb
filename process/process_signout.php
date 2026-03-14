<?php

session_start();

require_once '../classes/Member.php';

$_SESSION['msg'] = "You have logged out succesfully";

$m = new Member;


$m->logout();

header('location:../signin.php');
exit;















?>