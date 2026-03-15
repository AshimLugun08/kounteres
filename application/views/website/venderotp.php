<?php
header('Cache-Control: no cache');
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart | E-commerce</title>
    <?php include 'toplink.php' ?>
</head>

<body>
    <?php include 'navbar.php' ?>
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
                                <img class="border-radius-15" src="<?php echo file_url("assets/imgs/page/login-1.png"); ?>" alt="" />
                            </div>
                            <div class="col-lg-6 col-md-8">
                                <div class="login_wrap widget-taber-content background-white">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1">
                                            <h1 class="mb-5">OTP</h1>
                                            <p class="mb-30">All Ready Registered <a href="<?php echo base_url("website/venderlogin"); ?>">Login here</a></p>
                                        </div>
                                        <form action="<?php echo base_url('website/venderchhosetype'); ?>" method="POST">
                                            <div class="form-group">
                                                <input type="text" required="" name="opt" placeholder="Enter Otp" />
                                            </div>
                                            <input type="hidden" name="email" value="<?php echo $email;?>" />
                                            <input type="hidden" name="authenticationMethod" value="<?php echo $authenticationMethod;?>" />
                                            <input type="hidden" name="password" value="<?php echo $password;?>" />
                                          
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-heading btn-block hover-up"style="width:100%;">submit</button>
                                            </div>
                                        </form>
                                       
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
    <?php include 'footerlink.php' ?>
    
</body>
</html>