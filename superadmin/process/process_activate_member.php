<?php
session_start();
require_once "../classes/SuperAdmin.php";

$s = new SuperAdmin;

if(!isset($_POST['member_id'])){
    echo "Invalid request";
    exit;
}

$member_id = $_POST['member_id'];

$rsp = $s->activate_member($member_id);

if($rsp){
    echo "Member activated successfully";
} else {
    echo "Failed to activate member";
}
