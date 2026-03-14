<?php
session_start();
require_once "../classes/SuperAdmin.php";

$s = new SuperAdmin;

$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];

if(empty($id) || empty($name)){
    echo "<div class='text-danger'>All fields are required.</div>";
    exit;
}

$rsp = $s->edit_community($id, $name, $description);

if($rsp){
    echo "<div class='text-light'>Community updated successfully.</div>";
} else {
    echo "<div class='text-danger'>Failed to update community.</div>";
}
