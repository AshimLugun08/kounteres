<!--End header-->
<main class="main pages">

    <style>
        .blur-background {
            position: relative;
            overflow: hidden;
            z-index: 0;
        }

        .blur-background::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgb(255 155 69);
            filter: blur(4px);
            z-index: -1;
        }

        .left-side {
            display: flex !important;
            height: 100%;
            justify-content: center;
            align-items: center;
            background: #316ff6;
            padding: 0px !important;
            border-radius: 16px 0px 0px 16px;
        }

        .right-side {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: aliceblue;
            padding: 0px 43px;
            border-radius: 0px 16px 16px 0px;
        }

        #otpBox {
            display: none;
        }

        @media (max-width: 767px) {
            .left-side {
                display: none !important;
            }
        }
    </style>

    <div class="page-content blur-background">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-10 m-auto">

                    <div class="row login-card" style="align-items:center;height:650px;margin:38px;">

                        <!-- LEFT -->
                        <div class="col-lg-6 col-md-6 pr-30 left-side"
                            style="background:#316ff6;border-radius:16px 0 0 16px;">
                            <img class="border-radius-15"
                                src="<?= file_url('assets/imgs/page/website_login_back2.png'); ?>">
                        </div>

                        <!-- RIGHT -->
                        <div class="col-lg-6 col-md-6 right-side"
                            style="background:aliceblue;padding:0 43px;border-radius:0 16px 16px 0;">

                            <div class="login_wrap widget-taber-content" style="width:100%;">

                                <div style="display:flex;justify-content:center;position:relative;top:-38px;">
                                    <img src="<?= base_url('assets/imgs/theme/logo.jpg'); ?>" width="200">
                                </div>

                                <div class="padding_eight_all">

                                    <!-- LOGIN FORM -->
                                    <div id="loginBox">
                                        <div class="heading_s1">
                                            <h1 class="mb-5">Login</h1>
                                            <p class="mb-30">Don't have an account?
                                                <a href="<?= base_url('website/register'); ?>">Create here</a>
                                            </p>
                                        </div>

                                        <form id="loginForm">
                                            <div class="form-group">
                                                <input type="email" class="form-control"
                                                    name="email" placeholder="Enter Email*" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control"
                                                    name="password" placeholder="Enter password*" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100">Login</button>
                                        </form>
                                    </div>



                                    <!-- OTP FORM -->
                                    <div id="otpBox">
                                        <h3 class="mb-3 text-center">Verify OTP</h3>
                                        <p class="text-center text-success" id="otpInfo"></p>

                                        <div class="form-group">
                                            <input type="number" id="otp"
                                                class="form-control" placeholder="Enter 6-digit OTP">
                                        </div>

                                        <button class="btn btn-success" style="width:100%;" onclick="verifyOtp()">
                                            Verify OTP
                                        </button>
                                    </div>

                                    <p id="msg" class="text-center text-danger mt-3"></p>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            $(document).ready(function() {

                $('#loginForm').on('submit', function(e) {
                    e.preventDefault();

                    $('#msg').text('');

                    $.ajax({
                        url: "<?= base_url('website/userlogin'); ?>",
                        type: "POST",
                        data: $(this).serialize(),
                        dataType: "json",
                        success: function(res) {

                            if (res.status === true) {
                                $('#loginBox').hide();
                                $('#otpBox').show();
                                $('#otpInfo').text(res.message);
                            } else {
                                $('#msg').text(res.message);
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                            $('#msg').text("Server error. Check console.");
                        }
                    });

                });

            });

            function verifyOtp() {
                $.ajax({
                    url: "<?= base_url('website/verify_login_otp'); ?>",
                    type: "POST",
                    data: {
                        otp: $('#otp').val()
                    },
                    dataType: "json",
                    success: function(res) {

                        if (res.status === true) {
                            window.location.href = "<?= base_url('website'); ?>";
                        } else {
                            $('#msg').text(res.message);
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        $('#msg').text("OTP verification failed.");
                    }
                });
            }
        </script>

</main>