<?php
session_start();
require_once('../admin/database.php');

$color_id = $_POST['color_id'];


$query = "SELECT * FROM product_sizes WHERE color_id='$color_id'";
$sizes = db::getRecords($query);




if ($sizes != NULL) {
    $first_size = 0;
    foreach ($sizes as $size) {

?>

        <label class="container-input" style="padding-left: 10px;">
            <input onclick="size_stock('<?php echo $size['count'];  ?>')" <?php if ($first_size == 0) {
                                                                                echo "checked";
                                                                            }  ?> value="<?php echo $size['id'];  ?>" type="radio" name="size">
            <div class="selected"><?php echo $size['size'];   ?></div>
        </label>


<?php
        $first_size = 1;
    }
}
?>