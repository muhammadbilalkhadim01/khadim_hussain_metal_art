<?php
// ✅ SEO: Page-specific meta tags
$page_title       = "Contact Us | Khadim Hussain Metal Art – Get a Custom Metal Art Quote – Lahore";
$page_description = "Contact Khadim Hussain Metal Art for custom aluminum furniture, metal gates, railings and grills. Located on Madar-e-Millat Road, Lahore. Call +923229745480 or email infokhma@gmail.com.";
$page_keywords    = "contact Khadim Hussain Metal Art, metal art manufacturer contact Lahore, custom aluminum furniture quote Pakistan, metal gates inquiry Lahore";
$page_canonical   = "https://www.khadimhussainmetalart.com/contact.php";

include("header.php");
?>

<div class="page-header mt-30 mb-50">
    <div class="container">
        <div class="archive-header">
            <div class="row align-items-center">
                <div class="col-xl-3">
                    <!-- ✅ SEO: H1 with keyword -->
                    <h1 class="mb-15 text-white">Contact Us</h1>
                    <div class="breadcrumb text-white">
                        <a href='index.php' class="text-white" rel='nofollow'><i class="fi-rs-home mr-5"></i>Home</a>
                        <span></span> Contact Us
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
                <section class="mb-50">

                    <!-- Contact Info Row -->
                    <div class="row mb-60">
                        <div class="col-md-3 mb-4 mb-md-0">
                            <!-- ✅ Fixed: "Adresse" → "Address" (was German) -->
                            <h4 class="mb-15 text-brand">Address</h4>
                            <address style="font-style:normal;">
                                Madar-e-Millat Road, Lahore, Punjab, Pakistan
                            </address>
                        </div>
                        <div class="col-md-3 mb-4 mb-md-0">
                            <h4 class="mb-15 text-brand">Email</h4>
                            <a href="mailto:infokhma@gmail.com" style="color:black;">infokhma@gmail.com</a>
                        </div>
                        <div class="col-md-3 mb-4 mb-md-0">
                            <h4 class="mb-15 text-brand">Phone</h4>
                            <a href="tel:+923229745480" style="color:black;">+923229745480</a>
                        </div>
                        <div class="col-md-3">
                            <h4 class="mb-15 text-brand">Business Hours</h4>
                            <p style="color:black; margin:0;">Monday – Saturday</p>
                            <p style="color:black;">8:00am to 8:00pm</p>
                        </div>
                    </div>

                    <!-- Contact Form + Image -->
                    <div class="row align-items-center">
                        <div class="col-xl-8">
                            <div class="contact-from-area padding-20-row-col">
                                <h5 class="text-brand mb-10">Contact Form</h5>
                                <!-- ✅ SEO: H2 with keyword -->
                                <h2 class="mb-10">Send Us a Message – Get a Custom Metal Art Quote</h2>
                                <p style="color:#666; margin-bottom:20px;">
                                    Interested in aluminum furniture, custom gates, railings or any metal art product? Fill in the form below and our team will get back to you promptly.
                                </p>
                                <form class="contact-form-style mt-30" action="final_emails/email/mail.php" method="post">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-style mb-20">
                                                <input name="name" placeholder="Full Name" type="text" required />
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-style mb-20">
                                                <input name="email" placeholder="Your Email" type="email" required />
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-style mb-20">
                                                <input name="phone" placeholder="Your Phone Number" type="tel" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-style mb-20">
                                                <input name="subject" placeholder="Subject (e.g. Custom Gate Inquiry)" type="text" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12">
                                            <div class="textarea-style mb-30">
                                                <textarea name="message" placeholder="Your message — describe your requirements (product type, size, quantity, etc.)"></textarea>
                                            </div>
                                            <button class="submit submit-auto-width" type="submit" name="send">
                                                Send Message
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-50 d-lg-block d-none">
                            <!-- ✅ SEO: Descriptive alt text -->
                            <img class="border-radius-15 mt-50"
                                 src="assets/imgs/about/contact.jpeg"
                                 alt="Khadim Hussain Metal Art – Contact us for custom aluminum furniture and metal gates in Lahore"
                                 loading="lazy" />
                        </div>
                    </div>

                </section>
            </div>
        </div>
    </div>
</div>

<!-- ✅ SEO: ContactPage Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ContactPage",
  "name": "Contact Khadim Hussain Metal Art",
  "url": "https://www.khadimhussainmetalart.com/contact.php",
  "description": "Contact Khadim Hussain Metal Art for custom aluminum furniture, metal gates, railings, grills and decorative metal art products in Lahore, Pakistan.",
  "mainEntity": {
    "@type": "LocalBusiness",
    "name": "Khadim Hussain Metal Art",
    "telephone": "+923229745480",
    "email": "infokhma@gmail.com",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Madar-e-Millat Road",
      "addressLocality": "Lahore",
      "addressRegion": "Punjab",
      "addressCountry": "PK"
    }
  }
}
</script>

<?php include("footer.php"); ?>