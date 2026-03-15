<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>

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
        <?php
        if (isset($_SESSION['save'])) {
        ?>
            <div class="alert alert-success radius">
                <strong>Register Successfull</strong>
            </div>
        <?php unset($_SESSION['save']);
        }
        ?>
        <style>
            .blur-background {
                position: relative;
                overflow: hidden;
                z-index: 0;
            }

            .blur-background::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgb(204 169 77);
                /* Your background color */
                filter: blur(4px);
                z-index: -1;
            }

            .left-side {
                display: flex !important;
            }

            @media (max-width:900px) {
                .login-card {
                    margin: 9px !important;
                }
            }
            @media (max-width:500px) {
                .left-side {
                    display: none !important;
                }

                .right-side {
                    border-radius: 16px !important;
                }

                .login-card {
                    margin: 16px !important;
                }
            }

        </style>
        <div class="page-content blur-background">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8 col-lg-10 m-auto">
                        <div class="row login-card" style="align-items: center; height: 650px; background: none; margin: 38px;">
                            <div class="col-lg-6 col-md-6 pr-30 left-side" style="height: 100%; display: flex; justify-content: center; align-items: center; background:#b69029; padding: 0px !important; border-radius: 16px 0px 0px 16px;">
                                <img class="border-radius-15" src="<?php echo file_url("assets/imgs/page/website_login_back2.png"); ?>" alt="" />
                            </div>
                            <div class="col-lg-6 col-md-6 right-side" style="height: 100%; display: flex; justify-content: center; align-items: center; background: aliceblue; padding: 0px 43px;border-radius: 0px 16px 16px 0px;">
                                <div class="login_wrap widget-taber-content" style="width: 100%;">
                                    <div style="display: flex; justify-content:center; position: relative; top: -38px;">
                                    <img src="<?php echo base_url('assets/imgs/banner/logo.png') ?>" alt="logo" style="width: 200px;">
                                    </div>
                                    <div class="padding_eight_all">
                                        <div class="heading_s1">
                                            <h1 class="mb-5">Update Password</h1>
                                        </div>
                                        <form action="<?php echo base_url('website/updatecustomerpassword'); ?>" method="POST">
                                            <div class="form-group">
                                                <input type="password" class="form-control" name="password" id="password" placeholder="Enter password *" required> <br>
                                                <input type="password" class="form-control" name="cnf_password" id="cnf_password" placeholder="Enter Confirm password *" required>
                                            </div>
                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                            <button type="submit" class="btn btn-primary" style="width:100%;">Change Password</button>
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