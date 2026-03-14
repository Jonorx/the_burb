<?php
session_start();

require_once "../classes/SuperAdmin.php";

$keyword = $_POST['keyword'] ?? '';

$superadmin = new SuperAdmin;
$results = $superadmin->searchComments($keyword);

// Return as JSON
echo json_encode($results);
