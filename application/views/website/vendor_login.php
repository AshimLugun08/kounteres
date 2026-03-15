<style>
    .login-box {
        margin-top: 80px;
        margin-bottom: 80px;
    }

    .left-panel {
        background: #66ccb6;
        color: white;
        padding: 50px;
        height: 100%;
    }

    .right-panel {
        background: white;
        padding: 40px;
    }

    .login-btn {
        background: #f35a10;
        border: black;
    }
</style>



<div class="container login-box">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="card" style="height: 100%;">

                <div class="row">

                    <!-- Left Side -->

                    <div class="col-md-6 left-panel">

                        <h2>Partner with Kaunterss</h2>

                        <p>Join India's leading platform for printing and design vendors.</p>

                        <ul>
                            <li>Direct access to thousands of orders</li>
                            <li>Secure and timely payments</li>
                            <li>Advanced vendor dashboard analytics</li>
                        </ul>

                    </div>

                    <!-- Right Side -->

                    <div class="col-md-6 right-panel">

                        <h3>Vendor Login</h3>

                        <?php if ($this->session->flashdata('error')) { ?>

                            <div class="alert alert-danger">
                                <?= $this->session->flashdata('error'); ?>
                            </div>

                        <?php } ?>
                        <form method="post" action="<?= base_url('login/validatevendorlogin') ?>">
                            

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button class="btn login-btn w-100 text-white">
                                Login
                            </button>

                        </form>
                        <p class="mt-3">
                            Don't have an account?
                            <a href="<?= base_url('website/vendor_register') ?>">Create here</a>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>