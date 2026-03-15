<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Edit Shape</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">

                        <form action="<?php echo base_url('adminpanel/manage/update_shape'); ?>" method="POST" enctype="multipart/form-data">

                            <input type="hidden" name="id" value="<?php echo $shape['id']; ?>">
                            <input type="hidden" name="old_image" value="<?php echo $shape['image']; ?>">

                            <div class="row">

                                <div class="col-lg-3">
                                    <label>Current Image</label><br>
                                    <img src="<?php echo base_url('/' . $shape['image']); ?>" width="100">
                                </div>

                                <div class="col-lg-3">
                                    <label>Change Image</label>
                                    <input type="file" name="image" class="form-control">
                                </div>

                                <div class="col-lg-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" required value="<?php echo $shape['name']; ?>">
                                </div>

                                <div class="col-lg-3 submit" style="margin-top: 30px;">
                                    <button type="submit" class="btn" style="background-color:#3498db;color:white;">Update</button>
                                    <a href="<?php echo base_url('adminpanel/manage/shapes'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>
</section>
