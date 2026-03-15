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
                                            <h3 class="mb-5" style="text-align: center;">Forgot Password</h3><br>
                                            <!-- <p class="mb-30">Don't have an account? <a href="<?php echo base_url("website/register"); ?>">Create here</a></p> -->
                                        </div>
                                        <form action="<?php echo base_url('website/modallogincustomergrocery'); ?>" method="POST">
                                            <div class="form-group">
                                                <input type="email" class="form-control" placeholder="Enter Email*" name="email" id="email" required>
                                            </div>
                                            <!-- <div class="form-group">
                                                <input type="password" class="form-control" name="password" id="password" placeholder="Enter password *" required>
                                                <a href="<?php echo base_url('website/forgotpassword'); ?>" class="float-right mb-4" style="float: inline-end; color: black;">Forgot password?</a>
                                            </div> -->
                                            <button type="button" class="btn btn-primary" id="otp_send" style="width:100%;">send OTP</button>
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

    <script>
        $(document).ready(function() {
            var email = '';

            // Function to render OTP input fields and buttons
            function renderOtpInputs() {
                var otpInputs = '';
                for (var i = 1; i <= 6; i++) {
                    otpInputs += '<input type="text" maxlength="1" class="form-control otp-input" style="padding: 15px; display:inline-block;margin-right:5px;text-align:center;width:40px;" name="otp'+i+'" id="otp'+i+'" required>';
                }
                var otpHtml = '<div style="display:flex;justify-content:center;margin-bottom:10px;">'+otpInputs+'</div>';
                otpHtml += '<button type="button" class="btn btn-primary otp_confirm" style="width:100%;margin-bottom:10px;">Confirm OTP</button>';
                otpHtml += '<button type="button" class="btn btn-link otp_resend" style="width:100%;">Resend OTP</button>';
                $('#email').parent().html(otpHtml);
            }

            // Send OTP
            $(document).on('click', '#otp_send', function() {
                email = $('#email').val();
                if (email == '') {
                    alert('Please enter your email');
                    return false;
                }
                $.ajax({
                    url: "<?php echo base_url('website/sendemailotp'); ?>",
                    type: "POST",
                    data: { email: email },
                    success: function(response) {
                        try {
                            var res = JSON.parse(response);
                            if (res.status) {
                                $('#otp_send').hide(); // Hide the send OTP button
                                renderOtpInputs();
                                alert(res.msg || 'OTP sent to your email');
                            } else {
                                alert(res.msg || 'Failed to send OTP');
                            }
                        } catch (e) {
                            alert('Unexpected response');
                        }
                    }
                });
            });

            // Confirm OTP
            $(document).on('click', '.otp_confirm', function() {
                var otp = '';
                for (var i = 1; i <= 6; i++) {
                    otp += $('#otp'+i).val();
                }
                if (otp.length < 6) {
                    alert('Please enter a valid 6-digit OTP');
                    return false;
                }
                $.ajax({
                    url: "<?php echo base_url('website/verifyemailotp'); ?>",
                    type: "POST",
                    data: { email: email, otp: otp },
                    success: function(response) {
                        try {
                            var res = JSON.parse(response);
                            if (res.status) {
                                alert('OTP verified successfully');
                                window.location.href = "<?php echo base_url('website/resetpassword/'); ?>"+res.id;
                            } else {
                                alert(res.msg || 'Invalid OTP');
                            }
                        } catch (e) {
                            alert('Unexpected response');
                        }
                    }
                });
            });

            // Resend OTP
            $(document).on('click', '.otp_resend', function() {
                if (!email) {
                    alert('Email not found. Please refresh and try again.');
                    return false;
                }
                $.ajax({
                    url: "<?php echo base_url('website/sendemailotp'); ?>",
                    type: "POST",
                    data: { email: email },
                    success: function(response) {
                        try {
                            var res = JSON.parse(response);
                            if (res.status) {
                                alert(res.msg || 'OTP resent to your email');
                                // Optionally clear OTP fields
                                $('.otp-input').val('');
                            } else {
                                alert(res.msg || 'Failed to resend OTP');
                            }
                        } catch (e) {
                            alert('Unexpected response');
                        }
                    }
                });
            });

            // Optional: Move focus to next OTP input automatically
            $(document).on('keyup', '.otp-input', function(e) {
                if ($(this).val().length == 1) {
                    $(this).next('.otp-input').focus();
                }
                if (e.key === "Backspace" && $(this).val() === '') {
                    $(this).prev('.otp-input').focus();
                }
            });
        });
    </script>
</body>

</html>