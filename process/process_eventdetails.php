<?php
require_once "../classes/Event.php";
session_start();

$eventId = (int)($_POST['event_id'] ?? 0);
$userId  = $_SESSION['user_online'] ?? 0;

$event = new Event;
$data  = $event->getEventById($eventId);

if($data){
    $alreadyRegistered = $event->isUserRegistered($eventId, $userId);
    echo json_encode([
        'success' => true,
        'event' => $data,
        'alreadyRegistered' => $alreadyRegistered
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Event not found']);
}
