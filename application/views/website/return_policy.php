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

        .container,
        .container-sm {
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


    h1,
    h2 {
        color: #2c3e50;
    }

    h1 {
        margin-bottom: 10px;
    }

    h2 {
        margin-top: 30px;
        margin-bottom: 15px;
        border-bottom: 2px solid #eee;
        padding-bottom: 5px;
    }

    .shipp ul {
        padding-left: 20px;
        list-style: disc;
    }

    .highlight {
        background-color: #eafaf1;
        border-left: 5px solid #2ecc71;
        padding: 10px 15px;
        margin: 20px 0;
    }

    .contact {
        background-color: #f0f8ff;
        border-left: 5px solid #3498db;
        padding: 10px 15px;
        margin-top: 20px;
    }

    .footer-note {
        margin-top: 40px;
        font-size: 0.9em;
        color: #888;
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
            <h4>🔁 Return & Exchange Policy</h4>
            <p><strong>Last Updated:</strong> May 8, 2025</p>
            <p>
                Thank you for shopping with <strong>Sinfokart</strong>! If you're not fully satisfied with your purchase, we’re here to make it right — whether it's a return, refund, or exchange.
            </p>

            <h5>✅ Eligibility</h5>
            <p>To qualify for a return:</p>
            <ul>
                <li>Return must be initiated within <strong>7 days</strong> of purchase.</li>
                <li>Items must be <strong>unused</strong>, with original tags and labels.</li>
            </ul>
            <p><strong>Non-returnable items:</strong></p>
            <ul>
                <li>Undergarments</li>
                <li>One-time use or selected items</li>
            </ul>

            <h5>📦 How to Return</h5>
            <ol>
                <li>Email us at <strong>help@sinfokart.com</strong> to request a Return Merchandise Authorization (RMA) number.</li>
                <li>Pack the item in its original packaging with your proof of purchase.</li>
                <li>Clearly write the RMA number on the outside of the package.</li>
                <li>Ship to:</li>
            </ol>

            <div class="highlight">
                <strong>Sinfokart</strong><br />
                Attn: Returns (RMA#)<br />
                Market Complex A-3, Main Road<br />
                Kolebira, Simdega, Jharkhand 835211, India
            </div>

            <p>📬 <strong>Note:</strong> Return shipping costs are the responsibility of the customer. Use a trackable shipping method for safety.</p>

            <h5>💳 Refunds & Exchanges</h5>
            <p>Once we receive and inspect your return:</p>
            <ul>
                <li>Please allow up to <strong>7 days</strong> for processing.</li>
                <li>Refunds may take <strong>1–2 billing cycles</strong> to appear.</li>
                <li>You’ll be notified via email when your return is processed.</li>
            </ul>

            <h5>🔄 Damaged or Defective Items?</h5>
            <p>If your item arrived damaged or defective, contact us immediately to arrange a refund or exchange.</p>

            <div class="contact">
                📞 <strong>Phone:</strong> 7903738785<br />
                📧 <strong>Email:</strong> <a href="mailto:help@sinfokart.com">help@sinfokart.com</a>
            </div>

            <p class="footer-note">Thank you for choosing Sinfokart — your satisfaction means everything to us!</p>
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