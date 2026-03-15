<section class="content">
      <div class="container-fluid">

        <div class="row">

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Shop Details</h3>
                    </div>
                    <div class="card-body">
                    <!-- <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Refer Member ID</label>
                            <div class="col-sm-12 col-md-10">
                            <?php //echo $oneshop['member']; ?>
                            </div>
                        </div><hr> -->
                    <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Name </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['name']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Mobile No. </label>
                            <div class="col-md-10">
                                <?php echo $oneshop['mobile']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Email Address </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['email']; ?>
                            </div>
                        </div> <hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">GST No. </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['gst_no']; ?>
                            </div>
                        </div> <hr>
                        <!-- <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Registration No. </label>
                            <div class="col-sm-12 col-md-10">
                                <php echo $oneshop['registration_no']; ?>
                            </div>
                        </div> <hr> -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">FSSAI Licence No. </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['licence_no']; ?>
                            </div>
                        </div> <hr>
                        <!-- <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">CIN </label>
                            <div class="col-sm-12 col-md-10">
                                <php echo $oneshop['cin_no']; ?>
                            </div>
                        </div> <hr> -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Aadhar Card No. </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['aadhar_card']; ?>
                            </div>
                        </div> <hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">PAN No. </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['pan_card']; ?>
                            </div>
                        </div> <hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Whatsapp No.</label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['whatsapp_no']; ?>
                            </div>
                        </div> <hr>
                        <!-- <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Commissions(%)</label>
                            <div class="col-sm-12 col-md-10">
                            <?php //echo $oneshop['commission']; ?>
                            </div>
                        </div> <hr> -->
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Username </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['username']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Password </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['password']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Under location </label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['location_name']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Address</label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['shop_address']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">State</label>
                            <div class="col-sm-12 col-md-10">
                            <?php echo $oneshop['statename']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">District</label>
                            <div class="col-sm-12 col-md-10">
                            <?php echo $oneshop['districtname']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Pincode</label>
                            <div class="col-sm-12 col-md-10">
                                <?php echo $oneshop['pincode']; ?>
                            </div>
                        </div><hr>
                        <!-- <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Payment Option </label>
                            <div class="col-sm-12 col-md-10">
                                <php if($oneshop['pay_mth']=="0"){ 
                                    echo "C.O.D";
                                    }elseif($oneshop['pay_mth']=="1"){ 
                                        echo "Online";
                                    }elseif($oneshop['pay_mth']=="2"){ 
                                        echo "C.O.D , Online";
                                    }
                                    
                                    ?>
                            </div>
                        </div> -->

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
                            <label class="col-sm-12 col-md-3 col-form-label">Bank</label>
                            <div class="col-sm-12 col-md-9">
                            <?php echo $oneshop['bankname']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Branch</label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo $oneshop['branch']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">IFSC Code</label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo $oneshop['ifsc']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Bank Account No. </label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo $oneshop['acc_no']; ?>
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Account Holder Name</label>
                            <div class="col-sm-12 col-md-9">
                                <?php echo $oneshop['acc_name']; ?>
                            </div>
                        </div>
                         <!-- <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Business Description</label>
                            <div class="col-sm-12 col-md-9">
                                <php echo $oneshop['business_description']; ?>
                            </div>
                        </div><hr> -->
                     
                         <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">FSSAI License</label>
                            <div class="col-sm-12 col-md-9">
                              <img src="<?php echo file_url().$oneshop['food_licence_img'] ?>" width="90px;">
                            </div>
                        </div><hr>
                         <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">GST Img</label>
                            <div class="col-sm-12 col-md-9">
                            <img src="<?php echo file_url().$oneshop['gst_img'] ?>" width="90px;">
                             <!-- <a href="../../../<php echo $oneshop['upload_pdf']; ?>"><i class="fa fa-file-pdf-o" style="font-size:48px;color:red"></i></a> -->
                            </div>
                        </div><hr>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">PAN</label>
                            <div class="col-sm-12 col-md-9">
                            <img src="<?php echo file_url().$oneshop['pan_img'] ?>" width="90px;">
                             <!-- <a href="../../../<php echo $oneshop['upload_pdf']; ?>"><i class="fa fa-file-pdf-o" style="font-size:48px;color:red"></i></a> -->
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Aadhaar Front</label>
                            <div class="col-sm-12 col-md-9">
                            <img src="<?php echo file_url().$oneshop['front_aimg'] ?>" width="90px;">
                             <!-- <a href="../../../<php echo $oneshop['front_aimg']; ?>"><i class="fa fa-file-pdf-o" style="font-size:48px;color:red"></i></a> -->
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Aadhaar Back</label>
                            <div class="col-sm-12 col-md-9">
                            <img src="<?php echo file_url().$oneshop['back_aimg'] ?>" width="90px;">
                             <!-- <a href="../../../<php echo $oneshop['back_aimg']; ?>"><i class="fa fa-file-pdf-o" style="font-size:48px;color:red"></i></a> -->
                            </div>
                        </div><hr>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-3 col-form-label">Passbook</label>
                            <div class="col-sm-12 col-md-9">
                            <img src="<?php echo file_url().$oneshop['passbook_img'] ?>" width="90px;">
                            </div>
                        </div><hr>
                    </div>
                </div>
            </div>
     
        </div>

        </div>
    </section>    
<script>
	$(document).ready(function(e) {
		var table=$('.data-table').DataTable({
			scrollCollapse: true,
			autoWidth: false,
			responsive: true,
			columnDefs: [{
				targets: "no-sort",
				orderable: false,
			}],
			"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
			"language": {
				"info": "_START_-_END_ of _TOTAL_ entries",
				searchPlaceholder: "Search"
			},
		});			
    });
</script>