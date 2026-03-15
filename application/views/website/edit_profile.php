<style>
    .card-profile {
        position: relative;
        /* height: 330px; */
        border-radius: 25px;
        overflow: hidden;
        transition: all 0.8s ease;
    }
</style>
<div class="container p-4">
    <div class="card-profile p-4 shadow">

        <h4>Edit Profile</h4>
        <hr>

        <form method="post">
            <div class="form-row">

                <div class="form-group col-md-6">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $user->name; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $user->username; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $user->email; ?>" required>
                </div>

                <div class="form-group col-md-6">
                    <label>Mobile</label>
                    <input type="text" name="mobile" class="form-control" value="<?php echo $user->mobile; ?>" required>
                </div>

            </div>

            <button type="submit" name="save" class="btn btn-primary">Save Changes</button>
            <a href="<?php echo base_url('website/profile'); ?>" class="btn btn-secondary">Cancel</a>
        </form>

    </div>
</div>
