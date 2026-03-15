<main class="main pages">
    <style>
        .blur-background {
            position: relative;
            overflow: hidden;
            z-index: 0;
            background: #ff9b45;
            padding: 40px 0;
        }

        .login-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .left-side {
            background: #316ff6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .right-side {
            padding: 40px 60px;
            background: #fff;
        }

        .btn-register {
            background: #316ff6;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 5px;
            width: 100%;
            font-weight: bold;
        }
    </style>

    <div class="page-content blur-background">
        <div class="container">
            <div class="row">
                <div class="col-xl-11 col-lg-12 m-auto">
                    <div class="row login-card">
                        <div class="col-lg-5 left-side">
                            <img src="<?= base_url('assets/imgs/page/website_login_back2.png'); ?>" style="max-width: 100%;">
                        </div>

                        <div class="col-lg-7 right-side">
                            <div class="text-center mb-3">
                                <img src="<?= base_url('assets/imgs/theme/logo.jpg'); ?>" width="150">
                            </div>
                            <h2 class="mb-2">Vendor Registration</h2>
                            <p class="mb-4">Already have a business account? <a href="<?= base_url('website/vendorlogin'); ?>" style="color: #f00;">Login here</a></p>

                            <form id="vRegisterForm">
                                <div class="row">
                                    <div class="col-md-6 form-group mb-3">
                                        <select name="vendor_type" class="form-control" required>
                                            <option value="">Select Category*</option>
                                            <option value="Venue">Venue</option>
                                            <option value="Photographer">Photographer</option>
                                            <option value="Caterer">Caterer</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group mb-3">
                                        <input type="text" name="business_name" class="form-control" placeholder="Business Name*" required>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Business Email*" required>
                                </div>
                                <div class="form-group mb-3">
                                    <input type="password" name="password" class="form-control" placeholder="Create Password*" required>
                                </div>
                                <div class="form-group mb-3">
                                    <input type="text" name="phone" class="form-control" placeholder="Contact Number*" required>
                                </div>
                                <div class="form-group mb-4">
                                    <textarea name="address" class="form-control" placeholder="Full Business Address*" required></textarea>
                                </div>
                                <button type="submit" class="btn-register">Register Now</button>
                            </form>
                            <div id="regMsg" class="mt-3 text-center"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    $('#vRegisterForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?= base_url('website/ajax_vendor_register'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res) {
                if (res.status) {
                    $('#regMsg').html('<span class="text-success">' + res.message + '</span>');
                    $('#vRegisterForm')[0].reset();
                } else {
                    $('#regMsg').html('<span class="text-danger">' + res.message + '</span>');
                }
            }
        });
    });
</script>