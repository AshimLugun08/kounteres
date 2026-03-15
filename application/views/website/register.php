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

        #otpBox {
            display: none;
        }
    </style>

    <div class="page-content blur-background">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-10 col-md-12 m-auto">
                    <div class="row login-card" style="height:700px;margin:38px;">

                        <!-- LEFT IMAGE -->
                        <div class="col-lg-6 left-side" style="background:#316ff6;border-radius:16px 0 0 16px;">
                            <img src="<?= file_url('assets/imgs/page/website_login_back2.png'); ?>"
                                class="border-radius-15" alt="">
                        </div>

                        <!-- RIGHT SIDE -->
                        <div class="col-lg-6 right-side"
                            style="background:aliceblue;padding:40px;border-radius:0 16px 16px 0;">

                            <div class="login_wrap">

                                <div style="text-align:center;margin-bottom:20px;">
                                    <img src="<?= base_url('assets/imgs/theme/logo.jpg') ?>" width="180">
                                </div>

                                <!-- REGISTER FORM -->
                                <div id="registerBox">
                                    <h3 class="text-center mb-4">Register</h3>
                                    <form id="registerForm">
                                        <div class="form-group">
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Full Name*" required>
                                        </div>

                                        <div class="form-group">
                                            <input type="number" name="mobile" class="form-control"
                                                placeholder="Phone Number*" required>
                                        </div>

                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Email*" required>
                                        </div>

                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control"
                                                placeholder="Password*" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">Register</button>
                                    </form>

                                </div>

                                <!-- OTP FORM -->
                                <div id="otpBox">
                                    <h3 class="text-center mb-4">Verify OTP</h3>

                                    <div class="form-group">
                                        <input type="number" id="otp" class="form-control"
                                            placeholder="Enter 6-digit OTP">
                                    </div>

                                    <button class="btn btn-success w-100" onclick="verifyOtp()">
                                        Verify OTP
                                    </button>
                                </div>

                                <p id="msg" class="text-center mt-3 text-danger"></p>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery (if not already included globally) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        /* REGISTER */
        $('#registerForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "<?= base_url('website/registeruser'); ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function(res) {
                    $('#msg').text(res.message);

                    if (res.status === true) {
                        $('#registerBox').hide();
                        $('#otpBox').show();
                    }
                },
                error: function() {
                    $('#msg').text('Server error. Please try again.');
                }
            });
        });

        /* VERIFY OTP */
        function verifyOtp() {
            $.ajax({
                url: "<?= base_url('website/verify_otp_ajax'); ?>",
                type: "POST",
                data: {
                    otp: $('#otp').val()
                },
                dataType: "json",
                success: function(res) {
                    $('#msg').text(res.message);

                    if (res.status === true) {
                        setTimeout(function() {
                            window.location.href = "<?= base_url('website/login'); ?>";
                        }, 1500);
                    }
                },
                error: function() {
                    $('#msg').text('Server error. Please try again.');
                }
            });
        }
    </script>

</main>