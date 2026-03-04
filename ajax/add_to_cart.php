<?php
session_start();
require_once('../admin/database.php');

$product_id = $_POST['p_id'];
$size = $_POST['size'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$total_price=$quantity * $price;

$user_id=session_id();
$query = "SELECT * FROM products WHERE id ='$product_id'";
$product = db::getRecord($query);

$query = "SELECT * FROM cart_temp WHERE product_id ='$product_id' AND user_id='$user_id' AND size='$size'";
$cart = db::getRecord($query);

if($cart){
    $cart_product_quantity=$cart['quantity'];
    $cart_product_total_price=$cart['total_price'];

    $cart_product_updated_quantity=$cart_product_quantity+$quantity;

    $total_updated_price=$cart_product_updated_quantity*$price;

    $query = "UPDATE cart_temp SET quantity='$cart_product_updated_quantity',total_price='$total_updated_price' WHERE product_id = '$product_id' AND user_id='$user_id' AND size='$size'";
    $update = db::query($query);
    if( $update){
        echo "Product Quantity was updated in cart.";
    }

}else{

       $query = "INSERT INTO cart_temp (user_id,product_id,quantity,total_price,size) VALUES ('$user_id','$product_id','$quantity','$total_price','$size')";
        $insert = db::query($query);
        if($insert){
            echo "Product was added to cart.";
        }
}