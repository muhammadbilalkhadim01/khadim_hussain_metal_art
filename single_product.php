<?php
// ✅ SEO: Real domain — update this to your live domain
$site_url = "https://www.khadimhussainmetalart.com";

include("header.php");

if (isset($_GET['slug'])) {
    // ✅ SEO: Clean slug-based URL e.g. /product/aluminum-chair
    $slug = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['slug']);
    $query = "SELECT * FROM products WHERE slug='$slug'";
    $product = db::getRecord($query);
    $product_id = $product['id'] ?? 0;
} elseif (isset($_GET['p_id'])) {
    // Fallback: old numeric URL still works
    $product_id = (int)$_GET['p_id'];
    $query = "SELECT * FROM products WHERE id='$product_id'";
    $product = db::getRecord($query);
} else {
    echo '<script>location="./index.php"</script>';
    exit;
}

if ($product == null) {
    echo '<script>location="./index.php"</script>';
    exit;
}

$query = "SELECT * FROM product_images WHERE product_id='$product_id'";
$product_images = db::getRecords($query);
$category_id = $product['category_id'];

$query = "SELECT * FROM product_sizes WHERE product_id='$product_id'";
$size = db::getRecord($query);

// ✅ SEO: Get category name for breadcrumb and meta
$query = "SELECT * FROM categories WHERE id='{$category_id}'";
$category = db::getRecord($query);

// ✅ SEO: Dynamic meta tags using real product data
$page_title       = htmlspecialchars($product['product_title']) . " | Khadim Hussain Metal Art – Lahore Pakistan";
$page_description = htmlspecialchars(substr(strip_tags($product['product_description']), 0, 155)) . " – Handcrafted by Khadim Hussain Metal Art, Lahore.";
$page_canonical   = $site_url . "/single_product.php?p_id=" . $product_id;
$first_img        = !empty($product_images[0]['product_image_name']) ? $site_url . "/admin/uploads/products/" . $product_images[0]['product_image_name'] : "";
$page_image       = $first_img;
?>

<div class="page-header mt-30">
    <div class="container">
        <div class="archive-header">
            <div class="row align-items-center">
                <div class="col-xl-12">
                    <!-- ✅ SEO: H1 with product title -->
                    <h1 class="mb-15 text-white"><?php echo htmlspecialchars($product['product_title']); ?></h1>
                    <div class="breadcrumb text-white">
                        <a href='index.php' class="text-white" rel='nofollow'><i class="fi-rs-home mr-5"></i>Home</a>
                        <span></span>
                        <?php if ($category) { ?>
                            <a href="shop.php?cat_id=<?php echo (int)$category_id; ?>" class="text-white">
                                <?php echo htmlspecialchars($category['title']); ?>
                            </a>
                            <span></span>
                        <?php } ?>
                        <?php echo htmlspecialchars($product['product_title']); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ SEO: Schema.org Product structured data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "<?php echo htmlspecialchars($product['product_title']); ?>",
  "description": "<?php echo htmlspecialchars(substr(strip_tags($product['product_description']), 0, 200)); ?>",
  "image": "<?php echo $first_img; ?>",
  "url": "<?php echo $page_canonical; ?>",
  "brand": {
    "@type": "Brand",
    "name": "Khadim Hussain Metal Art"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "Khadim Hussain Metal Art",
    "url": "<?php echo $site_url; ?>"
  },
  "offers": {
    "@type": "Offer",
    "priceCurrency": "PKR",
    "availability": "https://schema.org/InStock",
    "seller": {
      "@type": "Organization",
      "name": "Khadim Hussain Metal Art"
    }
  }
}
</script>

<style>
    .slick-slide {
        display: none;
        height: 100%;
        min-height: 1px;
        display: flex !important;
        justify-content: center !important;
    }
</style>

<div class="container mb-30 pt-100 pb-100">
    <div class="row">
        <div class="col-xl-10 col-lg-12 m-auto">
            <div class="row">
                <div class="col-xl-12">
                    <div class="product-detail accordion-detail">
                        <div class="row mb-50 mt-30">

                            <!-- Product Images -->
                            <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                                <div class="detail-gallery">
                                    <div class="product-image-slider">
                                        <?php
                                        if ($product_images != null) {
                                            foreach ($product_images as $product_image) { ?>
                                                <figure class="border-radius-10">
                                                    <!-- ✅ SEO: Descriptive alt text — was generic in original -->
                                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($product_image['product_image_name']); ?>"
                                                         style="height:500px; object-fit:cover; width:100%;"
                                                         alt="<?php echo htmlspecialchars($product['product_title']); ?> – Metal Art Product by Khadim Hussain Metal Art, Lahore Pakistan"
                                                         loading="lazy" />
                                                </figure>
                                        <?php }
                                        } ?>
                                    </div>
                                    <!-- Thumbnails -->
                                    <div class="slider-nav-thumbnails">
                                        <?php
                                        if ($product_images != null) {
                                            foreach ($product_images as $product_image) { ?>
                                                <div>
                                                    <img src="admin/uploads/products/<?php echo htmlspecialchars($product_image['product_image_name']); ?>"
                                                         alt="<?php echo htmlspecialchars($product['product_title']); ?> thumbnail"
                                                         loading="lazy" />
                                                </div>
                                        <?php }
                                        } ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="col-md-6 col-sm-12 col-xs-12 align-self-center">
                                <div class="detail-info pr-30 pl-30">
                                    <?php if ($product['sale'] == '1') { ?>
                                        <span class="stock-status out-stock" style="color:white;background-color:#924B23;">Sale</span>
                                    <?php } ?>

                                    <!-- ✅ SEO: H2 for product title (H1 already in breadcrumb header) -->
                                    <h2 class="title-detail"><?php echo htmlspecialchars($product['product_title']); ?></h2>

                                    <div class="short-desc mb-30">
                                        <p class="font-lg"><?php echo $product['product_description']; ?></p>
                                    </div>

                                    <div class="detail-extralink mb-50">
                                        <div class="product-extra-link2">
                                            <?php
                                            $product_title = $product['product_title'];
                                            // ✅ Fixed: Was localhost — now uses real domain variable
                                            $product_link   = $site_url . "/single_product.php?p_id=" . $product_id;
                                            $whatsapp_number = "923229745480"; // ✅ Updated to main business number
                                            $whatsapp_msg   = urlencode("Hello, I want to inquire about this product:\n\n*Product:* $product_title\n*Link:* $product_link");
                                            $whatsapp_url   = "https://wa.me/$whatsapp_number?text=$whatsapp_msg";
                                            ?>
                                            <a href="<?php echo $whatsapp_url; ?>" target="_blank" rel="noopener"
                                               style="display:inline-block; padding:0px 20px; border-radius:5px; border:0; height:50px; line-height:50px; font-weight:700; font-size:16px; color:white;"
                                               class="button button-buy-now"
                                               title="Buy <?php echo htmlspecialchars($product['product_title']); ?> on WhatsApp">
                                               <i class="fi-rs-whatsapp"></i> Buy Now on WhatsApp
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Description Tab -->
                        <div class="product-info">
                            <div class="tab-style3">
                                <ul class="nav nav-tabs text-uppercase">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description">Description</a>
                                    </li>
                                </ul>
                                <div class="tab-content shop_info_tab entry-main-content">
                                    <div class="tab-pane fade show active" id="Description">
                                        <div>
                                            <?php echo $product['product_description_long']; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

<script>
    function view_prices(product_id, size) {
        $.ajax({
            url: "./ajax/view_price.php",
            type: "POST",
            data: { p_id: product_id, size: size },
            success: function (response) { $("#price_div").html(response); },
        });
    }

    function add_to_cart(p_id) {
        var size     = document.getElementById('size').value;
        var quantity = document.getElementById('quantity').value;
        var price    = document.getElementById('price').value;
        $.ajax({
            url: "./ajax/add_to_cart.php",
            type: "POST",
            data: { p_id: p_id, size: size, price: price, quantity: quantity },
            success: function (response) { alert(response); update_cart_icon(); },
        });
    }

    function update_cart_icon() {
        $.ajax({
            url: "./ajax/update_cart_icon.php",
            type: "POST",
            data: {},
            success: function (response) { $("#cart_main_div").html(response); },
        });
    }
</script>