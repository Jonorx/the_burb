<?php

require_once "classes/Member.php";

$member = new Member;
$username = $_GET['username'];
$rsp = $member->check_username($username);

if($rsp > 0){
    echo "<span class='text text-danger'>Username is taken</span>";
}
else{
    echo "<span class='text text-success'>Username is available</span>";;
}



