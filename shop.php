<?php
// ✅ SEO: Page-specific meta tags
$page_title       = "Shop – Aluminum Furniture, Metal Gates, Railings & Grills | Khadim Hussain Metal Art";
$page_description = "Shop our full range of aluminum outdoor furniture, custom metal main gates, iron railings, grills, windows and decorative metal art. Factory-direct from Lahore, Pakistan.";
$page_keywords    = "buy aluminum furniture Pakistan, metal gates for sale Lahore, iron railings grills shop, decorative metal art buy, custom metal products Khadim Hussain";
$page_canonical   = "https://www.khadimhussainmetalart.com/shop.php";

include("header.php");

$allCategories = null;
$sub_categories = null;

if (isset($_GET['filter_product'])) {
    $selectedCategories = isset($_GET['checkboxCategory']) && is_array($_GET['checkboxCategory']) ? $_GET['checkboxCategory'] : array();
    $selectedRegions    = isset($_GET['checkboxRegions'])  && is_array($_GET['checkboxRegions'])  ? $_GET['checkboxRegions']  : array();

    $query = "SELECT p.* FROM products p
              LEFT JOIN categories c ON p.category_id = c.id
              LEFT JOIN regions r ON p.region = r.id
              WHERE 1";

    if (!empty($selectedCategories)) {
        $categoryIds = array();
        foreach ($selectedCategories as $selectedCategory) {
            $categoryIds[] = "c.title = '" . addslashes($selectedCategory) . "'";
        }
        $query .= " AND (" . implode(" OR ", $categoryIds) . ")";
    }

    if (!empty($selectedRegions)) {
        $regionIds = array();
        foreach ($selectedRegions as $selectedRegion) {
            $regionIds[] = "r.region_name = '" . addslashes($selectedRegion) . "'";
        }
        $query .= " AND (" . implode(" OR ", $regionIds) . ")";
    }

    $query .= " ORDER BY p.id DESC";
    $products = db::getRecords($query);

    $allCategoriesQuery = "SELECT * FROM categories";
    $allCategories = db::getRecords($allCategoriesQuery);

    $allregionsQuery = "SELECT * FROM regions";
    $allregions = db::getRecords($allregionsQuery);

} elseif (isset($_GET['cat_id'])) {
    $cat_id = (int)$_GET['cat_id'];
    $query = "SELECT * FROM products WHERE category_id='$cat_id' ORDER BY id DESC";
    $products = db::getRecords($query);

    $subCategoryQuery = "SELECT * FROM sub_categories WHERE category_id = '$cat_id'";
    $sub_categories = db::getRecords($subCategoryQuery);

    // ✅ SEO: Dynamic title when browsing category
    $catQuery = "SELECT * FROM categories WHERE id = '$cat_id'";
    $currentCat = db::getRecord($catQuery);
    if ($currentCat) {
        $page_title       = htmlspecialchars($currentCat['title']) . " – Metal Art Products | Khadim Hussain Metal Art";
        $page_description = "Browse our " . htmlspecialchars($currentCat['title']) . " products – handcrafted aluminum and metal products by Khadim Hussain Metal Art, Lahore, Pakistan.";
    }

} elseif (isset($_GET['sub_cat_id'])) {
    $sub_cat_id = (int)$_GET['sub_cat_id'];
    $query = "SELECT * FROM products WHERE sub_category = '$sub_cat_id' ORDER BY id DESC";
    $products = db::getRecords($query);

} else {
    $query = "SELECT * FROM products ORDER BY id DESC";
    $products = db::getRecords($query);

    $allCategoriesQuery = "SELECT * FROM categories";
    $allCategories = db::getRecords($allCategoriesQuery);

    $allregionsQuery = "SELECT * FROM regions";
    $allregions = db::getRecords($allregionsQuery);
}
?>

<div class="page-header mt-30 mb-50">
    <div class="container">
        <div class="archive-header">
            <div class="row align-items-center">
                <div class="col-xl-3">
                    <!-- ✅ SEO: H1 with keyword -->
                    <h1 class="mb-15 text-white">Shop Metal Art Products</h1>
                    <div class="breadcrumb text-white">
                        <a href='index.php' class="text-white" rel='nofollow'><i class="fi-rs-home mr-5"></i>Home</a>
                        <span></span> Shop
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-30">
    <div class="row flex-row-reverse">
        <div class="col-lg-4-5">
            <div class="row product-grid">
                <?php
                // ✅ Fixed: Removed duplicate product loop from original
                if ($products != null) {
                    foreach ($products as $product) {
                        $product_id = $product['id'];
                        $query = "SELECT * FROM product_sizes WHERE product_id='$product_id'";
                        $size = db::getRecord($query);
                        $query = "SELECT * FROM product_images WHERE product_id='$product_id'";
                        $product_images = db::getRecords($query);
                        $img = !empty($product_images[0]['product_image_name']) ? $product_images[0]['product_image_name'] : '';
                ?>
                        <div class="col-lg-3 col-md-6 col-12 col-sm-6">
                            <!-- ✅ SEO: Schema.org Product markup -->
                            <div class="product-cart-wrap mb-30" itemscope itemtype="https://schema.org/Product">
                                <meta itemprop="name" content="<?php echo htmlspecialchars($product['product_title']); ?>" />
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href='single_product.php?p_id=<?php echo (int)$product['id']; ?>'
                                           title="<?php echo htmlspecialchars($product['product_title']); ?> – Khadim Hussain Metal Art">
                                            <!-- ✅ SEO: Descriptive alt text — was empty in original -->
                                            <img src="./admin/uploads/products/<?php echo htmlspecialchars($img); ?>"
                                                 style="height:250px; object-fit:cover; width:100%;"
                                                 alt="<?php echo htmlspecialchars($product['product_title']); ?> – Metal Art Product by Khadim Hussain Metal Art Lahore"
                                                 itemprop="image"
                                                 loading="lazy">
                                        </a>
                                    </div>
                                    <div class="product-action-1">
                                        <a href="single_product.php?p_id=<?php echo (int)$product['id']; ?>"
                                           class="action-btn"
                                           aria-label="View <?php echo htmlspecialchars($product['product_title']); ?>">
                                           <i class="fi-rs-eye"></i>
                                        </a>
                                    </div>
                                    <?php if ($product['sale'] == '1') { ?>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="sale">Sale</span>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="product-content-wrap mt-4 text-center">
                                    <h2 itemprop="name">
                                        <a href='single_product.php?p_id=<?php echo (int)$product['id']; ?>'>
                                            <?php echo htmlspecialchars($product['product_title']); ?>
                                        </a>
                                    </h2>
                                    <div class="product-card-bottom" style="display:block;">
                                        <div class="add-cart">
                                            <a class='add'
                                               href='single_product.php?p_id=<?php echo (int)$product['id']; ?>'
                                               style="color:white;"
                                               title="View details">
                                               View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php }
                } else {
                    echo "<div class='my-5 text-center'><h3>No Products Found</h3><p>Please browse our <a href='catagories.php'>categories</a> or <a href='contact.php'>contact us</a> for a custom order.</p></div>";
                } ?>
            </div>
        </div>

        <!-- Sidebar: Subcategories or All Categories filter -->
        <?php if ($sub_categories != null) : ?>
            <div class="col-lg-1-5 primary-sidebar sticky-sidebar">
                <div class="sidebar-widget widget-category-2 mb-30">
                    <h5 class="section-title style-1 mb-30">Sub Categories</h5>
                    <ul>
                        <?php foreach ($sub_categories as $sub_category) : ?>
                            <li>
                                <a href="shop.php?sub_cat_id=<?php echo (int)$sub_category['id']; ?>"
                                   title="<?php echo htmlspecialchars($sub_category['title']); ?>">
                                    <img src="admin/uploads/sub_categories/<?php echo htmlspecialchars($sub_category['sub_category_image']); ?>"
                                         alt="<?php echo htmlspecialchars($sub_category['title']); ?>"
                                         loading="lazy" />
                                    <?php echo htmlspecialchars($sub_category['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        <?php elseif ($allCategories != null) : ?>
            <div class="col-lg-1-5 primary-sidebar sticky-sidebar">
                <div class="sidebar-widget widget-category-2 mb-30">
                    <h5 class="section-title style-1 mb-30">All Categories</h5>
                    <ul>
                        <?php foreach ($allCategories as $category) : ?>
                            <li>
                                <a href="shop.php?cat_id=<?php echo (int)$category['id']; ?>"
                                   title="<?php echo htmlspecialchars($category['title']); ?>">
                                    <img src="admin/uploads/categories/<?php echo rawurlencode($category['image_name']); ?>"
                                         alt="<?php echo htmlspecialchars($category['title']); ?>"
                                         loading="lazy" />
                                    <?php echo htmlspecialchars($category['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <form method="GET" action="shop.php">
                    <div class="sidebar-widget price_range range mb-30">
                        <h5 class="section-title style-1 mb-20 text-capitalize">Filter by Category</h5>
                        <div class="list-group">
                            <div class="list-group-item mb-10 mt-10">
                                <div class="custome-checkbox">
                                    <?php
                                    if ($allCategories != null) {
                                        foreach ($allCategories as $category) {
                                            $isChecked = !empty($selectedCategories) && in_array($category['title'], $selectedCategories) ? 'checked' : '';
                                    ?>
                                            <input class="form-check-input" type="checkbox"
                                                   name="checkboxCategory[]"
                                                   id="checkCategory<?php echo (int)$category['id']; ?>"
                                                   value="<?php echo htmlspecialchars($category['title']); ?>"
                                                   <?php echo $isChecked; ?>>
                                            <label class="form-check-label" for="checkCategory<?php echo (int)$category['id']; ?>">
                                                <span><?php echo htmlspecialchars($category['title']); ?></span>
                                            </label>
                                            <br>
                                    <?php }
                                    } ?>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-default" name="filter_product">
                            <i class="fi-rs-filter mr-5"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include("footer.php"); ?>