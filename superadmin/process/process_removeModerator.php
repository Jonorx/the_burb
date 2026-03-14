<?php
require_once "../classes/SuperAdmin.php";
$s = new SuperAdmin;

$member_id = $_POST['memberId'];
$community_id = $_POST['communityId'];

$result = $s->removeModerator($member_id, $community_id);

echo json_encode($result);
