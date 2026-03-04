<?php
// ✅ SEO: Page-specific meta tags
$page_title       = "All Product Categories | Khadim Hussain Metal Art – Aluminum Furniture, Gates & Grills";
$page_description = "Browse all metal art product categories at Khadim Hussain Metal Art – aluminum outdoor furniture, custom metal main gates, iron railings, decorative grills and more. Lahore, Pakistan.";
$page_keywords    = "metal art categories Pakistan, aluminum furniture category, metal gates category Lahore, iron railings grills categories, decorative metal art Khadim Hussain";
$page_canonical   = "https://www.khadimhussainmetalart.com/catagories.php";

include("header.php");
?>

<div class="page-header mt-30 mb-50">
    <div class="container">
        <div class="archive-header">
            <div class="row align-items-center">
                <div class="col-xl-3">
                    <!-- ✅ SEO: H1 with keyword -->
                    <h1 class="mb-15 text-white">Product Categories</h1>
                    <div class="breadcrumb text-white">
                        <a href='index.php' class="text-white" rel='nofollow'><i class="fi-rs-home mr-5"></i>Home</a>
                        <span></span> Categories
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="banners pt-100 pb-100">
    <div class="container">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">
                <!-- ✅ SEO: Added H2 heading to section -->
                <div class="row mb-40">
                    <div class="col-lg-12 text-center">
                        <h2>All Metal Art &amp; Aluminum Product Categories</h2>
                        <p style="color:#666; margin-top:10px;">Explore our complete range of handcrafted metal and aluminum products — manufactured and sold directly from our Lahore factory.</p>
                    </div>
                </div>

                <div class="row">
                    <?php
                    $query = "SELECT * FROM categories";
                    $categories = db::getRecords($query);
                    if ($categories != null) {
                        foreach ($categories as $category) { ?>
                            <div class="col-lg-4 col-md-6 pb-2 d-flex justify-content-center">
                                <div class="banner-img wow animate__ animate__fadeInUp animated"
                                     data-wow-delay="0"
                                     style="visibility:visible; animation-name:fadeInUp; position:relative; overflow:hidden;">

                                    <!-- Dark overlay -->
                                    <div style="position:absolute;top:0;left:0;width:100%;height:98%;background-color:rgba(0,0,0,0.4);z-index:1;border-bottom-left-radius:12px;border-bottom-right-radius:12px;"></div>

                                    <!-- ✅ SEO: Descriptive alt text — was empty in original -->
                                    <img src="admin/uploads/categories/<?php echo rawurlencode($category['long_image_name']); ?>"
                                         style="height:300px; width:100%; object-fit:cover;"
                                         alt="<?php echo htmlspecialchars($category['title']); ?> – Metal Art Products by Khadim Hussain Metal Art, Lahore"
                                         loading="lazy" />

                                    <div class="banner-text text-center">
                                        <h4 class="text-white"><?php echo htmlspecialchars($category['title']); ?></h4>
                                        <a class="btn btn-xs"
                                           href="shop.php?cat_id=<?php echo (int)$category['id']; ?>"
                                           title="Shop <?php echo htmlspecialchars($category['title']); ?> products">
                                           Shop Now <i class="fi-rs-arrow-small-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                    <?php }
                    } else { ?>
                        <div class="col-12 text-center py-5">
                            <h3>No categories found.</h3>
                            <p><a href="contact.php">Contact us</a> for a custom order.</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>