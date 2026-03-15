<section class="content">
    <div class="container-fluid">

        <?php echo form_open_multipart('admin/shop/saveshop'); //, array('id' => 'shopform')?>
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Shop Details</h3>
                    </div>
                    <div class="card-body">
                 
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Name <span class="text-danger">*</span> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'name', 'class' => 'form-control', 'id' => 'name', 'placeholder' => 'Enter Shop Name')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label"> Name <span class="text-danger">*</span> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'partner_name', 'class' => 'form-control', 'id' => 'name', 'placeholder' => 'Enter Shop Name')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Mobile No. <span class="text-danger">*</span></label>
                            <div class="col-md-10">
                                <?php echo form_input(array('name' => 'mobile', 'id' => 'mobile', 'class' => 'form-control',  'placeholder' => 'Enter Mobile No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">GSTIN <span class="text-muted"></span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'gst_no', 'id' => 'gst_no', 'class' => 'form-control', 'placeholder' => 'Enter GSTIN')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">GSTIN Img<span class="text-muted"></span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'gst_img', 'id' => 'gst_no', 'class' => 'form-control', 'placeholder' => 'Enter GSTIN')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">FSSAI NO. <span class="text-muted"></span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'license_no', 'id' => 'registration_no', 'class' => 'form-control', 'placeholder' => 'FSSAI NO.')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">FSSAI NO. Img <span class="text-muted"></span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'food_license_img', 'id' => 'registration_no', 'class' => 'form-control', 'placeholder' => 'FSSAI NO.')); ?>
                            </div>
                        </div>
                        <div class="form-group row" style="display:none">
                            <label class="col-sm-12 col-md-2 col-form-label">Licence Number <span class="text-muted">(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text',  'id' => 'licence_no', 'class' => 'form-control', 'placeholder' => 'Enter Licence No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row" style="display:none">
                            <label class="col-sm-12 col-md-2 col-form-label">CIN <span class="text-muted">(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text',  'id' => 'cin_no', 'class' => 'form-control', 'placeholder' => 'Enter Corporate Identification Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Card No. <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'aadhar_card', 'id' => 'aadhar_card', 'class' => 'form-control', 'placeholder' => 'Enter Aadhar Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Card Front<span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'front_aimg', 'id' => 'aadhar_card', 'class' => 'form-control', 'placeholder' => 'Enter Aadhar Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Card back <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'back_aimg', 'id' => 'aadhar_card', 'class' => 'form-control', 'placeholder' => 'Enter Aadhar Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">PAN No. <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'pan_card', 'id' => 'pan_card', 'class' => 'form-control', 'placeholder' => 'Enter Pan Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">PAN No Img <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'pan_img', 'id' => 'pan_card', 'class' => 'form-control', 'placeholder' => 'Enter Pan Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Whatsapp Number <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'number', 'name' => 'whatsapp_no', 'id' => 'whatsapp_no', 'maxlength' => '10', 'class' => 'form-control', 'placeholder' => 'Enter Whatsapp Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Email Address <span class="text-danger">*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'email', 'name' => 'email', 'id' => 'email', 'class' => 'form-control',  'placeholder' => 'Enter Email Id')); ?>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Username <span class="text-danger">* (in small letters, username to login to it's dashboard)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'username', 'id' => 'username', 'class' => 'form-control',  'placeholder' => 'Username')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Password <span class="text-danger">* (in small letters, password to login to it's dashboard)</span> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'password', 'id' => 'password', 'class' => 'form-control', 'placeholder' => 'Password')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Address <span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_textarea(array('type' => 'text', 'name' => 'shop_address', 'id' => 'shop_address', 'class' => 'form-control', 'rows' => '2', 'placeholder' => 'Enter Shop Address')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Pincode<span class="text-danger">*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'pincode', 'maxlength' => '6', 'id' => 'pincode', 'class' => 'form-control', 'placeholder' => 'Enter Pincode')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">State<span class="text-danger">*</span> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_dropdown(array('name' => 'state_id', 'id' => 'state_id', 'class' => 'form-control'), $state_option); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">District<span class="text-danger">*</span> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_dropdown(array('name' => 'district_id', 'id' => 'district_id', 'class' => 'form-control'), $distirct_option); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Post Office<span class="text-danger">*</span> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_dropdown(array('name' => 'postoffice_id', 'id' => 'postoffice_id', 'class' => 'form-control'), $postoffice_option); ?>
                            </div>
                        </div>
                        <div class="form-group row" style="display:hidden">
                            <label class="col-sm-12 col-md-2 col-form-label d-none" style="display:hidden">Payment Option<span class="text-danger">*</span></label>
                            <div class="col-sm-12 col-md-10 mt-2 d-none">
                                <input type="radio" name="pay_mth" value='0' >C.O.D (Cash On Delivery)&nbsp;&nbsp;
                                <input type="radio" name="pay_mth" checked value='1'>Online&nbsp;&nbsp;
                                <input type="radio" name="pay_mth" value='2' >Both&nbsp;&nbsp;
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Bank Details</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Bank<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo form_dropdown(array('name' => 'bank_id', 'id' => 'bank_id', 'class' => 'form-control'), $bank_option); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Branch<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo form_input(array('name' => 'branch', 'maxlength' => '25', 'id' => 'branch', 'class' => 'form-control', 'placeholder' => 'Enter Branch')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">IFSC Code<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo form_input(array('name' => 'ifsc', 'maxlength' => '11', 'id' => 'ifsc', 'class' => 'form-control', 'placeholder' => 'Enter IFSC Code')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Bank Account No. <span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo form_input(array('name' => 'acc_no', 'maxlength' => '16', 'id' => 'acc_no', 'class' => 'form-control', 'placeholder' => 'Enter Bank Account No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Account Holder Name<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo form_input(array('name' => 'acc_name', 'id' => 'acc_name', 'class' => 'form-control', 'placeholder' => 'Enter Account Holder Name')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Passbook Front Image<span class='text-danger'>*</span></label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo form_input(array('name' => 'passbook_img', 'type' => 'file',  'class' => 'form-control', 'placeholder' => 'Enter Account Holder Name')); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group row mt-5">
                    <div class="col-md-3"></div>
                    <div class="col-sm-2 col-md-6">
                        <?php
                        echo form_submit('addshop', 'Add Shop', array('class' => 'btn btn-success btn-sm form-control', 'type' => 'submit', 'id' => 'submit-btn'));
                        ?>
                        <!-- <button type="submit" class="btn btn-success btn-sm  ">Add</button> -->
                        <button type="button" class="btn btn-danger btn-sm cancel-edit hidden">Cancel</button>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </div>
        </div>
        <?php echo form_close(); ?>
    </div>
</section>
<script>
    $(document).ready(function(e) {
        $('body').on('change', '#state_id', function() {
            var stateid = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/shop/ajax_getdistrict'); ?>",
                method: "POST",
                async: false,
                data: {
                    stateid: stateid
                },
                dataType: "json",
                success: function(data) {
                    //console.log(data);                  
                    $('#district_id').html(data);
                }
            })
        });
        $('body').on('change', '#district_id', function() {
            var district_id = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/shop/ajax_getpincode'); ?>",
                method: "POST",
                async: false,
                data: {
                    districtid: district_id
                },
                dataType: "json",
                success: function(data) {
                    // console.log(data);                  
                    $('#postoffice_id').html(data);
                }
            })
        });
        $('body').on('keyup', '#pincode', function() {
            var pincode = $(this).val();
            if (pincode.length == 6) {
                $.ajax({
                    url: "<?php echo base_url('admin/shop/ajax_pincodedata'); ?>",
                    method: "POST",
                    async: false,
                    data: {
                        pincode: pincode
                    },
                    dataType: "json",
                    success: function(data) {
                        console.log(data);
                        $('#state_id').val(data.single.state_id);
                        $('#state_id').trigger('change');
                        $('#district_id').val(data.single.district_id);
                        $('#postoffice_id').html(data.postoffice);
                    }
                })
            }
        });

    });
</script>