<?php
session_start();
$user_id = session_id();
require_once('../admin/database.php');

$query = "SELECT * FROM cart_temp WHERE user_id='$user_id'";
$carts = db::getRecords($query);

if ($carts) {

    $count = count($carts);
} else {
    $count = 0;
}


echo $count;
