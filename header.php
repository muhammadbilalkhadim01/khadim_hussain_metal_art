<?php
if (!isset($_SESSION)) {
    session_set_cookie_params(86400);
    session_start();
    $user_id = session_id();
}
include('admin/database.php');

// ✅ SEO: Helper function — generates clean URL from slug or falls back to p_id
function product_url($product)
{
    if (!empty($product['slug'])) {
        return 'product/' . htmlspecialchars($product['slug']);
    }
    return 'single_product.php?p_id=' . (int)$product['id'];
}

// ============================================================
// ✅ SEO: Dynamic Meta System
// Set these variables BEFORE include("header.php") on each page
// ============================================================
// $page_title       = "Page Title | Khadim Hussain Metal Art";
// $page_description = "Page specific description...";
// $page_keywords    = "page specific keywords...";
// $page_canonical   = "https://www.khadimhussainmetalart.com/page.php";
// $page_image       = "https://www.khadimhussainmetalart.com/assets/imgs/og-image.jpg";
// ============================================================

$site_name  = "Khadim Hussain Metal Art";
$site_url   = "https://www.khadimhussainmetalart.com"; // ✅ UPDATE: your real domain
$site_phone = "+923229745480";
$site_email = "infokhma@gmail.com";

$meta_title       = isset($page_title)       ? $page_title       : "Khadim Hussain Metal Art | Aluminum Furniture, Metal Gates & Grills Manufacturer Pakistan";
$meta_description = isset($page_description) ? $page_description : "Khadim Hussain Metal Art is a leading manufacturer of aluminum outdoor furniture, metal main gates, railings, grills and decorative metal art in Pakistan. Custom designs, factory-direct pricing.";
$meta_keywords    = isset($page_keywords)    ? $page_keywords    : "aluminum furniture manufacturer Pakistan, metal gates manufacturer, cast aluminum chairs tables, iron railings grills, decorative metal art, custom main gates Lahore, Khadim Hussain Metal Art";
$meta_canonical   = isset($page_canonical)   ? $page_canonical   : $site_url . "/" . basename($_SERVER['PHP_SELF']);
$meta_image       = isset($page_image)       ? $page_image       : $site_url . "/assets/imgs/about/about-2.jpg";
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- ✅ SEO: Primary Meta Tags -->
    <title><?php echo htmlspecialchars($meta_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>" />
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>" />
    <meta name="author" content="Khadim Hussain Metal Art" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="<?php echo htmlspecialchars($meta_canonical); ?>" />

    <!-- ✅ SEO: Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Khadim Hussain Metal Art" />
    <meta property="og:title" content="<?php echo htmlspecialchars($meta_title); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($meta_canonical); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($meta_image); ?>" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:locale" content="en_PK" />

    <!-- ✅ SEO: Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($meta_title); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_description); ?>" />
    <meta name="twitter:image" content="<?php echo htmlspecialchars($meta_image); ?>" />

    <!-- ✅ SEO: Local SEO Geo Tags (Lahore, Pakistan) -->
    <meta name="geo.region" content="PK-PB" />
    <meta name="geo.placename" content="Lahore" />
    <meta name="geo.position" content="31.5204;74.3587" />
    <meta name="ICBM" content="31.5204, 74.3587" />

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/logo/khadim-hussain-metal-art-favicon.png" />

    <!-- ✅ SEO: Organization Schema JSON-LD -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Khadim Hussain Metal Art",
            "url": "<?php echo $site_url; ?>",
            "logo": "<?php echo $site_url; ?>/assets/logo-1.png",
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "<?php echo $site_phone; ?>",
                "contactType": "customer service",
                "availableLanguage": ["English", "Urdu"]
            },
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Madar-e-Millat Road",
                "addressLocality": "Lahore",
                "addressRegion": "Punjab",
                "addressCountry": "PK"
            },
            "email": "<?php echo $site_email; ?>"
        }
    </script>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/plugins/animate.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/css/main2cc5.css?v=5.6" />

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,ur',
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>

<body>

    <style>
        .VIpgJd-ZVi9od-l4eHX-hSRGPd {
            display: none !important;
        }

        .goog-te-gadget {
            font-family: arial;
            font-size: 0px;
            color: #666;
            line-height: normal;
            white-space: nowrap;
        }

        .goog-te-gadget .goog-te-combo {
            margin: 4px 0 !important;
            width: 100% !important;
            height: 30px !important;
            padding-left: 10px !important;
            box-shadow: none !important;
            padding-right: 22px;
            background: white;
        }
    </style>

    <!-- Quick view -->
    <div class="modal fade custom-modal" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body"></div>
            </div>
        </div>
    </div>

    <div id="cart_main_div">
        <header class="header-area header-style-1 header-height-2">

            <!-- ✅ SEO: Promotional bar with keyword -->
            <div class="mobile-promotion">
                <span>Premium Metal Art &amp; Aluminum Products — <strong>Custom Designs Available</strong></span>
            </div>

            <!-- Desktop Middle Header -->
            <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
                <div class="container">
                    <div class="header-wrap px-5">
                        <div class="logo">
                            <!-- ✅ SEO: Kept original h4 tag — no CSS change, added title attribute only -->
                            <!-- <a href='index.php' title="Khadim Hussain Metal Art - Home">
                                <h4 class="text-center">Khadim Hussain Metal Art</h4>
                            </a> -->
                            <a href='index.php' title="Khadim Hussain Metal Art">
                                <img style="width: 150px;" src="assets/imgs/logo/khadim-hussain-metal-art-logo.png" alt="Khadim Hussain Metal Art Logo" />
                            </a>
                        </div>
                        <div class="header-right">
                            <!-- ✅ SEO: Search form now submits to shop.php with GET params -->
                            <div class="search-style-2 d-flex justify-content-center">
                                <form action="shop.php" method="GET" role="search">
                                    <select name="cat_id" class="select-active">
                                        <option value="">All Categories</option>
                                        <?php
                                        $query = "SELECT * FROM categories";
                                        $categories = db::getRecords($query);
                                        if ($categories != NULL) {
                                            foreach ($categories as $category) { ?>
                                                <option value="<?php echo (int)$category['id']; ?>">
                                                    <?php echo htmlspecialchars($category['title']); ?>
                                                </option>
                                        <?php }
                                        } ?>
                                    </select>
                                    <input type="text" name="search" placeholder="Search aluminum furniture, gates, grills…" />
                                </form>
                            </div>
                            <div class="header-action-right">
                                <div class="header-action-2" id="">
                                    <div class="mobile-social-icon">
                                        <!-- ✅ SEO: Added descriptive alt text to social icons -->
                                        <a href="#" title="Follow us on Instagram" aria-label="Instagram">
                                            <img src="assets/imgs/theme/icons/icon-instagram-white.svg" alt="Khadim Hussain Metal Art on Instagram" />
                                        </a>
                                        <a href="#" title="Follow us on YouTube" aria-label="YouTube">
                                            <img src="assets/imgs/theme/icons/icon-youtube-white.svg" alt="Khadim Hussain Metal Art on YouTube" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Bottom Nav -->
            <div class="header-bottom header-bottom-bg-color sticky-bar">
                <div class="container">
                    <div class="header-wrap header-space-between position-relative">

                        <div class="header-nav d-none d-lg-flex">
                            <div class="main-categori-wrap d-none d-lg-block">
                                <a class="categories-button-active" href="#">
                                    <span class="fi-rs-apps"></span> <span class="et">Browse</span> All Categories
                                    <i class="fi-rs-angle-down"></i>
                                </a>
                                <div class="categories-dropdown-wrap categories-dropdown-active-large font-heading">
                                    <div class="d-flex categori-dropdown-inner">
                                        <?php
                                        $query = "SELECT * FROM categories";
                                        $categories = db::getRecords($query);
                                        if ($categories != NULL) {
                                            $count = 0;
                                            $totalCategories = count($categories);
                                            foreach ($categories as $category) {
                                                if ($count % 5 == 0) {
                                                    if ($count > 0) echo '</ul>';
                                                    echo '<ul' . ($count + 5 >= $totalCategories ? ' class="end"' : '') . '>';
                                                } ?>
                                                <li>
                                                    <!-- ✅ SEO: Added alt text and title to category images -->
                                                    <a href='shop.php?cat_id=<?php echo (int)$category['id']; ?>'
                                                        title="Browse <?php echo htmlspecialchars($category['title']); ?> – Khadim Hussain Metal Art">
                                                        <img class="rounded"
                                                            src="admin/uploads/categories/<?php echo rawurlencode($category['image_name']); ?>"
                                                            alt="<?php echo htmlspecialchars($category['title']); ?> – Metal Art Category"
                                                            loading="lazy" />
                                                        <?php echo htmlspecialchars($category['title']); ?>
                                                    </a>
                                                </li>
                                        <?php $count++;
                                            }
                                            echo '</ul>';
                                        } else {
                                            echo '<ul><li>No categories available</li></ul>';
                                        } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ✅ SEO: Main nav with aria-label for accessibility -->
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading">
                            <nav aria-label="Main navigation">
                                <ul>
                                    <li><a href='index.php' title="Home – Khadim Hussain Metal Art">Home</a></li>
                                    <li><a href='about.php' title="About Khadim Hussain Metal Art">About Us</a></li>
                                    <li><a href='shop.php' title="Shop Aluminum Furniture, Gates, Railings & Grills">Shop</a></li>
                                    <li><a href='catagories.php' title="All Metal Art Product Categories">Categories</a></li>
                                    <li><a href='contact.php' title="Contact Us – Get a Custom Quote">Contact Us</a></li>
                                </ul>
                            </nav>
                        </div>

                        <!-- ✅ SEO: Phone with tel: link -->
                        <div class="hotline d-none d-lg-flex">
                            <img src="assets/imgs/theme/icons/icon-headphone.svg" alt="Call us" />
                            <p class="align-self-center">
                                <a href="tel:+923229745480" title="Call Khadim Hussain Metal Art">+923229745480</a>
                            </p>
                        </div>

                        <div class="header-action-icon-2 d-block d-lg-none">
                            <div class="burger-icon burger-icon-white">
                                <span class="burger-icon-top"></span>
                                <span class="burger-icon-mid"></span>
                                <span class="burger-icon-bottom"></span>
                            </div>
                        </div>

                        <div class="header-action-right d-block d-lg-none">
                            <div class="header-action-2">
                                <h6>Khadim Hussain Metal Art</h6>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Mobile Menu -->
    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo">
                    <a href='index.php' title="Khadim Hussain Metal Art">
                        <img style="width: 100px;" src="assets/imgs/logo/khadim-hussain-metal-art-logo.png" alt="Khadim Hussain Metal Art Logo" />
                    </a>
                    <!-- <a href='index.php' title="Khadim Hussain Metal Art - Home">
                        <h4 class="text-center">Khadim Hussain Metal Art</h4>
                    </a> -->
                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close" aria-label="Close menu">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="mobile-menu-wrap mobile-header-border">
                    <nav aria-label="Mobile navigation">
                        <ul class="mobile-menu font-heading">
                            <li class="menu-item-has-children"><a href='index.php'>Home</a></li>
                            <li class="menu-item-has-children"><a href='about.php'>About Us</a></li>
                            <li class="menu-item-has-children"><a href='shop.php'>Shop</a></li>
                            <li class="menu-item-has-children"><a href='catagories.php'>Categories</a></li>
                            <li class="menu-item-has-children"><a href='privacy.php'>Privacy Policy</a></li>
                            <li class="menu-item-has-children"><a href='term_condition.php'>Terms & Conditions</a></li>
                            <li class="menu-item-has-children"><a href='contact.php'>Contact Us</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="mobile-header-info-wrap">
                    <div class="single-mobile-header-info">
                        <!-- ✅ SEO: Full address for local SEO -->
                        <a><i class="fi-rs-marker"></i> Madar-e-Millat Road, Lahore, Pakistan</a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href='mailto:infokhma@gmail.com'><i class="fi-rs-user"></i> infokhma@gmail.com</a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="tel:+923229745480"><i class="fi-rs-headphones"></i> +923229745480</a>
                    </div>
                </div>
                <div class="mobile-social-icon mb-50">
                    <h6 class="mb-15">Follow Us</h6>
                    <a href="#" aria-label="Instagram">
                        <img src="assets/imgs/theme/icons/icon-instagram-white.svg" alt="Instagram – Khadim Hussain Metal Art" />
                    </a>
                    <a href="#" aria-label="YouTube">
                        <img src="assets/imgs/theme/icons/icon-youtube-white.svg" alt="YouTube – Khadim Hussain Metal Art" />
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--End header-->