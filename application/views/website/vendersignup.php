<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>
    <?php include 'toplink.php' ?>
</head>

<body>
    <?php include 'navbar.php' ?>

    <?php
    if (isset($_SESSION['save'])) {
    ?>
        <div class="alert alert-success radius">
            <strong>Register Successfull</strong>
        </div>
    <?php unset($_SESSION['save']);
    }
    ?>
    <!--End header-->
    <main class="main pages">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url("website/index"); ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Pages <span></span> My Account
                </div>
            </div>
        </div>
        <div class="page-content pt-35  pb-35">
            <div class="container">
                <div class="row">
                <div class="col-xl-8 col-lg-10 col-md-12 m-auto text-center">
                <h1 class="mb-5">Vendor Signup</h1>
                </div>
                
                    <div class="col-xl-8 col-lg-10 col-md-12 m-auto pt-15">
                        <div class="row" style="border:1px solid black; padding: 15px; border-radius: 25px;">
                            <div class="col-lg-12 pr-30 d-none d-lg-block">
                          
                            </div>
                            <div class="col-lg-12 col-md-12">
                            <form action="#" id="vendorForm" method="POST" enctype="multipart/form-data">
                            <div class="row">
                            <div class="form-group col-md-4">
                                                            <label>Vendor Name <span class="required">*</span></label>
                                                            <input required=""  class="form-control" name="vendorName" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Shop Name <span class="required">*</span></label>
                                                            <input required=""  class="form-control" name="shopName" type="text" />
                                                        </div>
                                                        
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Shop Image <span class="required">*</span></label>
                                                             <input class="form-control" name="shopPhotos" type="file" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Description <span class="required">*</span></label>
                                                             <input required=""  class="form-control" name="shopDescription" type="text" />
                                                         </div>
                                                         
                                                         <!-- <div class="form-group col-md-4">
                                                            <label>Vendor Rating <span class="required">*</span></label>
                                                           
                                                            <input class="form-control" name="ratingAndReviews" type="text" required  />
                                                        </div> -->
                                                         
                                                          <div class="form-group col-md-4">
                                                            <label>Vendor Mobile Number <span class="required">*</span></label>
                                                             <input required=""  class="form-control" name="businessPhoneNumber" type="text" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Shop Address <span class="required">*</span></label>
                                                              <input required=""  class="form-control" name="location" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label>Pincode <span class="required">*</span></label>
                                                              <input required=""  class="form-control" name="pincode" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label>Landmark <span class="required">*</span></label>
                                                              <input required=""  class="form-control" name="landmark" type="text" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Payment Method  <span class="required">*</span></label>
                                                              <input required=""  class="form-control" name="paymentMethod" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Trade Licence Number  <span class="required">*</span></label>
                                                             <input required=""  class="form-control" name="tradeLicenceNumber" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Email <span class="required">*</span></label>
                                                              <input required  class="form-control" name="businessEmail" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Vendor Tag  <span class="required">*</span></label>
                                                             <select class="form-control" required name="type">
                                                                <option value="Electronics">Electronics</option>
                                                                <option value="Clothing">Clothing</option>
                                                             </select>
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Password <span class="required">*</span></label>
                                                              <input required="" required  class="form-control" name="password" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Confirm Password <span class="required">*</span></label>
                                                              <input required=""  class="form-control" name="conpassword" type="text" />
                                                         </div>
                                                          <div class="form-group col-md-12">
                                                              <h4>Shop Time schedule</h4>
                                                          </div>
                                                            <div class="form-group col-md-6">
                                                               <h5>Opening Time</h5>
                                                          </div>
                                                           <div class="form-group col-md-6">
                                                              <h5>Closing Time</h5>
                                                          </div>
                                                          
                                                         <div class="form-group col-md-3">
                                                            
                                                            <label> Hrs. <span class="required">*</span></label>
                                                            <select class="form-control" name="Opening_hrs" >
                                                                    <option value="0">0</option>
                                                                     <option value="1AM">1AM</option>
                                                                     <option value="2AM">2AM</option>
                                                                     <option value="3AM">3AM</option>
                                                                     <option value="4AM">4AM</option>
                                                                     <option value="5AM">5AM</option>
                                                                     <option value="6AM">6AM</option>
                                                                     <option value="7AM">7AM</option>
                                                                     <option value="8AM">8AM</option>
                                                                     <option value="9AM">9AM</option>
                                                                     <option value="10AM">10AM</option>
                                                                     <option value="11AM">11AM</option>
                                                                     <option value="12AM">12AM</option>
                                                                     <option value="1PM">1PM</option>
                                                                     <option value="2PM">2PM</option>
                                                                     <option value="3PM">3PM</option>
                                                                     <option value="4PM">4PM</option>
                                                                     <option value="5PM">5PM</option>
                                                                     <option value="6PM">6PM</option>
                                                                     <option value="7PM">7PM</option>
                                                                     <option value="8PM">8PM</option>
                                                                     <option value="9PM">9PM</option>
                                                                     <option value="10PM">10PM</option>
                                                                     <option value="11PM">11PM</option>
                                                                     <option value="12PM">12PM</option>
                                                                </select>
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            <label> Min.  <span class="required">*</span></label>
                                                             <select class="form-control"  name="Opening_min" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <label> Hrs.  <span class="required">*</span></label>
                                                             <select class="form-control"  name="Closing_hrs" >
                                                                    <option value="0">0</option>
                                                                     <option value="1AM">1AM</option>
                                                                     <option value="2AM">2AM</option>
                                                                     <option value="3AM">3AM</option>
                                                                     <option value="4AM">4AM</option>
                                                                     <option value="5AM">5AM</option>
                                                                     <option value="6AM">6AM</option>
                                                                     <option value="7AM">7AM</option>
                                                                     <option value="8AM">8AM</option>
                                                                     <option value="9AM">9AM</option>
                                                                     <option value="10AM">10AM</option>
                                                                     <option value="11AM">11AM</option>
                                                                     <option value="12AM">12AM</option>
                                                                     <option value="1PM">1PM</option>
                                                                     <option value="2PM">2PM</option>
                                                                     <option value="3PM">3PM</option>
                                                                     <option value="4PM">4PM</option>
                                                                     <option value="5PM">5PM</option>
                                                                     <option value="6PM">6PM</option>
                                                                     <option value="7PM">7PM</option>
                                                                     <option value="8PM">8PM</option>
                                                                     <option value="9PM">9PM</option>
                                                                     <option value="10PM">10PM</option>
                                                                     <option value="11PM">11PM</option>
                                                                     <option value="12PM">12PM</option>
                                                                </select>
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            <label> Min.  <span class="required">*</span></label>
                                                            <select class="form-control" name="Closing_min" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                         
                                                         
                                                         
                                                         
                                                         
                                                         
                                                         
                                                          <div class="form-group col-md-4">
                                                            <label> Closing Day  <span class="required">*</span></label>
                                                            <Select class="form-control" name="closingDay">
                                                                <option value="" disable>Select Day</option>
                                                                <option  value="Sunday">Sunday</option>
                                                                <option  value="Monday">Monday</option>
                                                                <option  value="Tuesday">Tuesday</option>
                                                                <option  value="Wednesday">Wednesday</option>
                                                                <option  value="Thursday">Thursday</option>
                                                                <option  value="Friday">Friday</option>
                                                                 <option value="Saturday">Saturday</option>
                                                            </Select>
                                                          </div>


                                                      

                                                        <div class="col-md-12">

                                                         

                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold" value="Submit">Save Change</button>
                                                        </div>
                                                    </div>
                                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/banner/logo.png')?>"
                     style="width:20%;" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

$(document).ready(function () {
    $("#vendorForm").submit(function (e) {
        e.preventDefault(); // Prevent form submission
        
        $.ajax({
            url: "<?= base_url('website/addvendor'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (response) {
                if (response.status) {
                    Swal.fire({
                        title: "Success!",
                        text: response.message,
                        icon: "success"
                    }).then(() => {
                        window.location.href = "<?= base_url('website/venderlogin'); ?>";
                    });
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: response.message,
                        icon: "error"
                    });
                }
            }
        });
    });
});
</script>
  
</body>
</html>