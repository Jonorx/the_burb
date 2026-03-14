<?php
require_once '../classes/SuperAdmin.php';

$superAdmin = new SuperAdmin;

if(isset($_POST['id'])) {
    $success = $superAdmin->updateMember(
        $_POST['id'],
        $_POST['fullname'],
        $_POST['email'],
       
        $_POST['status'],
        $_POST['bio'],
        $_POST['dob']
    );

    header('Content-Type: application/json');
    echo json_encode(['status' => $success ? 'success' : 'error']);
}
