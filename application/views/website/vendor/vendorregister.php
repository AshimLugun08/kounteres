<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        /* display: flex;
            justify-content: center;
            align-items: center; */
        /* height: 100vh; */
        background-color: #f4f4f4;
    }

    .location_div {
        display: none;
    }

    .form-container {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        width: 100%;
        /* max-width: 400px; */
    }

    .form-container h2 {
        margin-bottom: 20px;
        text-align: center;
    }

    .navbar-area .nav-container .navbar-collapse .navbar-nav li {
        font-weight: 600 !important;
        text-transform: capitalize !important;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .vendor_reg_form .form-group a {
        display: inline-block;
        margin-top: 5px;
        color: #e83f5a;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
    }

    .form-group a:hover {
        text-decoration: underline;
    }

    .form-group .otp-box {
        display: none;
        margin-top: 10px;
    }

    .vendor_reg_form{
        /* height: vh; */
        margin: 132px auto;
    }

    .form-group .otp-box input {
        width: calc(100% - 20px);
        margin-right: 10px;
    }

    .form-group .otp-box button {
        /* padding: 10px; */
        background-color: #ef3f5a;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .form-group .otp-box button:hover {
        background-color: #972f51;
    }

    button[type="submit"] {
        width: 100%;
        padding: 10px;
        background-color: #e83f5a;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button[type="submit"]:hover {
        background-color: #972f51;
    }

    @media (max-width:650px){
        .vendor_reg_form{
            margin: 125px auto;

        }
    }

    @media(max-width:430px) {
        .vendor_reg_form{
            margin: 0px auto;

        }
    }
</style>
<script>
    function showOtpBox(type) {
        // $(this).hide();
        const otpBox = document.getElementById(type + '-otp-box');
        const email = document.getElementById(type + '_text');
        otpBox.style.display = 'block';
        email.style.display = 'none';
        const otp = Math.floor(100000 + Math.random() * 900000); // Generate 6-digit random OTP
        document.cookie = `${type}_otp=${otp}; path=/;`; // Store OTP in cookies
        const otpInputs = otpBox.querySelectorAll('input');
        const otpDigits = otp.toString().split('');
        otpInputs.forEach((input, index) => {
            input.value = otpDigits[index] || ''; // Populate OTP box with digits
        });
    }
</script>
<div class="container vendor_reg_form" style="display:flex; justify-content: center; align-items: center;">
    <div class="form-container">
        <h2>Vendor Registration</h2>
        <form action="/vendor/register" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vendorName">Vendor Name</label>
                        <input type="text" id="vendorName" name="vendorName" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vendorName">Shop Name</label>
                        <input type="text" id="vendorName" name="vendorName" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                        <a href="javascript:void(0);" id="email_text" onclick="showOtpBox('email')">Send OTP to email</a>
                        <div class="otp-box" id="email-otp-box">
                            <div style="display: flex; gap: 5px;">
                                <input type="text" maxlength="1" style="text-align: center;" name="emailOtp1">
                                <input type="text" maxlength="1" style="text-align: center;" name="emailOtp2">
                                <input type="text" maxlength="1" style="text-align: center;" name="emailOtp3">
                                <input type="text" maxlength="1" style="text-align: center;" name="emailOtp4">
                                <input type="text" maxlength="1" style="text-align: center;" name="emailOtp5">
                                <input type="text" maxlength="1" style="text-align: center;" name="emailOtp6">
                            </div>
                            <button type="button" style="margin-top: 10px; background:#972f51"><i class="fas fa-sync-alt"></i> Resend Otp</button>
                            <button type="button" style="margin-top: 10px;"><i class="fas fa-certificate"></i> Verify OTP</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" required>
                        <a href="javascript:void(0);" id="phone_text" onclick="showOtpBox('phone')">Send OTP to phone</a>
                        <div class="otp-box" id="phone-otp-box">
                            <div style="display: flex; gap: 5px;">
                                <input type="text" maxlength="1" style="text-align: center;" name="phoneOtp1">
                                <input type="text" maxlength="1" style="text-align: center;" name="phoneOtp2">
                                <input type="text" maxlength="1" style="text-align: center;" name="phoneOtp3">
                                <input type="text" maxlength="1" style="text-align: center;" name="phoneOtp4">
                                <input type="text" maxlength="1" style="text-align: center;" name="phoneOtp5">
                                <input type="text" maxlength="1" style="text-align: center;" name="phoneOtp6">
                            </div>
                            <button type="button" style="margin-top: 10px; background:#972f51"><i class="fas fa-sync-alt"></i> Resend Otp</button>
                            <button type="button" style="margin-top: 10px;"><i class="fas fa-certificate"></i> Verify OTP</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address">Pincode</label>
                        <input type="text" id="address" name="address" required>
                        <span style="font-size: 12px; COLOR: #e83f5a;">Jharkhand Ranchi - 834010</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address">Landmark</label>
                        <input type="text" id="address" name="address" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address">Gst No</label>
                        <input type="text" id="address" name="address" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Confirm Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                </div>
            </div>







            <button type="submit">Register</button>
        </form>
    </div>
</div>