<?php
session_start();

if (isset($_POST['community_id'])) {
    $_SESSION['current_community'] = (int)$_POST['community_id'];
    // Redirect to your community dashboard page
    header("Location: ../index.php");
    exit;
} else {
    // fallback if no ID provided
    header("Location: ../profile.php");
    exit;
}
