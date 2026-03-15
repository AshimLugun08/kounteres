<style>
    @media (max-width: 2560px) {
        .submit {
            text-align: left;
        }
    }

    @media (max-width: 768px) {
        .submit {
            text-align: center;
        }
    }

    .col-lg-3 {
        margin-bottom: 15px;
    }

    th,
    td {
        text-align: center;
        vertical-align: middle !important;
    }
</style>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">Add New Shapes</h3>
                    </div>
                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <form action="<?php echo base_url('adminpanel/manage/add_shape'); ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Add Shape <span style="color: red;">*</span></label>
                                    <input type="file" name="image" class="form-control" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>Name <span style="color: red;">*</span></label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-lg-3 submit" style="margin-top: 30px;">
                                    <button type="submit" class="btn" style="background-color:#3498db; color:white;">Submit</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>


                <div class="card mt-4">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">All Shapes</h3>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table table-bordered table-striped">
                            <thead style="background-color: #cb5c5c; color:white;">
                                <tr>
                                    <th>S. No.</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($shapes)) {
                                    $i = 1;
                                    foreach ($shapes as $cat) {
                                        // echo PRE; print_r($styles); die;
                                ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><img src="<?php echo base_url('/' . $cat['image']); ?>" width="60"></td>
                                            <td><?php echo $cat['name']; ?></td>

                                            <td>
                                                <a href="<?php echo base_url('adminpanel/manage/edit_shape/' . $cat['id']); ?>" class="btn btn-sm btn-primary">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="<?php echo base_url('adminpanel/manage/delete_shape/' . $cat['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this style?');">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No Shapes found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>