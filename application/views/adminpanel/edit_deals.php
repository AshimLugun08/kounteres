<?php
// echo PRE;
// print_r($deal);die;
?>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header" style="background-color: #cb5c5c;">
                        <h3 class="card-title" style="color:white;">Edit Deal</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">

                        <form action="<?php echo base_url('adminpanel/manage/update_deals/' . $deal->id); ?>" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $deal->id ?>">

                            <div class="row">

                                <!-- Title -->
                                <div class="col-lg-3">
                                    <label>Title <span style="color:red">*</span></label>
                                    <input type="text" name="title" class="form-control" value="<?= $deal->title ?>" required>
                                </div>

                                <!-- Brand -->
                                <div class="col-lg-3">
                                    <label>Brand <span style="color:red">*</span></label>
                                    <input type="text" name="brand" class="form-control" value="<?= $deal->brand ?>" required>
                                </div>

                                <!-- Price -->
                                <div class="col-lg-3">
                                    <label>Price <span style="color:red">*</span></label>
                                    <input type="number" name="price" step="0.01" class="form-control" value="<?= $deal->price ?>" required>
                                </div>

                                <!-- Old Price -->
                                <div class="col-lg-3">
                                    <label>Old Price <span style="color:red">*</span></label>
                                    <input type="number" name="old_price" step="0.01" class="form-control" value="<?= $deal->old_price ?>" required>
                                </div>

                            </div>


                            <div class="row mt-3">

                                <!-- Countdown -->
                                <div class="col-lg-3">
                                    <label>Countdown <span style="color:red">*</span></label>
                                    <input type="text" name="countdown" class="form-control" value="<?= $deal->countdown ?>" required>
                                </div>

                                <!-- Image Preview -->
                                <div class="col-lg-3">
                                    <label>Current Image</label><br>
                                    <img src="<?= base_url($deal->image); ?>" width="120">


                                    <!-- <img src="<?= base_url($deal->image); ?>" width="100" style="border-radius:5px;"> -->
                                </div>

                                <!-- Upload New Image -->
                                <div class="col-lg-3">
                                    <label>Upload New Image</label>
                                    <input type="file" name="image" class="form-control">
                                </div>

                                <!-- Submit -->
                                <div class="col-lg-3 submit" style="margin-top:30px;">
                                    <button type="submit" class="btn" style="background-color:#3498db; color:white;">Update</button>

                                    <a href="<?php echo base_url('adminpanel/manage/deals_of_the_day'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>
</section>