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
                        <h3 class="card-title" style="color:white;">Add New Pincode</h3>
                    </div>
                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">
                        <form action="<?php echo base_url('adminpanel/manage/add_pincode'); ?>" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-3">
                                    <label>Pincode <span style="color: red;">*</span></label>
                                    <input type="number" name="pincode" class="form-control" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>Area <span style="color: red;">*</span></label>
                                    <input type="text" name="area" class="form-control" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>City <span style="color: red;">*</span></label>
                                    <input type="text" name="city" class="form-control" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>State <span style="color: red;">*</span></label>
                                    <select name="state" class="form-control" required>
                                        <option value="">Select State</option>

                                        <?php
                                        $states = [
                                            "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh",
                                            "Goa", "Gujarat", "Haryana", "Himachal Pradesh", "Jharkhand",
                                            "Karnataka", "Kerala", "Madhya Pradesh", "Maharashtra", "Manipur",
                                            "Meghalaya", "Mizoram", "Nagaland", "Odisha", "Punjab",
                                            "Rajasthan", "Sikkim", "Tamil Nadu", "Telangana", "Tripura",
                                            "Uttar Pradesh", "Uttarakhand", "West Bengal",

                                            // Union Territories
                                            "Andaman and Nicobar Islands", "Chandigarh",
                                            "Dadra and Nagar Haveli and Daman & Diu",
                                            "Delhi", "Jammu & Kashmir", "Ladakh",
                                            "Lakshadweep", "Puducherry"
                                        ];

                                        foreach ($states as $state) {
                                            echo "<option value='$state'>$state</option>";
                                        }
                                        ?>
                                    </select>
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
                        <h3 class="card-title" style="color:white;">All Pincodes</h3>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table table-bordered table-striped">
                            <thead style="background-color: #cb5c5c; color:white;">
                                <tr>
                                    <th>S. No.</th>
                                    <th>Pincode</th>
                                    <th>Area</th>
                                    <th>City</th>
                                    <th>State</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pincode)) {
                                    $i = 1;
                                    foreach ($pincode as $cat) {
                                        // echo PRE; print_r($styles); die;
                                ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>

                                            <td><?php echo $cat['pincode']; ?></td>
                                            <td><?php echo $cat['area']; ?></td>
                                            <td><?php echo $cat['city']; ?></td>
                                            <td><?php echo $cat['state']; ?></td>
                                            <td>
                                                <a href="<?php echo base_url('adminpanel/manage/edit_pincode/' . $cat['id']); ?>" class="btn btn-sm btn-primary">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="<?php echo base_url('adminpanel/manage/delete_pincode/' . $cat['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this style?');">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No Pincode found.</td>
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