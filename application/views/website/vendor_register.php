<style>
    .register-box {
        margin-top: 80px;
        margin-bottom: 80px;

    }
</style>


<div class="container register-box">
    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card" style="height: 100%;">

                <div class="card-body" style=" background: #ffffff;">

                    <h3 class="mb-4"><center>Vendor Registration</center></h3>

                    <?php echo form_open('login/vendorregister'); ?>

                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="username" placeholder="Username" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="mobile" placeholder="Mobile Number" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-mobile"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="name" placeholder="Owner Name" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Vendor Role -->
                    <input type="hidden" name="role" value="2">

                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" name="createvendor" class="btn btn-success btn-block">
                                Register Vendor
                            </button>
                        </div>
                    </div>

                    <?php echo form_close(); ?>


                </div>

            </div>

        </div>

    </div>

</div>