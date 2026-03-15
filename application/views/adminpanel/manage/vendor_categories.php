<div class="container-fluid">

    <div class="row p-4">

        <div class="col-md-4">

            <div class="card p-3">

                <form action="<?= base_url('adminpanel/manage/addvendor_category') ?>" method="post" enctype="multipart/form-data">

                    <label>Category Name</label>
                    <input type="text" name="category_name" class="form-control" required>

                    <div class="pt-3">
                        <label>Image</label>
                        <input type="file" name="image">
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Add Category</button>

                </form>

            </div>
        </div>


        <div class="col-md-8">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($categories)) { ?>

                        <?php foreach ($categories as $row) { ?>

                            <tr>

                                <td><?= $row->id ?></td>

                                <td><?= $row->category_name ?></td>

                                <td>

                                    <img src="<?= base_url('uploads/vendorcategories/' . $row->image) ?>" width="60">

                                </td>

                                <td>

                                    <?php if ($row->status == 1) { ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php } ?>

                                </td>

                                <td>

                                    <a href="<?= base_url('adminpanel/manage/editcategory/' . $row->id) ?>"
                                     class="btn btn-primary btn-sm">Edit</a>

                                    <a href="<?= base_url('adminpanel/manage/delete_vendor_category/' . $row->id) ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete Category?')">
                                        Delete
                                    </a>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>