<?php
require_once '../classes/SuperAdmin.php';

if(isset($_POST['keyword'])) {
    $superAdmin = new SuperAdmin;
    $members = $superAdmin->searchMembers($_POST['keyword']);

    header('Content-Type: application/json');
    echo json_encode($members);
}
