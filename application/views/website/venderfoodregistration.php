<?php
header('Cache-Control: no cache');
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>
    <?php include 'toplink.php' ?>
</head>

<body>
    <?php include 'navbar.php' ?>
    <main class="main pages">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url('website/index') ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Pages <span></span> Venderregistration
                </div>
            </div>
        </div>
        <div class="page-content pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-10 col-lg-12 m-auto">
                        <section class="mb-50">

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="contact-from-area padding-20-row-col">
                                        <h5 class="text-brand mb-10">FILL THE BASIC INFORMATION</h5>

                                        <form class="contact-form-style mt-30" action="<?php echo base_url('website/venderfoodregistrationverify'); ?>" method="POST">
                                        
                                            <div class="row">
                                            <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Vender Name</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="vender_name" placeholder="Enter Vender Name" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Restaurant Name</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="resturent_name" placeholder="Enter Shop Name" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Owner Name</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="ownername" placeholder="Enter Owner Name" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Business Phone</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="businessphone" placeholder="Enter Business Phone" type="tel" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Business Email</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="businessemail" placeholder="Enter Business Email" type="email" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">GST Number</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="gstnumber" placeholder="Enter GST Number (Optional)" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">FSSAI Certificate</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="certificate" placeholder="Enter GST Number (Optional)" type="file" />
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Address</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="address" placeholder="Address" type="text" />
                                                    </div>
                                                </div>
                                                 <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Sidebar Category</h6>
                                                    <div class="input-style mb-20">
                                                        <select name="sidebarcategory" style="height: 64px;padding:10px;" class="form-control">
                                                            <option value="">Select Sidebar Category</option>
                                                            <?php
                                                              if(!empty($sidebarcartlist)){
                                                                  foreach($sidebarcartlist as $key => $value){
                                                                      ?><option value="<?php echo $value['_id'];?>"><?php echo $value['categoryName'];?></option><?php
                                                                  }
                                                              }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                 <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Cost Of Two</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="costForTwo" placeholder="Cost Of Two" type="text" />
                                                    </div>
                                                </div>
                                                <h5 class="text-brand mb-10">PRODUCT INFORMATION</h5>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Product Categories</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="product_category" placeholder="Address" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Product Name</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="product_name" placeholder="Product Name" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Product Description</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="product_description" placeholder="Product Description" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Product Price</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="product_price" placeholder="Product Price" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#5858d6;">Product Image</h6>
                                                    <div class="input-style mb-20">
                                                    <input name="productimage" placeholder="Product Image" type="file" />
                                                    </div>
                                                </div>
                                                 




                                                <input type="hidden" name="email" value="<?php echo $email; ?>" />
                                    <input type="hidden" name="authenticationMethod" value="<?php echo $authenticationMethod; ?>" />
                                    <input type="hidden" name="password" value="<?php echo $password; ?>" />
                                    <input type="hidden" name="vender_type" value="<?php echo $vender_type; ?>" />



                                    <div class="form-group">
                                                <button type="submit" class="btn btn-heading btn-block hover-up" name="login">submit</button>
                                            </div>



                                                <!-- <div class="col-lg-6 col-md-6">
                                                    <div class="input-style mb-20">
                                                        <input name="vendername" placeholder="Enter Vender Name" type="text" />
                                                    </div>
                                                </div>

                                                <div class="col-lg-6 col-md-6">
                                                    <div class="input-style mb-20">
                                                        <input name="shopname" placeholder="Enter Shop Name" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <div class="input-style mb-20">
                                                        <input name="ownername" placeholder="Enter Owner Name" type="text" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <div class="input-style mb-20">
                                                        <input name="businessphone" placeholder="Enter Business Phone" type="tel" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <div class="input-style mb-20">
                                                        <input name="businessemail" placeholder="Enter Business Email" type="tel" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <div class="input-style mt-25">
                                                        <input name="gstnumber" placeholder="Enter GST Number (Optional)" type="tel" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <h6 class="mb-20" style="color:#14d114;">FSSAI Certificate</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="image" placeholder="FSS" type="file" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <h6 class="mb-20" style="color:#14d114;">Shop Image 1</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="image" placeholder="FSS" type="file" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                    <h6 class="mb-20" style="color:#14d114;">Shop Image 2</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="image" placeholder="FSS" type="file" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#14d114;">Shop Opening Time</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="gstnumber" placeholder="Enter GST Number (Optional)" type="time" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
                                                <h6 class="mb-20" style="color:#ff6600;">Shop Closing Time</h6>
                                                    <div class="input-style mb-20">
                                                        <input name="gstnumber" placeholder="Enter GST Number (Optional)" type="time" />
                                                    </div>
                                                </div> -->
                                              
                                             
                                                <!-- <div class="col-lg-12 col-md-12">
                                                    <div class="textarea-style mb-30">
                                                        <textarea name="address" placeholder="Location"></textarea>
                                                    </div>
                                                    <button class="submit submit-auto-width" type="submit">Next</button>
                                                </div> -->
                                            </div>
                                        </form>
                                        <p class="form-messege"></p>
                                    </div>
                                </div>

                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
    <?php include 'footerlink.php' ?>
</body>

</html>