<section style="padding: 40px 0px;">
	<div class="container">
		<h3 class="text-center ">Seller Form &nbsp;&nbsp;&nbsp;&nbsp;<a href='<?php echo base_url("adminpanel"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Update Details">
                                                                    <!-- <i class='fas fa-plus'></i> -->Login as seller
                                                                </a></h3><hr class="text-info">
		<nav>
			<div class="nav nav-tabs" id="nav-tab" role="tablist">
				<a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Personal Detail</a>
				<a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Address Detail</a>
				<a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">Bank Detail</a>
                <a class="nav-item nav-link" id="nav-business-tab" data-toggle="tab" href="#nav-business" role="tab" aria-controls="nav-business" aria-selected="false">Business Description</a>
			</div>
		</nav>
		<?php echo form_open_multipart('website/save_seller'); ?>
		<div class="tab-content" id="nav-tabContent">
			<div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
			<div class="card mt-2 text-light" style="background:#243640;">
                    <div class="card-body">
			<div class="form-group row">
                            <!-- <label class="col-sm-12 col-md-2 col-form-label">Refer ID <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php //echo form_input(array('name' => 'member', 'class' => 'form-control', 'id' => 'member', 'placeholder' => 'Enter Refer ID')); ?>
                                <input type="hidden" name="member_id" value="0">
                            </div> -->
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Name <sup>*</sup> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'name', 'class' => 'form-control', 'id' => 'name', 'placeholder' => 'Enter Shop Name')); ?>
                            </div>
                        </div>
						<div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Email Address <sup>*</sup> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'email', 'name' => 'email', 'id' => 'email', 'class' => 'form-control', 'required' => 'true', 'placeholder' => 'Enter Email Id')); ?>
                            </div>
                        </div> 
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Mobile No. <sup>*</sup></label>
                            <div class="col-md-10">
                                <?php echo form_input(array('name' => 'mobile', 'id' => 'mobile', 'class' => 'form-control', 'required' => 'true', 'placeholder' => 'Enter Mobile No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">GSTIN <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'gst_no', 'id' => 'gst_no', 'class' => 'form-control', 'placeholder' => 'Enter GSTIN','required' => 'true',)); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">GST No IMG<span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'gst_img', 'id' => 'gst_no', 'class' => 'form-control', 'placeholder' => 'Enter GSTIN','required' => 'true',)); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Fssai Licence No. <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'licence_no', 'id' => 'licence_no','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Licence No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Fssai Licence No. Img<span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'food_license_img', 'id' => 'licence_no','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Licence No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row d-none" style="display:hidden">
                            <label class="col-sm-12 col-md-2 col-form-label">Registration No. <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'registration_no', 'id' => 'registration_no', 'class' => 'form-control', 'placeholder' => 'Enter Registration Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row d-none" style="display:hidden">
                            <label class="col-sm-12 col-md-2 col-form-label">CIN <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'cin_no', 'id' => 'cin_no', 'class' => 'form-control', 'placeholder' => 'Enter Corporate Identification Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Card No. <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'aadhar_card', 'id' => 'aadhar_card','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Aadhar Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Front <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'front_aimg', 'id' => 'aadhar_card','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Aadhar Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Back  <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'back_aimg', 'id' => 'aadhar_card','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Aadhar Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">PAN No. <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'text', 'name' => 'pan_card', 'id' => 'pan_card','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Pan Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">PAN No. Img <span>*</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'file', 'name' => 'pan_img', 'id' => 'pan_card','required' => 'true', 'class' => 'form-control', 'placeholder' => 'Enter Pan Card Number')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Whatsapp Number <span>(optional)</span></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('type' => 'number', 'name' => 'whatsapp_no', 'id' => 'whatsapp_no', 'class' => 'form-control', 'placeholder' => 'Enter Whatsapp Number')); ?>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Username <sup>*</sup> (in small letters)</label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'username', 'id' => 'username', 'class' => 'form-control', 'required' => 'true', 'placeholder' => 'Username')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Password <sup>*</sup>(in small letters or digit) </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'password', 'id' => 'password', 'class' => 'form-control', 'required' => 'true', 'placeholder' => 'Password')); ?>
                            </div>
                        </div>
						<div class="form-group row">
							<div class="col-md-10"></div>
							<div class="col-md-2">
							<a class="btn btn-sm btn-warning" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Next</a>
							</div>
                        </div>
					</div>
				</div>
				</div>
			<div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
			<div class="card mt-2 text-light" style="background:#243640;">
                    <div class="card-body">

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Pincode<sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'pincode', 'maxlength' => '6', 'id' => 'pincode', 'class' => 'form-control', 'placeholder' => 'Enter Pincode')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">State<sup>*</sup> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_dropdown(array('name' => 'state_id', 'id' => 'state_id', 'class' => 'form-control', 'required' => 'true'), $state_option); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">District<sup>*</sup> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_dropdown(array('name' => 'district_id', 'id' => 'district_id', 'class' => 'form-control'),$distirct_option); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Post Office<sup>*</sup> </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_dropdown(array('name' => 'postoffice_id', 'id' => 'postoffice_id', 'class' => 'form-control'),$postoffice_option); ?>
                            </div>
                        </div>
						<div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Address <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_textarea(array('type' => 'text', 'name' => 'shop_address', 'id' => 'shop_address', 'class' => 'form-control', 'rows' => '2', 'placeholder' => 'Enter Shop Address', 'required' => 'true')); ?>
                            </div>
                        </div>
						<div class="form-group row">
							<div class="col-md-10"></div>
							<div class="col-md-1">
							<a class="btn btn-sm btn-warning" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">Next</a>
							</div>
                        </div>
						
					</div>
			</div>

			</div>
			<div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
			<div class="card mt-2 text-light" style="background:#243640;">
                    <div class="card-body">
			<div class="form-group row d-none">
                            <label class="col-sm-12 col-md-2 col-form-label">Accept Payment<sup>*</sup></label>
                            <div class="col-sm-12 col-md-10 mt-2">
                            <input type="radio" name="pay_mth"  value='0'>C.O.D (Cash On Delivery)&nbsp;&nbsp;
                            <input type="radio" name="pay_mth"   value='1'>Online&nbsp;&nbsp;
                            <input type="radio" name="pay_mth" checked value='2'>Both&nbsp;&nbsp;
                            </div>
                        </div>
						<div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Bank <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                            <?php echo form_dropdown(array('name' => 'bank_id', 'id' => 'bank_id', 'class' => 'form-control', 'required' => 'true'), $bank_option); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Branch <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'branch', 'maxlength' => '25', 'id' => 'branch', 'class' => 'form-control', 'placeholder' => 'Enter Branch')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">IFSC Code <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'ifsc','maxlength' => '11', 'id' => 'ifsc', 'class' => 'form-control', 'placeholder' => 'Enter IFSC Code')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Bank Account No. <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'acc_no', 'maxlength' => '16', 'id' => 'acc_no', 'class' => 'form-control', 'placeholder' => 'Enter Bank Account No.')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Account Holder Name <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'acc_name', 'id' => 'acc_name', 'class' => 'form-control', 'placeholder' => 'Enter Account Holder Name')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Passbook Img <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo form_input(array('name' => 'passbook_img','type'=>'file','id' => 'acc_name', 'class' => 'form-control', 'placeholder' => 'Enter Account Holder Name')); ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-10"></div>
                            <div class="col-md-1">
                            <a class="btn btn-sm btn-warning" id="nav-business-tab" data-toggle="tab" href="#nav-business" role="tab" aria-controls="nav-business" aria-selected="false">Next</a>
                            </div>
                        </div>
						<!-- <div class="form-group row">
							<div class="col-md-10"></div>
							
							<div class="col-md-2">
							<?php echo form_submit('addshop', 'Submit Form', array('class' => 'btn btn-warning btn-sm', 'id' => 'submit-btn')); ?>
							</div>
                        </div> -->
					</div>
			</div>
			</div>
            <div class="tab-pane fade" id="nav-business" role="tabpanel" aria-labelledby="nav-business-tab">
            <div class="card mt-2 text-light" style="background:#243640;">
                    <div class="card-body">
            
                       
                        
                        
                       
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Bussiness Description <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10">
                               <textarea name="business_description" id="business_description" class="form-control" height="100px" width="500px"></textarea>
                            </div>
                            <br>
                            <br>
                            <br>
                             <label class="col-sm-12 col-md-2 col-form-label d-none">Upload Image <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10 d-none">
                              <input type="file" name="upload_image" class="form-control">
                            </div>
                            <br>
                            <br>
                             <label class="col-sm-12 col-md-2 col-form-label d-none">Upload Camera image<sup>*</sup></label>
                            <div class="col-sm-12 col-md-10 d-none">
                              <input type="file" name="upload_camera" class="form-control">
                            </div>
                            <br>
                             <label class="col-sm-12 col-md-2 col-form-label d-none">Upload Pdf <sup>*</sup></label>
                            <div class="col-sm-12 col-md-10 d-none">
                              <input type="file" name="upload_pdf" class="form-control">
                            </div>
                        </div>
                      
                        <div class="form-group row">
                            <div class="col-md-8"></div>
                            <div class="col-md-2">
                            <?php echo form_submit('addshop', 'Submit Form', array('class' => 'btn btn-warning btn-sm', 'id' => 'submit-btn')); ?>
                            <?php echo form_close(); ?>
                        </div>
                        <div class="col-md-2">
                        <a href='<?php echo base_url("adminpanel"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Update Details">
                                                                    <!-- <i class='fas fa-plus'></i> -->Login as seller
                                                                </a>
                  <!-- <a href="<php echo base_url('/adminpanel') ?>"><button href="<?php echo base_url('/adminpanel') ?>" class="btn btn-info btn-sm">Login as seller</button></a> -->
                         </div>
                        </div>
                    </div>
            </div>
            </div>
		</div>
	
	</div>
</section>
<?php include 'bottom_section.php'; ?>
<script>
    $(document).ready(function(e) {
        $('body').on('change', '#state_id', function() {
            var stateid = $(this).val();
            $.ajax({
                url: "<?php echo base_url('website/ajax_getdistrict'); ?>",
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
        $('body').on('keyup', '#pincode', function() {
            var pincode = $(this).val();
            if(pincode.length==6){
            $.ajax({
                url: "<?php echo base_url('website/ajax_pincodedata'); ?>",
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