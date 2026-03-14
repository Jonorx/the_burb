<?php
session_start();

require_once "../classes/SuperAdmin.php";

$keyword = $_POST['keyword'] ?? '';

$superadmin = new SuperAdmin;
$results = $superadmin->searchPosts($keyword);

// Return as JSON
echo json_encode($results);
