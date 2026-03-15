<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border">
                        <div class="card-title">Add OfferArea</div>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo base_url('admin/website/updateoffer'); ?>"  enctype="multipart/form-data" method="POST" accept-charset="utf-8">
                            <div class="row form-group">
                                <div class="col-md-1"></div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="row form-group">
                                        <label class="col-sm-12 col-md-2 col-form-label">Name <span class="text-danger">*</span></label>
                                        <div class="col-sm-12 col-md-8">
                                            <input type="hidden" name="editid" value="<?php echo $oneoffer['id'];  ?>" >
                                            <input type="text" name="heading" id="heading" placeholder="Name" value="<?php echo $oneoffer['heading']; ?>" class="form-control" required="true">
                                        </div>
                                    </div>
                                    
                                    
                                <div class="col-sm-12 col-md-6">
                                    <div class="col-sm-12 col-md-6">
                                        <div style="width:150px; height:180px; border:1px solid #CCCCCC;" id='imgInp'>
                                            <img src="<?php echo file_url($oneoffer['image']);?>" alt="" id="previewHolder" height="180" width="150">
                                        </div>
                                        <input type="file" name="image" id="filePhoto" onchange="readURL(this,'#blah');">
                                    </div>
                                </div>

                                 <div class="col-sm-12 col-md-6">
                                    <div class="col-sm-12 col-md-6">
                                        <div style="width:150px; height:180px; border:1px solid #CCCCCC;" id='imgInp'>
                                            <img src="<?php echo file_url($oneoffer['image1']);?>" alt="" id="previewHolder1" height="180" width="150">
                                        </div>
                                        <input type="file" name="image1" id="filePhoto1" onchange="readURL1(this,'#blah');">
                                    </div>
                                </div>

                                 <div class="col-sm-12 col-md-6">
                                    <div class="col-sm-12 col-md-6">
                                        <div style="width:150px; height:180px; border:1px solid #CCCCCC;" id='imgInp'>
                                            <img src="<?php echo file_url($oneoffer['image2']);?>" alt="" id="previewHolder2" height="180" width="150">
                                        </div>
                                        <input type="file" name="image2" id="filePhoto2" onchange="readURL2(this,'#blah');">
                                    </div>
                                </div>

                                 <div class="col-sm-12 col-md-6">
                                    <div class="col-sm-12 col-md-6">
                                        <div style="width:150px; height:180px; border:1px solid #CCCCCC;" id='imgInp'>
                                            <img src="<?php echo file_url($oneoffer['image3']);?>" alt="" id="previewHolder3" height="180" width="150">
                                        </div>
                                        <input type="file" name="image3" id="filePhoto3" onchange="readURL3(this,'#blah');">
                                    </div>
                                </div>
                            </div>
                           
                            
                            
                            
                             
                            
                             
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-sm-12">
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

        function readURL1(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#previewHolder1').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#filePhoto1").change(function() {
            readURL1(this);
        });

        function readURL2(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#previewHolder2').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#filePhoto2").change(function() {
            readURL2(this);
        });

        function readURL3(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#previewHolder3').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#filePhoto3").change(function() {
            readURL3(this);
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