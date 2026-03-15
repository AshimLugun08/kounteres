<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart | E-commerce</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($this->session->web_msg)) { ?>
                swal('SinfoKart!', '<?php echo $this->session->web_msg; ?>', 'success');
            <?php } else if (isset($this->session->web_err_msg)) { ?>
                swal('Opps!', '<?php echo $this->session->web_err_msg; ?>', 'error');
            <?php } ?>
        });
    </script>
</head>

<style>
    @media(max-width:430px) {
        .tab-content {
            display: flex;
            justify-content: space-around;
        }

        .hero-slider-1 .single-hero-slider {
            height: 146px !important;
        }
        .home-slider .hero-slider-1 {
        height: 153px !important;
    }
    }
    @media (max-width: 990px) {
    .container, .container-sm {
        max-width: -webkit-fill-available !important;
    }
}

@media only screen and (max-width: 1024px) {
    .header-style-1 .search-style-2 form {
        max-width: 100%;
    }
}

@media only screen and (min-width: 992px) and (max-width: 1199px) {
    .hero-slider-1 {
        height: auto;
    }
}

p, li {
      font-size: 1rem;
      line-height: 1.6;
    }

    .shipp ul {
      margin-left: 20px;
      list-style: disc;
    }

    .section {
      margin-bottom: 20px;
    }

    .highlight-box {
      background-color: #f0f8ff;
      border-left: 5px solid #3498db;
      padding: 15px 20px;
      margin: 20px 0;
    }

    .contact-box {
      background-color: #fff4e5;
      border-left: 5px solid #e67e22;
      padding: 15px 20px;
      margin: 20px 0;
    }

    .footer-note {
      margin-top: 30px;
      font-size: 0.9em;
      color: #777;
    }

    @media (max-width: 600px) {
      .container {
        padding: 20px;
      }
    }
</style>

<head>
    <!-- Add Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
    <!-- Quick view -->
    
    <?php include 'navbar.php' ?>

    <section class="kundlivishleshan shipp">
        <br>
        <div class="container">
    <h5>🚚 Shipping Policy</h5>
    <p><strong>Effective Date:</strong> May 8, 2025</p>
    <p>Thank you for choosing <strong>Sinfokart</strong>! We strive to provide fast and reliable delivery for every order. Please review our shipping policy for full details.</p>

    <div class="section">
      <h6>1. Shipping Regions</h6>
      <p>We currently ship to locations <strong>within India only</strong>. International shipping is not available at this time.</p>
    </div>

    <div class="section">
      <h6>2. Shipping Methods</h6>
      <ul>
        <li><strong>Standard Ground Shipping:</strong> 5–7 business days</li>
        <li><strong>Express Shipping:</strong> 2–3 business days</li>
        <li><strong>Same Day Delivery:</strong> Available for select items/locations (order before 07:00 PM)</li>
        <li><strong>Next Day Delivery:</strong> Available for select items/locations (order before 07:00 PM)</li>
      </ul>
    </div>

    <div class="section">
      <h6>3. Shipping Costs</h6>
      <ul>
        <li>Charges vary based on weight and delivery location</li>
        <li>Free Standard Shipping on orders over ₹9999</li>
        <li>Same Day / Next Day charges shown at checkout</li>
      </ul>
    </div>

    <div class="section">
      <h6>4. Order Processing Time</h6>
      <p>Orders are typically processed within <strong>1–2 business days</strong>. Weekend and holiday orders are processed the next business day.</p>
    </div>

    <div class="section">
      <h6>5. Delivery Times</h6>
      <p>Delivery timelines are estimates and may be impacted by location, weather, or courier issues. Sinfokart is not responsible for third-party delays.</p>
    </div>

    <div class="section">
      <h6>6. Special Conditions</h6>
      <ul>
        <li><strong>Hazardous Items:</strong> May have restricted shipping and incur extra charges.</li>
        <li><strong>Delivery Issues:</strong> Contact us if your package is delayed or missing.</li>
      </ul>
    </div>

    <div class="section">
      <h6>7. Tracking Your Order</h6>
      <p>Once shipped, you will receive an email with tracking details. Track it via our website or the carrier's website.</p>
    </div>

    <div class="section">
      <h6>8. Incorrect Shipping Information</h6>
      <p>Ensure your shipping address is correct. We are not liable for delays caused by incorrect information. Contact us immediately for changes.</p>
    </div>

    <div class="section">
      <h6>9. Returns & Exchanges</h6>
      <p>For details, see our <a href="<?php echo base_url('website/return_policy') ?>">Return Policy</a>.</p>
    </div>

    <div class="section contact-box">
      <h6>📞 10. Contact Us</h6>
      <p><strong>Email:</strong> <a href="mailto:help@sinfokart.com">help@sinfokart.com</a></p>
      <p><strong>Phone:</strong> 7903738785</p>
      <p><strong>Address:</strong> Sunny Infotech (Sinfokart), Market Complex A-3, Main Road Kolebira, Dist-Simdega, Jharkhand 835211</p>
    </div>

    <p class="footer-note">We value your trust and look forward to serving you again at Sinfokart.</p>
  </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script> 

<?php include 'footer.php'; ?>
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/banner/logo.png') ?>" style="width:20%;" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>
</body>

</html>