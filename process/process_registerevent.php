<?php
require_once "../classes/Event.php";
session_start();

$userId = $_SESSION['user_online'] ?? 0;
$eventId = (int)($_POST['event_id'] ?? 0);

if(!$userId){
    echo json_encode(['success' => false, 'error' => 'You must be logged in']);
    exit;
}

$event = new Event;
$success = $event->registerForEvent($eventId, $userId);

echo json_encode(['success' => $success, 'error' => $success ? null : 'Already registered or failed']);
