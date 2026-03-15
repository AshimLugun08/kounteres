<!-- 
        <div class="login-box">
            <div class="login-logo">
                <a href="<?php echo base_url(); ?>"><b><?php echo PROJECT_NAME; ?></b></a>
            </div>
            <div class="card">
                <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>
                
                    <?php echo form_open('login/validateLogin'); ?>
                        <div class="input-group mb-3">
                            <input type="username" class="form-control" name="username" placeholder="Username">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Password">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-danger form-group">
                            <?php if ($this->session->flashdata("logerr") !== NULL) {
                                echo $this->session->flashdata("logerr");
                            } ?>
                        </div>
                        <div class="row">
                            <div class="col-8">
                                <div class="icheck-primary">
                                    <input type="checkbox" id="remember">
                                    <label for="remember">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                            </div>
                        </div>
                    <?php echo form_close(); ?>
                
                
                    <p class="mb-1">
                        <a href="<?php echo base_url('forgotpassword/'); ?>">I forgot my password</a>
                    </p>
                </div>
            </div>
        </div>
</body> -->

<style>
    /* Background with gradient overlay */
    .background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('../assets/imgs/theme/bg.jpeg') center/cover;
        z-index: 0;
    }

    .background::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg,
                rgba(20, 20, 40, 0.85) 0%,
                rgba(40, 80, 80, 0.75) 50%,
                rgba(60, 120, 100, 0.65) 100%);
    }

    .container {
        position: relative;
        z-index: 1;
        display: flex;
        height: 100vh;
        align-items: center;
        justify-content: space-between;
        padding: 0 8%;
    }

    /* Left side - Login Form */
    .login-section {
        max-width: 420px;
        width: 100%;
    }

    .welcome-text {
        color: white;
        margin-bottom: 40px;
    }

    .welcome-text h1 {
        font-size: 3rem;
        font-weight: 300;
        margin-bottom: 15px;
    }

    .welcome-text p {
        font-size: 0.95rem;
        line-height: 1.6;
        opacity: 0.9;
    }

    .login-form {
        background: rgba(255, 255, 255, 0.98);
        padding: 40px 35px;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    .input-group {
        position: relative;
        margin-bottom: 25px;
    }

    .input-group input {
        width: 100%;
        padding: 14px 45px 14px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .input-group input:focus {
        outline: none;
        border-color: #4db8a8;
        box-shadow: 0 0 0 3px rgba(77, 184, 168, 0.1);
    }

    .input-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: #4db8a8;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .remember-group {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .remember-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        cursor: pointer;
    }

    .remember-group label {
        font-size: 14px;
        color: #666;
        cursor: pointer;
        user-select: none;
    }

    .login-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #2c3e50 0%, #3a5a6a 100%);
        color: white;
        border: none;
        border-radius: 50px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        margin-bottom: 20px;
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(44, 62, 80, 0.4);
    }

    .form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
    }

    .form-footer a {
        color: #4db8a8;
        text-decoration: none;
        transition: color 0.3s;
    }

    .form-footer a:hover {
        color: #3a9485;
    }

    .error-message {
        background: #fee;
        color: #c33;
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }

    /* Right side - Branding */
    .branding-section {
        text-align: right;
        color: white;
    }

    .brand-logo {
        font-size: 8rem;
        font-weight: 300;
        letter-spacing: 15px;
        line-height: 1;
        margin-bottom: 10px;
        text-shadow: 2px 2px 20px rgba(0, 0, 0, 0.3);
    }

    .brand-subtitle {
        font-size: 1.8rem;
        font-weight: 300;
        opacity: 0.95;
    }

    @media (max-width: 2560px) {
        .branding-section1 {
            display: none;

        }

        .brand-imagee {
            width: 100%;
        }
    }

    /* Responsive */
    @media (max-width: 968px) {
        .container {
            flex-direction: column;
            justify-content: center;
            padding: 20px;
        }

        .branding-section {
            margin-bottom: 40px;
            text-align: center;
        }

        .brand-logo {
            font-size: 5rem;
            letter-spacing: 10px;
        }

        .brand-subtitle {
            font-size: 1.3rem;
        }

        .welcome-text h1 {
            font-size: 2rem;
        }

        .login-section {
            max-width: 100%;
        }
    }

    @media (max-width: 968px) {
        .branding-section1 {
            display: block;

        }

        .branding-section {
            display: none;

        }

        .brand-imagee1 {
            width: 50%;
            opacity: .8;
            margin-bottom: 60px;
        }
    }

    .wel {
        text-align: center;
    }
</style>

<div class="background"></div>

<div class="container">
    <!-- Left Section - Login Form -->
    <div class="login-section">
        <div class="branding-section1">
            <center><img src="<?php echo file_url("assets/imgs/theme/logo2.png"); ?>" alt="Logo" class="brand-imagee1"></center>
        </div>
        <div class="welcome-text">
            <h1 class="wel">Welcome!</h1>
            <p class="wel">“Some create dreams — we organize them into reality.”</p>
        </div>

        <div class="login-form">
            <form action="validateLogin" method="post">
                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" required>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <!-- Error message area -->
                <div id="errorMessage" class="error-message" style="display: none;">
                    Invalid credentials. Please try again.
                </div>

                <div class="remember-group">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="login-btn">Login</button>

                <div class="form-footer">
                    <a href="register.php">New User? Sign Up</a>
                    <a href="forgotpassword/">Forgot Password</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Section - Branding -->
    <div class="branding-section">
        <center><img src="<?php echo file_url("assets/imgs/theme/logo2.png"); ?>" alt="Logo" class="brand-imagee" style="opacity: .8; margin-left: 125px; margin-top: 126px;"></center>
    </div>
</div>

<script>
    // Example: Show error message if needed
    // You can integrate this with your PHP flash messages
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('error') === 'login') {
        document.getElementById('errorMessage').style.display = 'block';
    }
</script>
</body>