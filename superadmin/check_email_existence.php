<?php

require_once "classes/SuperAdmin.php";

$s = new SuperAdmin;
$email = $_GET['email'];
$rsp = $s->check_email($email);

if($rsp > 0){
    echo "<span class='text text-success'><strong>Email exists</strong></span>";
}
else{
    echo "<span class='text text-danger'>Email doesn't exist</span>";;
}



?>