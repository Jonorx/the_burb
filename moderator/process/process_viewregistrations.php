<?php

require_once '../classes/Moderator.php';

header('Content-Type: application/json');

try {
    $eventId = (int)$_POST['event_id'];
    $event = new Moderator;
    $registrations = $event->getRegistrations($eventId);

    if ($registrations) {
        echo json_encode(['success' => true, 'attendees' => $registrations]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No registrations found']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
