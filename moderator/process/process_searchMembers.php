<?php

session_start();

require_once '../classes/Moderator.php';

if(isset($_POST['keyword'])) {
    $moderator = new Moderator;
    $members = $moderator->searchMembers($_POST['keyword'], $_SESSION['current_community']);

    header('Content-Type: application/json');
    echo json_encode($members);
}
