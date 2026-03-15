<div class="container p-4">
    <div class="card-profile p-4 shadow">

        <h4>Change Password</h4>
        <hr>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (isset($success)) : ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo base_url('website/change_password'); ?>">

            <div class="form-group">
                <label>Old Password</label>
                <input type="password" name="old_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

<button type="submit" name="change" value="1" class="btn btn-primary">
    Update Password
</button>

        </form>


    </div>
</div>