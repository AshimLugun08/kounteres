<style>
    .col-lg-3 {
        margin-bottom: 15px;
    }
</style>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Edit Unit Price</h3>
                    </div>
                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <form action="<?php echo base_url('adminpanel/manage/update_unit'); ?>" method="POST">
                            <input type="hidden" name="id" value="<?php echo $unit->id; ?>">

                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Unit Name <span style="color:red;">*</span></label>
                                    <input type="text" name="name" class="form-control" value="<?php echo $unit->name; ?>" required>
                                </div>

                                <div class="col-lg-3" style="margin-top: 30px;">
                                    <button type="submit" class="btn" style="background-color:#3498db; color:white;">Update</button>
                                    <a href="<?php echo base_url('adminpanel/manage/unit_price'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
