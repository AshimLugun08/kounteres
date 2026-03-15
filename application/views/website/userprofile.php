<style>
    .card-profile {
        position: relative;
        /* height: 330px; */
        border-radius: 25px;
        overflow: hidden;
        transition: all 0.8s ease;
    }
</style>
<?php
// echo PRE;
// print_r($user);die;
?>
<div class="container p-4">
    <div class="card-profile p-4 shadow">

        <h4>My Profile</h4>
        <hr>

        <h5>Hello, <?php echo $user->name; ?> !</h5>
        <small>Customer Id: B2C<?php echo $user->login_id; ?></small>
        <br><br>

        <div class="row">
            <div class="col-md-6">
                <h6>Profile Details</h6>
                <a href="<?php echo base_url('website/edit'); ?>">Edit</a>
                <hr>

                <p>Name: <?php echo $user->name; ?></p>
                <p>Username: <?php echo $user->username; ?></p>
                <!-- <p><?php echo $user->created_on; ?></p> -->

                <a href="<?php echo base_url('website/change_password'); ?>" class="text-primary">Change Password</a>
            </div>

            <div class="col-md-6">
                <h6>Contact Information</h6>
                <a href="<?php echo base_url('website/edit'); ?>">Edit</a>
                <hr>

                <p>Email: <?php echo $user->email; ?></p>
                <p>Mobile No.: <?php echo $user->mobile; ?></p>

                <a href="<?php echo base_url('website/logout'); ?>" class="text-primary">Logout</a>
            </div>
        </div>
    </div>
</div>