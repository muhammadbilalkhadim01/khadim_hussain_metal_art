<?php
// ✅ SEO: Page-specific meta tags — set BEFORE include("header.php")
$page_title       = "Khadim Hussain Metal Art | Aluminum Furniture, Metal Gates & Grills Manufacturer – Lahore";
$page_description = "Khadim Hussain Metal Art is Pakistan's trusted manufacturer of aluminum outdoor furniture, custom metal main gates, iron railings, grills and decorative metal art. Factory-direct pricing, Lahore.";
$page_keywords    = "aluminum furniture manufacturer Lahore, metal main gate manufacturer Pakistan, iron railings grills, decorative metal art, cast aluminum chairs tables, custom metal gates Lahore, Khadim Hussain Metal Art";
$page_canonical   = "https://www.khadimhussainmetalart.com/index.php";

include("header.php");

$query = "SELECT * from banners";
$banners = db::getRecords($query);
?>

<style>
    .overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1;
        border-radius: 30px;
    }
    .slider-content { position: relative; z-index: 2; }
</style>

<!-- ═══════════════════════════════════
     HERO SECTION
     SEO: H1 from DB, descriptive aria-label
════════════════════════════════════ -->
<section class="home-slider position-relative" aria-label="Khadim Hussain Metal Art – Hero Slider">
    <div class="container">
        <div class="home-slide-cover mt-30">
            <div class="hero-slider-1 style-4 dot-style-1 dot-style-1-position-1">
                <?php
                if ($banners != null) {
                    foreach ($banners as $banner) { ?>
                        <div class="single-hero-slider single-animation-wrap"
                             style="background-image: url('admin/uploads/banners/<?php echo htmlspecialchars($banner['image_name']); ?>'); position: relative;">
                            <div class="overlay"></div>
                            <div class="slider-content">
                                <!-- ✅ SEO: H1 — most important tag, one per page -->
                                <h1 class="display-2 mb-40 text-white">
                                    <?php echo htmlspecialchars($banner['banner_title']); ?>
                                </h1>
                                <p style="color: white;">
                                    <?php echo strip_tags($banner['banner_description']); ?>
                                </p>
                                <a href="shop.php" class="btn" style="margin-top:30px;"
                                   title="View all aluminum furniture, gates and metal art products">
                                   Our Products
                                </a>
                            </div>
                        </div>
                <?php }
                } else { ?>
                    <!-- Fallback if no banners in DB -->
                    <div class="single-hero-slider single-animation-wrap"
                         style="background: linear-gradient(135deg,#1a1a1a,#3a3a3a); position: relative;">
                        <div class="overlay"></div>
                        <div class="slider-content">
                            <h1 class="display-2 mb-40 text-white">
                                Premium Metal Art &amp; Aluminum Furniture Manufacturer in Pakistan
                            </h1>
                            <p style="color:white;">
                                Custom-crafted gates, railings, grills, outdoor furniture &amp; decorative metal art — built to last, designed to impress.
                            </p>
                            <a href="shop.php" class="btn" style="margin-top:30px;">Our Products</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="slider-arrow hero-slider-1-arrow"></div>
        </div>
    </div>
</section>
<!-- Hero Section End -->


<!-- ═══════════════════════════════════
     ABOUT SECTION
     SEO: H2 with keywords, descriptive alt text
════════════════════════════════════ -->
<div class="page-content pt-50">
    <div class="container">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">
                <section class="row align-items-center mb-50">
                    <div class="col-lg-6">
                        <!-- ✅ SEO: Descriptive alt text with keywords -->
                        <img src="assets/imgs/about/about-2.jpg"
                             alt="Khadim Hussain Metal Art – Aluminum and metal casting workshop in Lahore, Pakistan"
                             class="border-radius-15 mb-md-3 mb-lg-0 mb-sm-4"
                             loading="lazy" />
                    </div>
                    <div class="col-lg-6">
                        <div class="pl-25">
                            <!-- ✅ SEO: H2 with primary keywords -->
                            <h2 class="mb-30">About Khadim Hussain Metal Art – Pakistan's Trusted Metal Manufacturer</h2>

                            <p class="mb-25">
                                <strong>Khadim Hussain Metal Art</strong> is a trusted name in metal craftsmanship and aluminum manufacturing in Pakistan. We specialize in both metal and aluminum casting, offering complete solutions — from raw material production to fully finished, ready-to-sell products.
                            </p>
                            <p class="mb-25">
                                Our product range includes high-quality <strong>outdoor aluminum furniture</strong> — chairs, tables, and benches — along with expertly crafted <strong>railings, grills, windows, decorative frames</strong>, and artistic metal pieces, all designed for durability and timeless appeal.
                            </p>
                            <p class="mb-25">
                                We also design and manufacture <strong>custom main gates and entrance gates</strong> that add a bold, lasting identity to any home or commercial property. Every item reflects our passion for craftsmanship, innovation, and customer satisfaction.
                            </p>
                            <a href="about.php" class="btn btn-fill-out btn-block mt-30 text-center"
                               title="Learn more about Khadim Hussain Metal Art">
                               Read More
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<!-- About Section End -->


<!-- ═══════════════════════════════════
     CATEGORIES SECTION
     SEO: H2 with keyword, alt text on images
════════════════════════════════════ -->
<section class="popular-categories section-padding pt-100">
    <div class="container wow animate__animated animate__fadeIn">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <!-- ✅ SEO: H3 kept as original, keyword added -->
                        <div class="title">
                            <h3 style="text-align:center; margin-bottom:50px;">
                                Our Metal Art Product Categories
                            </h3>
                        </div>
                        <div class="slider-arrow slider-arrow-2 flex-right carausel-10-columns-arrow" id="carausel-10-columns-arrows"></div>
                    </div>
                    <div class="carausel-10-columns-cover position-relative">
                        <div class="carausel-10-columns" id="carausel-10-columns">
                            <?php
                            $query = "SELECT * FROM categories";
                            $categories = db::getRecords($query);
                            if ($categories != null) {
                                foreach ($categories as $category) { ?>
                                    <div class="card-2 bg-9 wow animate__animated animate__fadeInUp" data-wow-delay=".1s" style="min-height:123px!important;">
                                        <figure class="img-hover-scale overflow-hidden" style="min-height:80px;">
                                            <a href='shop.php?cat_id=<?php echo (int)$category['id']; ?>'
                                               title="Browse <?php echo htmlspecialchars($category['title']); ?> products">
                                                <img src="admin/uploads/categories/<?php echo rawurlencode($category['image_name']); ?>"
                                                     alt="<?php echo htmlspecialchars($category['title']); ?>"
                                                     loading="lazy" />
                                            </a>
                                        </figure>
                                        <h6>
                                            <a href='shop.php?cat_id=<?php echo (int)$category['id']; ?>'>
                                                <?php echo htmlspecialchars($category['title']); ?>
                                            </a>
                                        </h6>
                                    </div>
                            <?php }
                            } ?>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12 col-md-12 text-center">
                            <a href="catagories.php" class="btn btn-fill-out btn-block mt-30 text-center"
                               title="View all metal art product categories">
                               View More Categories
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Categories Section End -->


<!-- ═══════════════════════════════════
     WHY CHOOSE US SECTION
     SEO: Keyword-rich H2, structured content
════════════════════════════════════ -->
<div class="page-content pt-80">
    <div class="container">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">
                <section class="row align-items-center mb-50">
                    <div class="col-lg-6">
                        <div class="pl-25">
                            <h3 class="mb-20" style="color:#EFC205;">Why Choose Us?</h3>
                            <!-- ✅ SEO: H3 with brand name keyword -->
                            <h3 class="mb-10">Khadim Hussain Metal Art – Quality You Can Trust</h3>

                            <p class="mb-10">
                                <b style="font-weight:700;color:black;">Exceptional Craftsmanship:</b> Every product we create reflects years of experience and meticulous attention to detail — from intricate grillwork to bold gates and elegant aluminum furniture.
                            </p>

                            <h3 class="mb-10">
                                <b style="font-weight:700;color:black;">100% In-House Production:</b>
                            </h3>
                            <p class="mb-10">
                                We manage the entire manufacturing process in-house — from raw metal and aluminum casting to the final finishing touches. This ensures premium quality and on-time delivery every time.
                            </p>

                            <h3 class="mb-10">
                                <b style="font-weight:700;color:black;">Wide Diverse Product Range:</b>
                            </h3>
                            <p class="mb-10">
                                <b style="font-weight:700;color:black;">Tailored Solutions for Every Need:</b> Whether it's outdoor aluminum furniture, custom main gates, decorative metal art, or window grills — we offer fully customized solutions that match your style and requirements perfectly.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-3">
                        <!-- ✅ SEO: Descriptive alt text -->
                        <img src="assets/imgs/about/about-3.jpg"
                             alt="Khadim Hussain Metal Art – In-house aluminum and metal manufacturing facility showing skilled craftsmanship"
                             class="border-radius-15 mb-md-3 mb-lg-0 mb-sm-4"
                             loading="lazy" />
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<!-- Why Choose Us Section End -->


<!-- ═══════════════════════════════════
     FEATURED PRODUCTS
     SEO: H2 keyword, alt text, Schema markup
════════════════════════════════════ -->
<section class="section-padding pb-100">
    <div class="container">
        <div class="row mb-50">
            <div class="col-lg-12">
                <!-- ✅ SEO: H2 with keyword variation -->
                <h2 class="text-center">Our Featured Metal Art &amp; Aluminum Products</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">
                <div class="row">
                    <div class="col-lg-12 col-md-12 wow animate__animated animate__fadeIn" data-wow-delay=".4s">
                        <div class="tab-content" id="myTabContent-1">
                            <div class="tab-pane fade show active" id="tab-one-1" role="tabpanel" aria-labelledby="tab-one-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative" style="text-align: -webkit-center;">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-arrows" style="top: 16%;"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                        <?php
                                        $query = "SELECT * FROM products WHERE product_feature='1' ORDER BY id DESC";
                                        $fproducts = db::getRecords($query);

                                        $query = "SELECT * FROM products";
                                        $products = db::getRecords($query);

                                        $display = ($fproducts != null) ? $fproducts : $products;

                                        if ($display != null) {
                                            foreach ($display as $fproduct) {
                                                $fproduct_id = $fproduct['id'];
                                                $query = "SELECT * FROM product_images WHERE product_id='$fproduct_id'";
                                                $product_images = db::getRecords($query);
                                                $query = "SELECT * FROM product_sizes WHERE product_id='$fproduct_id'";
                                                $size = db::getRecord($query);
                                                $img = !empty($product_images[0]['product_image_name']) ? $product_images[0]['product_image_name'] : '';
                                        ?>
                                                <!-- ✅ SEO: Schema.org Product markup -->
                                                <div class="product-cart-wrap" itemscope itemtype="https://schema.org/Product">
                                                    <meta itemprop="name" content="<?php echo htmlspecialchars($fproduct['product_title']); ?>" />
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href='single_product.php?p_id=<?php echo (int)$fproduct['id']; ?>'
                                                               title="<?php echo htmlspecialchars($fproduct['product_title']); ?>">
                                                                <!-- ✅ SEO: Descriptive alt text -->
                                                                <img src="./admin/uploads/products/<?php echo htmlspecialchars($img); ?>"
                                                                     style="height:200px; object-fit:cover; width:100%;"
                                                                     alt="<?php echo htmlspecialchars($fproduct['product_title']); ?> – Aluminum Metal Art by Khadim Hussain Metal Art, Lahore"
                                                                     itemprop="image"
                                                                     loading="lazy">
                                                            </a>
                                                        </div>
                                                        <div class="product-action-1">
                                                            <a href="single_product.php?p_id=<?php echo (int)$fproduct['id']; ?>"
                                                               class="action-btn small hover-up"
                                                               aria-label="View <?php echo htmlspecialchars($fproduct['product_title']); ?>">
                                                               <i class="fi-rs-eye"></i>
                                                            </a>
                                                        </div>
                                                        <?php if ($fproduct['sale'] == '1') { ?>
                                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                                <span class="sale">Sale</span>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="product-content-wrap text-center mt-3">
                                                        <h2 itemprop="name">
                                                            <a href='single_product.php?p_id=<?php echo (int)$fproduct['id']; ?>'>
                                                                <?php echo htmlspecialchars($fproduct['product_title']); ?>
                                                            </a>
                                                        </h2>
                                                        <a class='btn w-100 hover-up'
                                                           href='single_product.php?p_id=<?php echo (int)$fproduct['id']; ?>'
                                                           title="View details of <?php echo htmlspecialchars($fproduct['product_title']); ?>">
                                                           View Detail
                                                        </a>
                                                    </div>
                                                </div>
                                        <?php }
                                        } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Featured Products Section End -->


<!-- ═══════════════════════════════════
     CTA SECTION
     SEO: Keyword-rich H2, two CTA buttons
════════════════════════════════════ -->
<section class="newsletter mb-15 wow animate__animated animate__fadeIn">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="position-relative newsletter-inner">
                    <div class="newsletter-content">
                        <!-- ✅ SEO: Keyword-rich heading -->
                        <h2 class="mb-20 text-white">
                            Handcrafted Metal Creations <br> Built to Last, Designed to Impress
                        </h2>
                        <p class="mb-20 text-white">
                            Explore our wide range of aluminum furniture, custom main gates, grills, railings and decorative metal art — all crafted with precision and passion at our Lahore factory.
                        </p>
                        <a href="shop.php" style="background-color:#924B23; color:white;"
                           class="btn btn-fill-out btn-block mt-30 text-center"
                           title="Browse all metal art products">
                           Show Products
                        </a>
                    </div>
                    <img src="assets/imgs/about/cta.png"
                         class="d-none d-lg-block w-75"
                         alt="Khadim Hussain Metal Art – Decorative aluminum and metal products showcase"
                         loading="lazy" />
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA Section End -->


<!-- ═══════════════════════════════════
     LATEST PRODUCTS
     SEO: H2 keyword, Schema markup, alt text
════════════════════════════════════ -->
<div class="container pt-100 pb-100">
    <div class="row mb-50">
        <div class="col-lg-12">
            <!-- ✅ SEO: H2 with keyword variation -->
            <h2 class="text-center">Our Latest Aluminum &amp; Metal Art Products</h2>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-10 col-lg-12 m-auto">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row product-grid">
                        <?php
                        $query = "SELECT * FROM products ORDER BY id DESC LIMIT 6";
                        $products = db::getRecords($query);

                        if ($products != null) {
                            foreach ($products as $product) {
                                $product_id = $product['id'];
                                $query = "SELECT * FROM product_images WHERE product_id='$product_id'";
                                $product_images = db::getRecords($query);
                                $query = "SELECT * FROM product_sizes WHERE product_id='$product_id'";
                                $size = db::getRecord($query);
                                $img = !empty($product_images[0]['product_image_name']) ? $product_images[0]['product_image_name'] : '';
                        ?>
                                <div class="col-lg-4 col-md-6 col-12 col-sm-6">
                                    <!-- ✅ SEO: Schema.org Product -->
                                    <div class="product-cart-wrap mb-30" itemscope itemtype="https://schema.org/Product">
                                        <meta itemprop="name" content="<?php echo htmlspecialchars($product['product_title']); ?>" />
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href='single_product.php?p_id=<?php echo (int)$product['id']; ?>'
                                                   title="<?php echo htmlspecialchars($product['product_title']); ?> – Khadim Hussain Metal Art">
                                                    <!-- ✅ SEO: Descriptive alt text -->
                                                    <img src="./admin/uploads/products/<?php echo htmlspecialchars($img); ?>"
                                                         style="height:300px; object-fit:cover; width:100%;"
                                                         alt="<?php echo htmlspecialchars($product['product_title']); ?> – Custom Metal Art Product, Lahore Pakistan"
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
                                                       Show Details
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php }
                        } ?>

                        <div class="col-lg-12 col-md-12 text-center">
                            <a href="shop.php" class="btn btn-fill-out btn-block mt-30 text-center"
                               title="Browse all aluminum furniture, gates and metal art products">
                               Show More Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Latest Products Section End -->

<?php include("footer.php"); ?>