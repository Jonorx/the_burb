<?php

session_start();

require_once '../classes/Moderator.php';

header('Content-Type: application/json');

if(isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $moderator = new Moderator;

    $result = $moderator->activateMember($id);

    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Member already active or not found']);
    }
}
