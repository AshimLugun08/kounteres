<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header" style="background-color:#cb5c5c;">
                        <h3 class="card-title" style="color:white;">Edit Pincode</h3>
                    </div>

                    <div class="card-body" style="background-image:url(../assets/images/deeeee.png); background-size:cover;">

                        <form action="<?php echo base_url('adminpanel/manage/update_pincode'); ?>" method="POST">

                            <input type="hidden" name="id" value="<?php echo $pincode['id']; ?>">

                            <div class="row">

                                <div class="col-lg-3">
                                    <label>Pincode <span style="color:red">*</span></label>
                                    <input type="number" name="pincode" class="form-control" value="<?php echo $pincode['pincode']; ?>" required>
                                </div>

                                <div class="col-lg-3">
                                    <label>Area <span style="color:red">*</span></label>
                                    <input type="text" name="area" class="form-control" value="<?php echo $pincode['area']; ?>" required>
                                </div>

                                <div class="col-lg-3">
                                    <label>City <span style="color:red">*</span></label>
                                    <input type="text" name="city" class="form-control" value="<?php echo $pincode['city']; ?>" required>
                                </div>
                                <div class="col-lg-3">
                                    <label>State <span style="color:red">*</span></label>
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
                                            "Andaman and Nicobar Islands", "Chandigarh", "Dadra and Nagar Haveli and Daman & Diu",
                                            "Delhi", "Jammu & Kashmir", "Ladakh", "Lakshadweep", "Puducherry"
                                        ];

                                        foreach ($states as $state) {
                                            $selected = ($pincode['state'] == $state) ? "selected" : "";
                                            echo "<option value='$state' $selected>$state</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-lg-3 submit" style="margin-top:30px;">
                                    <button type="submit" class="btn" style="background-color:#3498db;color:white;">Update</button>
                                    <a href="<?php echo base_url('adminpanel/manage/pincode'); ?>" class="btn btn-secondary">Cancel</a>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>