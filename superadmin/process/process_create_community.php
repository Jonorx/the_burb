<?php

require_once '../classes/SuperAdmin.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? null;
    $description = $_POST['description'] ?? null;

    if (!$name || !$description) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
        exit;
    }

    $superAdmin = new SuperAdmin;
    echo json_encode($superAdmin->createCommunity($name, $description));
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
