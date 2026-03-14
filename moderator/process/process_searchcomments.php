<?php
session_start();

require_once "../classes/Moderator.php";

$keyword = $_POST['keyword'] ?? '';

$moderator = new Moderator;
$results = $moderator->searchComments($keyword, $_SESSION['current_community']);

// Return as JSON
echo json_encode($results);
