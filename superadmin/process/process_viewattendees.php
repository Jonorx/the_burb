<?php
require_once '../classes/Moderator.php';

header('Content-Type: application/json');

try {
    $eventId = (int)$_POST['event_id'];
    $event = new Moderator;
    $attendees = $event->getRegistrations($eventId);

    if ($attendees) {
        echo json_encode(['success' => true, 'attendees' => $attendees]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No attendees found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
