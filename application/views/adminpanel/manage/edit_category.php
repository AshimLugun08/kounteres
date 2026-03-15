<div class="container-fluid">

    <div class="row p-4">

        <div class="col-md-6">

            <div class="card p-3">

                <form action="<?= base_url('adminpanel/manage/updatecategory') ?>" method="post" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?= $category->id ?>">

                    <label>Category Name</label>
                    <input type="text" name="category_name" value="<?= $category->category_name ?>" class="form-control">

                    <br>

                    <label>Image</label>
                    <input type="file" name="image">

                    <br><br>

                    <?php if (!empty($category->image)) { ?>
                        <img src="<?= base_url('uploads/vendor_categories/' . $category->image) ?>" width="80">
                    <?php } ?>

                    <br><br>

                    <button type="submit" class="btn btn-success">Update Category</button>

                </form>

            </div>

        </div>

    </div>

</div>