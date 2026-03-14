<?php

require_once "classes/Moderator.php";

$m = new Moderator;
$email = $_GET['email'];
$rsp = $m->check_email($email);

if($rsp > 0){
    echo "<span class='text text-success'><strong>Email exists</strong></span>";
}
else{
    echo "<span class='text text-danger'>Email doesn't exist</span>";;
}



?>