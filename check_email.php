<?php

require_once "classes/Member.php";
require_once "classes/Utility.php";

$member = new Member;
$email = $_GET['email'];
$rsp = $member->check_email($email);
$check = Utility::is_email($email);

if($check==false){
    echo "<span class='text text-danger'>Invalid Email format</span>";
}
elseif($rsp > 0){
    echo "<span class='text text-danger'>Email already in use</span>";
}
else{
    echo "<span class='text text-success'>Email is available</span>";;
}



?>