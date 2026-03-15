<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Add New Product</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <h3>Add Deal of the Day</h3>

                        <form action="<?php echo base_url('adminpanel/manage/add_deals'); ?>" method="POST" enctype="multipart/form-data">

                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>

                            <label>Brand</label>
                            <input type="text" name="brand" class="form-control" required>

                            <label>Price</label>
                            <input type="number" name="price" step="0.01" class="form-control" required>

                            <label>Old Price</label>
                            <input type="number" name="old_price" step="0.01" class="form-control" required>

                            <label>Countdown (YYYY-MM-DD HH:MM:SS)</label>
                            <input type="text" name="countdown" class="form-control" placeholder="2025-03-25 00:00:00" required>

                            <label>Image</label>
                            <input type="file" name="image" class="form-control" required>

                            <br>
                            <button type="submit" class="btn btn-success">Save</button>
                        </form>
                    </div>
                </div>



                <div class="card mt-4">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">Deals of the Day</h3>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Brand</th>
                                    <th>Price</th>
                                    <th>Countdown</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($deals as $i => $d) { ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><img src="<?= base_url('/' . $d->image) ?>" width="60"></td>
                                        <td><?= $d->title ?></td>
                                        <td><?= $d->brand ?></td>
                                        <td>₹<?= $d->price ?></td>
                                        <td><?= $d->countdown ?></td>
                                        <td>
                                            <a href="<?= base_url('adminpanel/manage/edit_deals/' . $d->id) ?>" class="btn btn-sm btn-info">Edit</a>
                                            <a onclick="return confirm('Delete this?')" href="<?= base_url('adminpanel/manage/delete_deals/' . $d->id) ?>" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</section>