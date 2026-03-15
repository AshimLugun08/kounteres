<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>
    <?php include 'toplink.php' ?>
</head>

<body>
    <?php include 'navbar.php' ?>

    <?php
    if (isset($_SESSION['save'])) {
    ?>
        <div class="alert alert-success radius">
            <strong>Register Successfull</strong>
        </div>
    <?php unset($_SESSION['save']);
    }
    ?>
    <!--End header-->
    <main class="main pages">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url("website/index"); ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Pages <span></span> My Account
                </div>
            </div>
        </div>
        <div class="page-content pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 col-md-12 m-auto">
                        <div class="row">
                            <div class="col-lg-6 pr-30 d-none d-lg-block">
                                <img class="border-radius-15" src="<?php echo file_url("assets/imgs/theme/icons/i.webp"); ?>" alt="" />
                            </div>
                            <div class="col-lg-6 col-md-8">
                                <div class="login_wrap widget-taber-content background-white">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h1 class="mb-5">Vendor Login</h1>
                                        </div>
                                        <form action="<?php echo base_url('website/venderverification'); ?>" method="POST">
                                            <div class="form-group">
                                                <input type="text" required="" name="email" placeholder="Email or Mobile *" />
                                            </div>
                                            <div class="form-group">
                                                <input required="" type="password" name="password" placeholder="Your password *" />
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-heading btn-block hover-up" style="width:100%;">Log in</button>
                                            </div>
                                            
                                        </form>
                                        <div class="form-group text-right" >
                                                <p style="float:right;">Create New Account <span><a href="<?php echo base_url('website/createvendoraccount'); ?>"> Sign Up</a></span></p>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/banner/logo.png')?>"
                     style="width:20%;" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>
</body>
</html>