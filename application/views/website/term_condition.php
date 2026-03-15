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
</style>

<head>
    <!-- Add Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
    <!-- Quick view -->
    <?php include 'navbar.php' ?>

    <div class="container">
        <h2 class="text-center">TERMS AND CONDITIONS </h2>
        <hr class="text-center">



        <div id="container">
            <!-- <h4><b> </b></h4><br> -->
            <h5><b style="font-weight: bolder;">AGREEMENT TO OUR LEGAL TERMS: </b></h5>
            <p>
                Sinfokart is a company registered in India at Market Complex A-3, Main Road Kolebira, Simdega, Jharkhand 835211.We operate the website whttp://www.sinfokart.com, the mobile application named Sinfokart ,we provide Cloths, electronics and Grocerry item.
                You can contact us by phone at 7903738785, Email at help@sinfokart.com, or Visit to Market Complex A-3, Kolebira, Simdega, Jharkhand 835211, India.<br></p>
            

            <h5><b style="font-weight: bolder;">RETURN/REFUND POLICY</b></h5>
            <p>
            <ol style="list-style-type: decimal; padding-left: 20px;">
                <li>If the return date of the purchased product has expired, then that product will not be returned/Replacement.</li>
                <li>Refund will be given to the customer only after checking the returned Product quality. If the quality is found to be poor or something is wrong or the product has been changed, refund will not be given in this case.</li>
                <li>Items purchased by visiting the direct shop will not be returned/Replacement.</li>
                <li>Any product which will have return or replacement will be available only for 48 hours after received of the product.</li>
                <li>If a customer orders any kind of product, he will have to pay a cash on delivery advance charge of Rs. 100 which will be deducted from the total amount (Managable). If the customer does not take the product, the delivery charge will not be refunded.</li>
                <li>When Customer receive a Sinfokart product, make sure to make a video while unboxing it because without it, return / replacement or refund will not be given.</li>
                <li>If any shopkeeper or customer is caught doing any fraudulent activity, legal action will be taken against him and his account will be closed forever.</li>
                <li>Terms and conditions If a vendor adds a product and it is ordered by the customer but the vendor does not have the product, in that case the vendor's ID will be blocked and the vendor himself will be responsible for it.<br>
                    These Legal Terms constitute a legally binding agreement made between you, whether personally or on behalf of an entity and Sinfokart, concerning your access to and use of the Services. You agree that by accessing the Services, you have read, understood, and agreed to be bound by all of these Legal Terms. IF YOU DO NOT AGREE WITH ALL OF THESE LEGAL TERMS, THEN YOU ARE EXPRESSLY PROHIBITED FROM USING THE SERVICES AND YOU MUST DISCONTINUE USE IMMEDIATELY.Supplemental terms and conditions or documents that may be posted on the Services from time to time are hereby expressly incorporated herein by reference. We reserve the right, in our sole discretion, to make changes or modifications to these Legal Terms at any time and for any reason.</li>
            </ol>
            </p>
        </div>
    </div>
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