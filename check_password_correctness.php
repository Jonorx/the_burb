<?php
session_start();
require_once "classes/Member.php";

$member = new Member;
$user_id = $_SESSION['user_online'];
$password = $_GET['password'];

$rsp = $member->verify_current_password($user_id, $password);

if($rsp){
    echo "<span class='text-success'><strong>Correct password</strong></span>";
} else {
    echo "<span class='text-danger'><strong>Incorrect password</strong></span>";
}
?>
