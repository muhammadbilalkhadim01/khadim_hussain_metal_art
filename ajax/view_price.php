<?php
require_once('../admin/database.php');

$db = db::open();
$product_id = $_POST['p_id'];
$size = $_POST['size'];

$query = "SELECT * FROM products  WHERE id='$product_id'";
$product = db::getRecord($query);

$query = "SELECT * FROM product_sizes  WHERE size='$size' AND  product_id='$product_id'";
$selected_size = db::getRecord($query);

if ($product['sale'] == '1') {
    $price = $selected_size['price'];
    $dis_pri = $price - ($price * $product['product_discount']/100);
} else {
    $price = $selected_size['price'];
}
?>
<!-- Price display commented out
<div class="product-price primary-color float-left">
    <?php  if($product['sale']=='1'){    ?>
    <span class="text-brand" style="font-size: 58px; text-decoration: none;font-weight: 900;">€<?php echo $dis_pri; ?></span>
    <span class="old-price font-md ml-15">€<?php  echo $price;?> </span>
    <input type="hidden" name="price" id="price" value="<?php echo $dis_pri; ?>">
    <input type="hidden" name="size" id="size" value="<?php echo $selected_size['size'] ?>">
    <?php  }else { ?>
        <span class="text-brand" style="font-size: 58px; text-decoration: none;font-weight: 900;">€<?php  echo $price;?> </span>
        <input type="hidden" name="price" id="price" value="<?php echo $price; ?>">
          <input type="hidden" name="size" id="size" value="<?php echo $selected_size['size'] ?>">
    <?php    }  ?>
</div>
-->
