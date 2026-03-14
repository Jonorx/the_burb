<?php

session_start();

require_once '../classes/Moderator.php';

if(isset($_POST['id'])) {
    $moderator = new Moderator;
    $member = $moderator->getMemberById($_POST['id'], $_SESSION['current_community']);

    header('Content-Type: application/json');
    echo json_encode($member);
}
