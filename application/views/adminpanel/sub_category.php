<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">Add New Sub Category</h3>
                    </div>
                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <form action="<?php echo base_url('adminpanel/manage/add_subcategory') ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Select Category <span style="color: red;">*</span></label>
                                    <select name="category" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        <?php foreach ($categories as $cat) : ?>
                                            <option value="<?= $cat->id; ?>"><?= ucfirst($cat->name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>



                                <div class="col-lg-3">
                                    <label>Sub Category Name <span style="color: red;">*</span></label>
                                    <input type="text" name="sub_name" class="form-control" required>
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
                        <h3 class="card-title" style="color:white;">All Sub Categories</h3>
                    </div>

                    <div class="table-responsive p-3">
                        <table class="table table-bordered table-striped">
                            <thead style="background-color: #cb5c5c; color:white;">
                                <tr>
                                    <th>S.No</th>
                                    <th>Category</th>
                                    <th>Sub Category Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($banners)) {
                                    $i = 1;

                                    // ✅ Fetch category name by joining once (not inside loop)
                                    $query = $this->db->select('sub_category.*, categories.name as category_name')
                                        ->from('sub_category')
                                        ->join('categories', 'sub_category.category_id = categories.id', 'left')
                                        ->get();

                                    $subcategories = $query->result_array();
                                    // echo PRE;
                                    // print_r($subcategories);
                                    // die;

                                    foreach ($subcategories as $banner) {
                                ?>
                                        <tr>
                                            <td><?= $i++; ?></td>


                                            <td><?= !empty($banner['category_name']) ? ucfirst($banner['category_name']) : 'N/A'; ?></td>
                                            <td><?= ucfirst($banner['sub_name']); ?></td>

                                            <td>
                                                <a href="<?= base_url('adminpanel/manage/edit_subcategory/' . $banner['id']); ?>" class="btn btn-sm btn-primary">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="<?= base_url('adminpanel/manage/delete_subcategory/' . $banner['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No sub categories found.</td>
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