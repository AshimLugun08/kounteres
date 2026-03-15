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
                    <span></span> Pages <span></span> Venderfoodtermandcondition
                </div>
            </div>
        </div>
        <div class="page-content pt-50">


            <div class="container">
                <div class="row">
                    <div class="col-xl-10 col-lg-12 m-auto">
                        <form action="<?php echo base_url('website/vendergroceryregistration'); ?>" method="POST">
                            <section class="mb-50">
                                <h2 class="title style-3 mb-40 text-center">Important Notic For Grocery Venders</h2>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <h6 class="mb-5 text-brand">Requirements for Registration</h6>
                                        <p class="mb-10" style="color:red;">Before you begin the registration process, please ensure you have the following information and documents ready:</p>
                                        <h6>Basic Information</h6>
                                        <p>Vendor Name</p>
                                        <p>Restaurant Name</p>
                                        <p>Owner Name</p>
                                        <p>Contact Information (name and email address)</p>
                                        <p>Business Full Address</p>
                                        <h6>Legal Documents</h6>
                                        <p>Food License/Certificate</p>
                                        <p>GST Number (if applicable)</p>
                                        <h6>Menu Information:</h6>
                                        <p>List of Menu Categories (e.g., appetizers, main courses, desserts)</p>
                                        <p>Sample Menu List including - Name, Description and Price</p>
                                        <h6>Additional Details</h6>
                                        <p>Shop Photos</p>
                                        <h6 class="mb-5 text-brand">Additional Notice:</h6>
                                        <h6>Accurate Information:</h6>
                                        <p>Ensure all provided information is accurate and up-to-date. Misleading information may result in delays or rejection of your application.</p>
                                        <h6>Document Verification:</h6>
                                        <p>All legal documents must be valid and clearly legible. Documents that are expired or illegible will not be accepted.</p>
                                        <h6>Quality Photos:</h6>
                                        <p>Photos of your shop should be clear and professional. This helps in building trust with customers and improves the visibility of your listing.</p>
                                        <h6>Menu Listings:</h6>
                                        <p>Provide a comprehensive menu with accurate descriptions and prices. This helps customers make informed choices and improves their ordering experience.</p>
                                        <h6>Compliance:</h6>
                                        <p>Ensure your business complies with all local regulations and requirements. Possessing a valid business registration and GST number (if applicable) is mandatory.</p>
                                        <h6>Approval Process:</h6>
                                        <p>After submitting your application, our admin team will review the information and documents. You will be notified via email about the status of your application. If approved, you will receive access to our vendor portal to start listing your products.</p>
                                        <h6>Customer Support:</h6>
                                        <p>In case you need any assistance during the registration process, please contact our support team at [deligo@gmail.com].</p>
                                        <p>By preparing the required details and documents, you can expedite the registration process and start showcasing your delicious food offerings to our customers. Thank you for your cooperation.</p>


                                    </div>
                                    <input type="hidden" name="email" value="<?php echo $email; ?>" />
                                    <input type="hidden" name="authenticationMethod" value="<?php echo $authenticationMethod; ?>" />
                                    <input type="hidden" name="password" value="<?php echo $password; ?>" />
                                    <input type="hidden" name="vender_type" value="<?php echo $vender_type; ?>" />
                                    <br>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-heading btn-block hover-up">submit</button>
                                    </div>

                                </div>
                            </section>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
    <?php include 'footerlink.php' ?>
</body>
</html>