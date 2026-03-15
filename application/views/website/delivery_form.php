<section class="content" style="padding: 40px 0px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="text-center ">Delivery Boy Form</h3><hr class="text-info" style="width: 250px;">
                    </div>
                    <div class="card-body">
                        <form action="<?php echo base_url('website/add_delivery'); ?>" enctype="multipart/form-data" method="post" accept-charset="utf-8">
                            <div class="row form-group">
                                <div class="col-md-1"></div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="row form-group">
                                        <label class="col-sm-12 col-md-2 col-form-label">Name <span class="text-danger">*</span></label>
                                        <div class="col-sm-12 col-md-8">
                                            <input type="text" name="name" id="name" placeholder="Name" class="form-control" required="true">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="col-sm-12 col-md-2 col-form-label">Father's Name <span class="text-danger">*</span></label>
                                        <div class="col-sm-12 col-md-8">
                                            <input type="text" name="father" value="" id="father" placeholder="Father's Name" class="form-control" required="true">
                                        </div>
                                        <label class="col-sm-12 col-md-2 col-form-label">Photo</label>
                                    </div>
                                    <div class="row form-group">
                                        <label class="col-sm-12 col-md-2 col-form-label">Date of Birth</label>
                                        <div class="col-sm-12 col-md-8">
                                            <input type="date" name="dob" value="" id="dob" class="form-control">
                                        </div>
                                    </div>
                                     <div class="row form-group">
                                        <label class="col-sm-12 col-md-2 col-form-label">Create Password</label>
                                        <div class="col-sm-12 col-md-8">
                                            <input type="text" name="password" value="" id="password" class="form-control" placeholder="Enter the password">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="col-sm-12 col-md-2 col-form-label">Gender <span class="text-danger">*</span></label>
                                        <div class="col-sm-12 col-md-8">
                                            <select name="gender" class="form-control" required>
                                                <option value="" selected="selected">Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <div class="col-sm-12 col-md-4">
                                        <div style="width:150px; height:180px; border:1px solid #CCCCCC;" id='imgInp'>
                                            <img src="" alt="" id="previewHolder" height="180" width="150">
                                        </div>
                                        <input type="file" name="picture" id="filePhoto" onchange="readURL(this,'#blah');">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-1"></div>
                                <label class="col-sm-12 col-md-1 col-form-label">Mobile</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="number" name="mobile" maxlength="10" id="mobile" placeholder="Mobile" class="form-control" maxlength="10">
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Email</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="email" name="email" id="email" placeholder="Email" class="form-control">
                                </div>

                            </div>
                            <div class="form-group row">
                                <div class="col-md-1"></div>
                                <label class="col-sm-12 col-md-1 col-form-label">Address</label>
                                <div class="col-sm-12 col-md-4">
                                    <textarea name="address" cols="40" rows="3" id="address" placeholder="Address" class="form-control"></textarea>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Town</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="text" name="town" value="" id="town" placeholder="Town" class="form-control">
                                </div>

                            </div>
                            <div class="form-group row">
                                <div class="col-md-1"></div>
                                
                                <label class="col-sm-12 col-md-1 col-form-label">State</label>
                                <div class="col-sm-12 col-md-4">
                                    <select name="state" id="state" placeholder="State" class="form-control">
                                        <option value="">-- Select Option --</option>
                                        <?php
                                        if(!empty($statelist)){ 
                                        foreach($statelist as $list){ ?>
                                        <option value="<?php echo $list['name']; ?>"><?php echo $list['name']; ?></option>
                                        <?php } } ?>
                                    </select>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">District</label>
                                <div class="col-sm-12 col-md-4">
                                <select name="district" id="district"  class="form-control">
                                        <option value="">-- Select Option --</option>
                                        <?php
                                        if(!empty($districtlist)){ 
                                        foreach($districtlist as $list){ ?>
                                        <option value="<?php echo $list['name']; ?>"><?php echo $list['name']; ?></option>

                                        <?php } } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-1"></div>
                                <label class="col-sm-12 col-md-1 col-form-label">UID</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="number" name="aadhar" maxlength="14" id="aadhar"  placeholder="Aadhar/UID" class="form-control">
                                    <span id="aadhar_result"></span>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Bank Name</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="text" maxlength="20" name="bankname" value="" id="bankname" placeholder="Bank Name." class="form-control">
                                    <span id="bank_result"></span>
                                </div>
                            </div>
                             <div class="form-group row">
                                <div class="col-md-1"></div>
                                <label class="col-sm-12 col-md-1 col-form-label">Bank A/c No.</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="text" maxlength="20" name="bank_ac" value="" id="bank_ac" placeholder="Bank a/c No." class="form-control">
                                    <span id="bank_result"></span>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">IFSC</label>
                                <div class="col-sm-12 col-md-4">
                                    <input type="text" name="IFSC" maxlength="14" id="IFSC"  placeholder="IFSC CODE" class="form-control">
                                    <span id="aadhar_result"></span>
                                </div>
                                
                            </div>
    <!--                         <div class="jumbotron" style="background-color:#ffffff;padding:0px 0px;">
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-10">
                                        <fieldset class="scheduler-border">
                                            <legend>Salary</legend>
                                            <div class="form-group row">
                                                <label class="col-sm-12 col-md-2 col-form-label">Date of Joining <span class="text-danger">*</span></label>
                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <input type="date" name="doj" value="" id="doj" class="form-control" required="true">
                                                </div>
                                                <!-- <label class="col-sm-12 col-md-2 col-form-label">Designation <span class="text-danger">*</span></label>
                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <select class="form-control" name="desg_id" id="desg_id">
                                                        <option value="">select Designation</option>
                                                        <?php
                                                        foreach ($desg as $list) {
                                                            echo "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div> -->
                                          <!--  </div>
                                            <div class="form-group row">
                                            </div>
                                            <div class="form-group row">

                                                <label class="col-sm-12 col-md-2 col-form-label">Salary <span class="text-danger">*</span></label>

                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <input type="text" name="salary" id="basic_salary" placeholder="Salary" class="form-control" required="true">
                                                </div>


                                            </div>
                                            <div class="form-group row">



                                            </div>

                                        </fieldset>

                                    </div>
                                    <div class="col-md-1"></div>
                                </div>
                            </div> -->
                             <div class="jumbotron" style="background-color:#ffffff;padding:0px 0px;">
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-10">
                                        <fieldset class="scheduler-border">
                                            <legend>Upload Document</legend>
                                            <div class="form-group row">
                                                <label class="col-sm-12 col-md-2 col-form-label">Upload lincense Image<span class="text-danger">*</span></label>
                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <input type="file" name="upload_licence" value="" id="upload_licence" class="form-control" required="true">
                                                </div>
                                                <label class="col-sm-12 col-md-2 col-form-label">upload Aadhaar Front Image<span class="text-danger">*</span></label>
                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <input type="file" name="upload_aadhaar_front" value="" id="upload_aadhaar_front" class="form-control" required="true">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                            </div>
                                            <div class="form-group row">

                                                <label class="col-sm-12 col-md-2 col-form-label">Upload Aadhaar Back Image<span class="text-danger">*</span></label>
                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <input type="file" name="upload_aadhaar_back" value="" id="upload_aadhaar_back" class="form-control" required="true">
                                                </div>
                                                 <label class="col-sm-12 col-md-2 col-form-label">Upload Vechicle Registration Card<span class="text-danger">*</span></label>
                                                <div class="col-sm-12 col-md-4 mb-10">
                                                    <input type="file" name="upload_vechicle_card" value="" id="upload_vechicle_card" class="form-control" required="true">
                                                </div>


                                            </div>
                                           
                                            
                                        </fieldset>

                                    </div>
                                    <div class="col-md-1"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-sm-2">
                                    <input type="submit" class="btn btn-success btn-block btn-md">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'bottom_section.php'; ?>
<script>
    $(document).ready(function(e) {
        $('#desg_id').on('change', function() {
            if (this.value === "1") {
                $("#class").show();
            } else {
                $("#class").hide();
            }
        });
     
      

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#previewHolder').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#filePhoto").change(function() {
            readURL(this);
        });
        // $('#mobile').change(function() {
        //     var mobile = $('#mobile').val(); 
        //    // console.log(mobile);    
        //     if (mobile != '') {
        //         $.ajax({
        //             url: "<?php echo base_url('admin/staff/checkvalidation'); ?>",
        //             method: "POST",
        //             data: {
        //                 mobile: mobile
        //             },
        //             success: function(data) {
        //               //  console.log(data);
        //                 if (data == 1) {
        //                     mobileok = false;
        //                     $("#mobile_result").html('Mobile Number Already Exist..');
        //                 } 
        //                 // $('#mobile_result').html(data);
        //             }
        //         });
        //     }
        // });
        // $('#email').change(function() {
        //     var email = $('#email').val();
        //     //console.log(email)
        //     if (email != '') {
        //         $.ajax({
        //             url: "<?php echo base_url('admin/staff/chkemail'); ?>",
        //             method: "POST",
        //             data: {
        //                 email: email
        //             },
        //             success: function(data) {
        //                 if (data == 1) {
                           
        //                     $("#email_result").html('Email Already Exist..');
        //                 } 
        //                 //$('#email_result').html(data);

        //             }
        //         });
        //     }
        // });
        // $('#aadhar').change(function() {
        //     var aadhar = $('#aadhar').val();
        //     //console.log(aadhar);
        //     if (aadhar != '') {
        //         $.ajax({
        //             url: "<?php echo base_url('admin/staff/chkaadhar'); ?>",
        //             method: "POST",
        //             data: {
        //                 aadhar: aadhar
        //             },
        //             success: function(data) {
        //                 if (data == 1) {
                           
        //                    $("#aadhar_result").html('Aadhar Number is Invalid..');
        //                } 
        //                // $('#aadhar_result').html(data);

        //             }
        //         });
        //     }
        // });
        // $('#bank_ac').change(function() {
        //     var bank_ac = $('#bank_ac').val();
        //     //console.log(bank_ac)
        //     if (bank_ac != '') {
        //         $.ajax({
        //             url: "<?php echo base_url('admin/staff/checkbank/'); ?>",
        //             method: "POST",
        //             data: {
        //                 bank_ac: bank_ac
        //             },
        //             success: function(data) {
        //                 if (data == 1) {
                           
        //                    $("#aadhar_result").html('Aadhar Number is Invalid..');
        //                } 
        //                // $('#bank_result').html(data);

        //             }
        //         });
        //     }
        // });
       

    });
</script>



