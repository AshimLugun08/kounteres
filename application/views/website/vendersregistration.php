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
                                        <h5 class="text-brand mb-10">Vender Registration</h5>


                                        <form class="contact-form-style mt-30" id="contact-form" action="#" method="post">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                     <label>What Are You Register For</label>
                                                    <div class="custom_select">
                                                        <select class="form-control select-active input-style mb-20 ">
                                                            <!-- <option value="Sinfokart Food">Sinfokart Food</option> -->
                                                            <option value="Sinfokart Grocery">Sinfokart Grocery</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6">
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
                                                </div>
                                              
                                             
                                                <div class="col-lg-12 col-md-12">
                                                    <div class="textarea-style mb-30">
                                                        <textarea name="address" placeholder="Location"></textarea>
                                                    </div>
                                                    <button class="submit submit-auto-width" type="submit">Next</button>
                                                </div>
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
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/theme/loading.gif') ?>" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>
</body>

</html>