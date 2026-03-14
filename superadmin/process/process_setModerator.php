<?php
require_once "../classes/SuperAdmin.php";
$s = new SuperAdmin;

$member_id = $_POST['member_id'];
$community_id = $_POST['community_id'];

$result = $s->setModerator($member_id, $community_id);

echo json_encode($result);
