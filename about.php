<?php
// ✅ SEO: Page-specific meta tags
$page_title       = "About Us | Khadim Hussain Metal Art – Aluminum & Metal Manufacturer Lahore";
$page_description = "Learn about Khadim Hussain Metal Art – Pakistan's trusted manufacturer of aluminum furniture, custom metal gates, railings, grills and decorative metal art. Based in Lahore.";
$page_keywords    = "about Khadim Hussain Metal Art, aluminum manufacturer Lahore, metal art manufacturer Pakistan, custom gates railings grills manufacturer";
$page_canonical   = "https://www.khadimhussainmetalart.com/about.php";

include("header.php");
?>

<div class="page-header mt-30 mb-50">
    <div class="container">
        <div class="archive-header">
            <div class="row align-items-center">
                <div class="col-xl-3">
                    <!-- ✅ SEO: H1 with keyword -->
                    <h1 class="mb-15 text-white">About Us</h1>
                    <div class="breadcrumb text-white">
                        <a href='index.php' class="text-white" rel='nofollow'><i class="fi-rs-home mr-5"></i>Home</a>
                        <span></span> About Us
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-content pt-50">
    <div class="container">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">

                <!-- About Section -->
                <section class="row align-items-center mb-50">
                    <div class="col-lg-6">
                        <!-- ✅ SEO: Descriptive alt text -->
                        <img src="assets/imgs/about/contact.jpeg"
                             alt="Khadim Hussain Metal Art – Metal and aluminum manufacturing workshop in Lahore, Pakistan"
                             class="border-radius-15 mb-md-3 mb-lg-0 mb-sm-4"
                             loading="lazy" />
                    </div>
                    <div class="col-lg-6">
                        <div class="pl-25">
                            <!-- ✅ SEO: H2 with brand + keywords -->
                            <h2 class="mb-30">Welcome to Khadim Hussain Metal Art (KHMA)</h2>

                            <p class="mb-25">
                                At <strong>Khadim Hussain Metal Art</strong>, we specialize in designing and manufacturing high-quality metal and aluminum products that blend durability with elegance. From concept to completion, we bring metal to life with creativity, precision, and passion.
                            </p>
                            <p class="mb-25">
                                Our team is skilled in both traditional craftsmanship and modern casting techniques — including metal and aluminum casting — allowing us to deliver everything from decorative metal art pieces to large-scale <strong>main gates, railings, and outdoor furniture</strong>.
                            </p>
                            <p class="mb-25">
                                Whether you are looking for functional <strong>aluminum outdoor furniture</strong> or unique custom frames, grills, and windows — KHMA is your trusted partner for all metal art needs in Pakistan. Let us transform your space with timeless metalwork.
                            </p>
                            <a href="contact.php" class="btn btn-fill-out btn-block mt-30 text-center"
                               title="Contact Khadim Hussain Metal Art for a custom quote">
                               Contact Us
                            </a>
                        </div>
                    </div>
                </section>

                <!-- What Do We Offer Section -->
                <section class="text-center mb-50">
                    <!-- ✅ SEO: H2 with keyword -->
                    <h2 class="title style-3 mb-40">What Does Khadim Hussain Metal Art Offer?</h2>
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 mb-24">
                            <div class="featured-card" style="height:360px;">
                                <img src="assets/best-price.png"
                                     alt="Best prices on aluminum furniture and metal art products"
                                     loading="lazy" />
                                <h4>Best Prices &amp; Offers</h4>
                                <p>We offer competitive, factory-direct pricing without compromising quality. Get premium metalwork and aluminum furniture at unmatched value.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-24">
                            <div class="featured-card" style="height:360px;">
                                <img src="assets/secure-payment.png"
                                     alt="Custom design options for metal gates, railings and furniture"
                                     loading="lazy" />
                                <h4>Custom Design Options</h4>
                                <p>Bring your ideas to life with our tailor-made metalwork services — custom gates, railings, grills and furniture crafted exactly to your style and space.</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-24">
                            <div class="featured-card" style="height:360px;">
                                <img src="assets/satisfied.png"
                                     alt="100% customer satisfaction guarantee on all metal art products"
                                     loading="lazy" />
                                <h4>100% Satisfaction Guarantee</h4>
                                <p>Your satisfaction is our priority. We guarantee top-quality craftsmanship in every single product — from design to final delivery.</p>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>

    <!-- Stats Counter Section -->
    <section class="container d-none d-md-block">
        <div class="row about-count">
            <div class="col-lg-4 col-md-6 text-center mb-lg-0 mb-md-5">
                <h2 class="heading-1 text-white"><span class="count">12</span>+</h2>
                <h4>Years of Excellence</h4>
            </div>
            <div class="col-lg-4 col-md-6 text-center">
                <h2 class="heading-1 text-white"><span class="count">15</span>K+</h2>
                <h4>Happy Clients</h4>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <h2 class="heading-1 text-white"><span class="count">9</span>K+</h2>
                <h4>Products Delivered</h4>
            </div>
        </div>
    </section>
</div>

<?php include("footer.php"); ?>