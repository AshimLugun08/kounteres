<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header" style="background-color: #cb5c5c;">
                <h3 class="card-title" style="color:white;">Edit Sub Category</h3>
            </div>
            <div class="card-body">
                <form action="<?php echo base_url('adminpanel/manage/update_subcategory/' . $subcategory->id) ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-3">
                            <label>Select Category <span style="color:red;">*</span></label>
                            <select name="category" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat) : ?>
                                    <option value="<?= $cat->id; ?>" <?= ($cat->id == $subcategory->category_id) ? 'selected' : ''; ?>><?= ucfirst($cat->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-3">
                            <label>Sub Category Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <?php if ($subcategory->image) : ?>
                                <img src="<?= base_url($subcategory->image); ?>" width="100" height="60" class="mt-2">
                                <input type="hidden" name="old_image" value="<?= $subcategory->image; ?>">
                            <?php endif; ?>
                        </div>

                        <div class="col-lg-3">
                            <label>Sub Category Name <span style="color:red;">*</span></label>
                            <input type="text" name="sub_name" value="<?= $subcategory->sub_name; ?>" class="form-control" required>
                        </div>

                        <div class="col-lg-3" style="margin-top: 30px;">
                            <button type="submit" class="btn" style="background-color:#3498db; color:white;">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
