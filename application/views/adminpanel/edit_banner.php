<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header" style="background-color: #cb5c5c;">
                <h3 class="card-title" style="color:white;">Edit Banner</h3>
            </div>
            <div class="card-body">
                <form action="<?php echo base_url('adminpanel/manage/update_banner') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $banner->id; ?>">

                    <div class="row">
                        <div class="col-lg-3">
                            <label>Banner image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave blank to keep existing image.</small><br>
                            <img src="<?php echo base_url($banner->image); ?>" width="150" class="mt-2 border">
                        </div>

                        <div class="col-lg-3" style="margin-top: 30px;">
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
