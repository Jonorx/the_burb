<?php

require_once "classes/Member.php";

$member = new Member;
$username = $_GET['username'];
$rsp = $member->check_username($username);

if($rsp > 0){
    echo "<span class='text text-success'><strong>Username exists</strong></span>";
}
else{
    echo "<span class='text text-danger'>Username doesn't exist</span>";;
}



