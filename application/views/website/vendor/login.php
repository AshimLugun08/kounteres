
<style>
    body {
        background: #3a9485;
    }

    .login-box {
        margin-top: 80px;
    }

    .left-panel {
        background: #2d5ea5;
        color: white;
        padding: 50px;
    }

    .right-panel {
        background: white;
        padding: 40px;
    }

    .login-btn {
        background: #f35a10;
        border: none;
    }
</style>

<div class="container login-box">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="card shadow">

                <div class="row">

                    <!-- LEFT SIDE -->

                    <div class="col-md-6 left-panel">

                        <h2>Partner with Kaunterss</h2>

                        <p>
                            Join India's leading platform for printing and design vendors.
                        </p>

                        <ul>
                            <li>Direct access to thousands of orders</li>
                            <li>Secure and timely payments</li>
                            <li>Advanced vendor dashboard analytics</li>
                        </ul>

                    </div>

                    <!-- RIGHT SIDE -->

                    <div class="col-md-6 right-panel">

                        <h3>Vendor Login</h3>

                        <?php if ($this->session->flashdata('error')) { ?>

                            <div class="alert alert-danger">
                                <?= $this->session->flashdata('error'); ?>
                            </div>

                        <?php } ?>


                        <form method="post" action="<?= base_url('website/vendor_login') ?>">

                            <input type="email" name="email" class="form-control">
                            <input type="password" name="password" class="form-control">

                            <button class="btn login-btn w-100 text-white">
                                Login
                            </button>

                        </form>
                        <p class="mt-3">
                            Don't have an account?
                            <a href="<?= base_url('website/register') ?>">Create here</a>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php $this->load->view('website/includes/footer'); ?>