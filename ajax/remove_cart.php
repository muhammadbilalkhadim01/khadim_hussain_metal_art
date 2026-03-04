<?php
session_start();
$user_id = session_id();
require_once('../admin/database.php');

$cart_id = $_POST['c_id'];

$query = "DELETE FROM cart_temp WHERE id = '$cart_id'";
$delete = db::query($query);

if ($delete) {
    echo "Product deleted from cart.";
}
