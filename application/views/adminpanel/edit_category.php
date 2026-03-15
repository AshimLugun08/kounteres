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

    th, td {
        text-align: center;
    }

    .preview-img {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 3px;
        background-color: #fff;
        margin-top: 10px;
    }
</style>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">Edit Category</h3>
                    </div>
                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">

                        <form action="<?php echo base_url('adminpanel/manage/update_category/' . $category->id); ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <!-- Category Image -->
                                <div class="col-lg-3">
                                    <label>Category Image</label>
                                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                                    <?php if (!empty($category->image)) { ?>
                                        <img id="output" src="<?php echo base_url($category->image); ?>" alt="Category Image" width="120" height="80" class="preview-img" style="object-fit:cover;">
                                    <?php } else { ?>
                                        <img id="output" src="#" alt="" width="120" height="80" class="preview-img" style="display:none;">
                                    <?php } ?>
                                    <input type="hidden" name="old_image" value="<?php echo $category->image; ?>">
                                </div>

                                <!-- Category Name -->
                                <div class="col-lg-3">
                                    <label>Category Name <span style="color:red;">*</span></label>
                                    <input type="text" name="name" class="form-control" required value="<?php echo $category->name; ?>">
                                </div>

                                <!-- Submit -->
                                <div class="col-lg-3 submit" style="margin-top:30px;">
                                    <button type="submit" class="btn" style="background-color:#3498db; color:white;">Update</button>
                                    <a href="<?php echo base_url('adminpanel/manage/category'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Image Preview
    function previewImage(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.style.display = 'block';
    }
</script>
