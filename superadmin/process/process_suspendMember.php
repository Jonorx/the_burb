<?php
require_once '../classes/SuperAdmin.php';

if(isset($_POST['id'])) {
    $superAdmin = new SuperAdmin;
    $success = $superAdmin->suspendMember($_POST['id']);

    header('Content-Type: application/json');
    echo json_encode(['status' => $success ? 'success' : 'error']);
}
