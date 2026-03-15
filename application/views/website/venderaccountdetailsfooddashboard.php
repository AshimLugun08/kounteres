<?php
header('Cache-Control: no cache');
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>
    <?php include 'toplink.php' ?>
    <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/theme/favicon.svg" />
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($this->session->web_msg)) { ?>
                swal('Sinfokart!', '<?php echo $this->session->web_msg; ?>', 'success');
            <?php } else if (isset($this->session->web_err_msg)) { ?>
                swal('Opps!', '<?php echo $this->session->web_err_msg; ?>', 'error');
            <?php } ?>
        });
    </script>
     <style>
  
        /* Default styles (for screens 1440px and wider) */
        #yourDivId {
            display: block;
        }

        /* Media query for screens below 1440px */
        @media only screen and (max-width: 1439px) {
            #yourDivId {
                display: none; /* Keep it visible, modify if needed */
                background-color: lightgrey; /* Example: Change background color */
                padding: 10px; /* Example: Add some padding */
            }

            #yourDivId .col-name, 
            #yourDivId .col-price, 
            #yourDivId .col-date {
                text-align: center; /* Example: Align content center */
                font-size: 12px; /* Example: Reduce font size */
            }

            /* You can add specific styles to reduce spacing, font size, etc. */
            #yourDivId .info h6 {
                font-size: 14px; /* Adjust font size for smaller screens */
            }
        }
    </style>
</head>

<body>
    <!--  -->
    <header class="header-area header-style-1 header-height-2">
        <div class="mobile-promotion">
            <span>Grand opening, <strong>up to 15%</strong> off all items. Only <strong>3 days</strong> left</span>
        </div>
        <style>
            .sasu:hover {
                background-color: green !important;
            }
        </style>
        <!------------------------------------------------------------- NAVBAR -------------------------------------------------------------------------->
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <div class="logo logo-width-1 d-block d-lg-none">
                        <a href="<?php echo base_url("website/index"); ?>"><img src="<?php echo file_url('assets/imgs/banner/Sinfokart.png') ?>" alt="logo" style="padding-top:10px;" /></a>
                    </div>
                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading">
                            <nav>
                                <ul>
                                    <li>
                                        <a href="<?php echo base_url("website/index"); ?>">Home</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url("website/pageabout"); ?>">About Us</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url("website/venderlogin"); ?>">Vender Login</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url("website/cart"); ?>">Cart</a>
                                    </li>

                                    <li>
                                        <a href="<?php echo base_url("website/contact"); ?>">Contact</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url("website/food"); ?>"><span class="sasu" style="background-color:#14d114;color:#fff;border-radius:5px; padding:10px">Food</span></a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url("website/index"); ?>"><span class="sasu" style="background-color:#14d114;color:#fff;border-radius:5px; padding:10px">Grocery</span></a>
                                    </li>

                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-flex">
                        <img src="<?php echo file_url('assets/imgs/theme/icons/icon-headphone.svg') ?>" alt="hotline" />
                        <p>1900 - 888<span>24/7 Support Center</span></p>
                    </div>
                    <div class="header-action-icon-2 d-block d-lg-none">
                        <div class="burger-icon burger-icon-white">
                            <span class="burger-icon-top"></span>
                            <span class="burger-icon-mid"></span>
                            <span class="burger-icon-bottom"></span>
                        </div>
                    </div>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a href="<?php echo base_url('website/wishlist') ?>">
                                    <img alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-heart.svg') ?>" />
                                    <span class="pro-count white">4</span>
                                </a>
                            </div>
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="#">
                                    <img alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-cart.svg') ?>" />
                                    <span class="pro-count white">2</span>
                                </a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="<?php echo base_url('website/wishlist') ?>"><img alt="Nest" src="<?php echo file_url('assets/imgs/shop/thumbnail-3.jpg') ?>" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="<?php echo base_url('website/wishlist') ?>">Plain Striola Shirts</a></h4>
                                                <h3><span>1 × </span>₹ 800.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="<?php echo base_url('website/wishlist') ?>"><img alt="Nest" src="<?php echo file_url('assets/imgs/shop/thumbnail-4.jpg') ?>" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="<?php echo base_url('website/wishlist') ?>">Macbook Pro 2024</a></h4>
                                                <h3><span>1 × </span> 3500.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Total <span>₹ 383.00</span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="shopcart.php">View cart</a>
                                            <a href="shopcheckout.php">Checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- mobile navbar -->
    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo">
                    <a href="<?php echo base_url('website/index') ?>"><img src="<?php echo file_url('assets/imgs/banner/Sinfokart.png') ?>" alt="logo" /></a>
                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="mobile-search search-style-3 mobile-header-border">
                    <form action="#">
                        <input type="text" placeholder="Search for items…" />
                        <button type="submit"><i class="fi-rs-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu-wrap mobile-header-border">
                    <nav>
                        <ul class="mobile-menu font-heading">
                            <a href="<?php echo base_url("website/food"); ?>"><span class="sasu" style="background-color:#14d114;color:#fff;border-radius:5px; padding:10px">Food</span></a>&nbsp;&nbsp;&nbsp;
                            <a href="<?php echo base_url("website/index"); ?>"><span class="sasu" style="background-color:#14d114;color:#fff;border-radius:5px; padding:10px">Grocery</span></a>
                            <li><a href="<?php echo base_url("website/index"); ?>">Home</a></li>
                            <li class="menu-item-has-children">
                                <a href="shop-grid-right.php">shop</a>
                                <ul class="dropdown">
                                    <li><a href="<?php echo base_url("website/shopwishlist"); ?>">Shop – Wishlist</a></li>
                                    <li><a href="<?php echo base_url("website/shopcart"); ?>">Shop – Cart</a></li>
                                    <li><a href="<?php echo base_url("website/shopcheckout"); ?>">Shop – Checkout</a></li>

                                    <!-- <li class="menu-item-has-children">
                                    <a href="#">Shop Invoice</a>
                                    <ul class="dropdown">
                                        <li><a href="<?php echo base_url("website/shopinvoice1"); ?>">Shop Invoice 1</a></li>
                                        <li><a href="<?php echo base_url("website/shopinvoice2"); ?>">Shop Invoice 2</a></li>
                                        <li><a href="<?php echo base_url("website/shopinvoice3"); ?>">Shop Invoice 3</a></li>
                                        <li><a href="<?php echo base_url("website/shopinvoice4"); ?>">Shop Invoice 4</a></li>
                                        <li><a href="<?php echo base_url("website/shopinvoice5"); ?>">Shop Invoice 5</a></li>
                                        <li><a href="<?php echo base_url("website/shopinvoice6"); ?>">Shop Invoice 6</a></li>
                                    </ul>
                                </li> -->
                                </ul>
                            </li>
                            <!-- <li class="menu-item-has-children">
                            <a href="#">Vendors</a>
                            <ul class="dropdown">
                                <li><a href="<?php echo base_url("website/vendorsgrid"); ?>">Vendors Grid</a></li>
                                <li><a href="<?php echo base_url("website/vendorslist"); ?>">Vendors List</a></li>
                                <li><a href="<?php echo base_url("website/vendordetails1"); ?>">Vendor Details 01</a></li>
                                <li><a href="<?php echo base_url("website/vendordetails2"); ?>">Vendor Details 02</a></li>
                                <li><a href="<?php echo base_url("website/vendordashboard"); ?>">Vendor Dashboard</a></li>
                                <li><a href="<?php echo base_url("website/vendorguide"); ?>">Vendor Guide</a></li>
                            </ul>
                        </li> -->


                            <li class="menu-item-has-children">
                                <a href="#">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="<?php echo base_url("website/pageabout"); ?>">About Us</a></li>
                                    <li><a href="<?php echo base_url("website/pagecontact"); ?>">Contact</a></li>
                                    <li><a href="<?php echo base_url("website/pageaccount"); ?>">My Account</a></li>
                                    <li><a href="<?php echo base_url("website/pagelogin"); ?>">Login</a></li>
                                    <li><a href="<?php echo base_url("website/pageregister"); ?>">Register</a></li>
                                    <li><a href="<?php echo base_url("website/pageforgotpassword"); ?>">Forgot password</a></li>
                                    <li><a href="<?php echo base_url("website/pageresetpassword"); ?>">Reset password</a></li>
                                    <li><a href="<?php echo base_url("website/pagepurchaseguide"); ?>">Purchase Guide</a></li>
                                    <!-- <li><a href="<php echo base_url("website/pageprivacypolicy"); ?>">Privacy Policy</a></li>
                                <li><a href="<php echo base_url("website/pageterms"); ?>">Terms of Service</a></li>
                                <li><a href="<php echo base_url("website/page404"); ?>">404 Page</a></li> -->
                                </ul>
                            </li>
                            <!-- <li class="menu-item-has-children">
                                <a href="#">Language</a>
                                <ul class="dropdown">
                                    <li><a href="#">English</a></li>
                                    <li><a href="#">French</a></li>
                                    <li><a href="#">German</a></li>
                                    <li><a href="#">Spanish</a></li>
                                </ul>
                            </li> -->
                        </ul>
                    </nav>
                    <!-- mobile menu end -->
                </div>
                <div class="mobile-header-info-wrap">
                    <div class="single-mobile-header-info">
                        <a href="<?php echo base_url("website/pagecontact"); ?>"><i class="fi-rs-marker"></i> Our location </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="<?php echo base_url("website/pagelogin"); ?>"><i class="fi-rs-user"></i>Log In / Sign Up </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="#"><i class="fi-rs-headphones"></i>(+01) - 2345 - 6789 </a>
                    </div>
                </div>
                <div class="mobile-social-icon mb-50">
                    <h6 class="mb-15">Follow Us</h6>
                    <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-facebook-white.svg') ?>" alt="" /></a>
                    <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-twitter-white.svg') ?>" alt="" /></a>
                    <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-instagram-white.svg') ?>" alt="" /></a>
                    <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-pinterest-white.svg') ?>" alt="" /></a>
                    <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-youtube-white.svg') ?>" alt="" /></a>
                </div>
                <div class="site-copyright">Copyright 2024 © Sinfokart. All rights reserved. Powered by Brightcode.</div>
            </div>
        </div>
    </div>
    <!--  -->
    <main class="main pages">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Pages <span></span> Vender Account
                </div>
            </div>
        </div>
        <div class="page-content pt-80 pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 m-auto">
                        <div class="row">
                            <div class="col-md-3">

                                <div class="dashboard-menu">
                                    <ul class="nav flex-column" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link <?php echo $_SESSION['page-redirectdashboardtab'] ?>" id="dashboard-tab" data-bs-toggle="tab" href="#dashboard" role="tab" aria-controls="dashboard" aria-selected="false"><i class="fi-rs-settings-sliders mr-10"></i>Dashboard </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirectaddfoodttab'])) echo $_SESSION['page-redirectaddfoodttab'] ?>" id="addproduct-tab" data-bs-toggle="tab" href="#addproduct" role="tab" aria-controls="addproduct" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Add Food</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php  if(!empty($_SESSION['page-redirectaddcategorytab'])) echo $_SESSION['page-redirectaddcategorytab'] ?>" id="addcategory-tab" data-bs-toggle="tab" href="#addcategory" role="tab" aria-controls="addcategory" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Add Category</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirectcategorylisttab']))  echo $_SESSION['page-redirectcategorylisttab'] ?>" id="categorylist-tab" data-bs-toggle="tab" href="#categorylist" role="tab" aria-controls="categorylist" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Category List</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirectaddsubcategorytab'])) echo $_SESSION['page-redirectaddsubcategorytab'] ?>" id="addsubcategory-tab" data-bs-toggle="tab" href="#addsubcategory" role="tab" aria-controls="addsubcategory" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Add Subcategory</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirectsubcategorylisttab'])) echo $_SESSION['page-redirectsubcategorylisttab'] ?>" id="subcategorylist-tab" data-bs-toggle="tab" href="#subcategorylist" role="tab" aria-controls="subcategorylist" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Subcategory List</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirectproductlisttab'])) echo $_SESSION['page-redirectproductlisttab'] ?>" id="venderproductlist-tab" data-bs-toggle="tab" href="#venderproductlist" role="tab" aria-controls="venderproductlist" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Product List</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderpendingorders-tab" data-bs-toggle="tab" href="#venderpendingorders" role="tab" aria-controls="venderpendingorders" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Pending Orders</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderconfirmorders-tab" data-bs-toggle="tab" href="#venderconfirmorders" role="tab" aria-controls="venderconfirmorders" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Confirmed Orders</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="vendercalledorder-tab" data-bs-toggle="tab" href="#vendercalledorder" role="tab" aria-controls="vendercalledorder" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Cencelled Orders</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderwaitingforpickup-tab" data-bs-toggle="tab" href="#venderwaitingforpickup" role="tab" aria-controls="venderwaitingforpickup" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Waiting For Picukup</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderoutfordelivery-tab" data-bs-toggle="tab" href="#venderoutfordelivery" role="tab" aria-controls="venderoutfordelivery" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Out Of Delivery</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderdeliveredorders-tab" data-bs-toggle="tab" href="#venderdeliveredorders" role="tab" aria-controls="venderdeliveredorders" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Delivered Orders</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="address-tab" data-bs-toggle="tab" href="#address" role="tab" aria-controls="address" aria-selected="true"><i class="fi-rs-marker mr-10"></i>My Address</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="<?php echo base_url("website/venderlogoutfood"); ?>"><i class="fi-rs-sign-out mr-10"></i>Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="tab-content account dashboard-content pl-50">
                                    <div class="tab-pane fade <?php echo $_SESSION['page-redirectdashboardsection'] ?>" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="mb-0">Hello <?php echo $venderlogindata['restaurantDetails']['ownerName']; ?></h3>
                                                <h4 class="mb-0" style="color:#14d114;"><?php echo $venderlogindata['restaurantDetails']['restaurantName']; ?></h4>
                                                <p><?php echo $venderlogindata['restaurantDetails']['businessEmail']; ?></p>
                                                <p><?php echo $venderlogindata['restaurantDetails']['businessPhoneNumber']; ?></p>
                                                <p>VENDER ID - #<?php echo $venderlogindata['restaurantDetails']['_id']; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!------------------------------------------------------- ADD PRODUCT ------------------------------------------------------->
                                    <div class="tab-pane fade <?php echo $_SESSION['page-redirectaddfoodsection'] ?>" id="addproduct" role="tabpanel" aria-labelledby="addproduct-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Add Food</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <form action="<?php echo base_url("website/venderproductaddfood"); ?>" method="POST" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="form-group col-md-4">
                                                            <label>Product Name <span class="required">*</span></label>
                                                            <input required="" class="form-control" name="productname" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Main Category <span class="required">*</span></label>
                                                            <select required="" class="form-control" name="maincategory" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                <option value="" disabled selected>Select Category</option>
                                                                <?php
                                                                $selectedVendorType = $venderlogindata['vendorDetails']['vendorType'];
                                                                if (!empty($category)) {
                                                                    foreach ($category as $key => $value) {
                                                                        if ($value['vendorType'] === $selectedVendorType) { ?>
                                                                            <option value="<?php echo $value['_id']; ?>">
                                                                                <?php echo $value['categoryName']; ?>
                                                                            </option>
                                                                <?php }
                                                                    }
                                                                } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Food Category <span class="required">*</span></label>
                                                            <select class=" form-control categoryId" required name="categoryId" style="height:59px;">
                                                                <option value="" disabled selected>Select Category</option>
                                                                <?php foreach ($venderaddcategorylist as $value) { ?>
                                                                    <option value="<?php echo $value['_id']; ?>"><?php echo $value['categoryName']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <input type="hidden" class="form-control restaurantId" value="<?php echo $venderlogindata['restaurantDetails']['_id']; ?>" />
                                                            <input type="hidden" class="form-control categoryname" name="categoryname" value="" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Food Subcategory</label>
                                                            <select class="subcategoryname form-control" name="subcategory" style="height:66px;">
                                                                <option value="">Select Subcategory</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Description <span class="required">*</span></label>
                                                            <input class="form-control" name="description" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>CGST <span class="required">*</span></label>
                                                            <input required="" class="form-control" name="cgst" type="number" />
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>SGST <span class="required">*</span></label>
                                                            <input required="" class="form-control" name="sgst" type="number" />
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Add A Tag <span class="required">*</span></label>
                                                            <select required class="form-control" name="tag">
                                                                <option value="" disabled>Select Tag</option>
                                                                <?php foreach ($taglist as $value) { ?>
                                                                    <option value="<?php echo $value['tag']; ?>"><?php echo $value['tag']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Add Product Symbol <span class="required">*</span></label>
                                                            <select required class="form-control" name="symbol">
                                                                <option value="" disabled>Select Symbol</option>
                                                                <?php foreach ($symbollist as $value) { ?>
                                                                    <option value="<?php echo $value['symbol']; ?>"><?php echo $value['symbol']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <!-- <div class="form-group col-md-3">
                                                            <label>Offer (%)<span class="required">*</span></label>
                                                            <input required="" class="form-control" name="offers" type="number" />
                                                        </div> -->

                                                        <div id="link" style="background-color:#fff;padding:18px;">
                                                            <div class="row">
                                                                <!--<div class="col-md-3">-->
                                                                <!--    <label style="margin-bottom: 0;">Attributes <span style="color:red"></span></label>-->
                                                                <!--    <input class="form-control" name="attribute[]" type="text" style="border-color:#dbdcdc;" required />-->
                                                                <!--</div>-->
                                                                <div class="col-md-3">
                                                                    <label style="margin-bottom: 0;">Quantity<span style="color:red"></span></label>
                                                                    <select required class="form-control" name="attribute[]">
                                                                        <option value="" disabled>Select Quantity</option>
                                                                        <option value="Half">Half</option>
                                                                        <option value="Full">Full</option>
                                                                        <option value="Quarter">Quarter</option>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label style="margin-bottom: 0;">User Rate<span style="color:red"></span></label>
                                                                    <input class="form-control" name="amount[]" type="number" placeholder="In rupees" style="border-color:#dbdcdc;" />
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label style="margin-bottom: 0;">Restaurant Rate<span style="color:red"></span></label>
                                                                    <input class="form-control" name="resamount[]" type="number" placeholder="In rupees" style="border-color:#dbdcdc;" />
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label style="margin-bottom: 0;">Packaging Charge<span style="color:red"></span></label>
                                                                    <input class="form-control" name="packingcharge[]" type="number" placeholder="In rupees" style="border-color:#dbdcdc;" />
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <br>
                                                                    <button class="btn btn-sm btn-success addrowlink" type="button">Add</button>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="form-group col-md-3">
                                                            <label>Product Image <span class="required"></span></label>
                                                            <input class="form-control" name="images" type="file" />
                                                        </div>
                                                         <div class="form-group col-md-3">
                                                            <label>Recommended?<span class="required"></span></label>
                                                            <input name="recommended" type="checkbox" style="height:30px;">
                                                        </div>
                                                        <input class="form-control" value="<?php echo $venderlogindata['groceryShopDetails']['_id']; ?>" name="shopid" type="hidden" />
                                                        <input class="form-control" value="<?php echo $venderlogindata['vendorDetails']['_id']; ?>" name="ownerid" type="hidden" />
                                                        <input class="form-control" name="quantitiesAndThePrices" type="hidden" />
                                                        <input type="hidden" class="form-control" name="vendortype" value="<?php echo $venderlogindata['vendorDetails']['vendorType']; ?>" />
                                                        <input type="hidden" class="form-control" name="restaurantid" value="<?php echo $venderlogindata['restaurantDetails']['_id']; ?>" />
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-lg font-weight-bold" value="Submit">Save Change</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="mb-0">Your Orders</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Order</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Total</th>
                                                                <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>#1357</td>
                                                                <td>March 45, 2020</td>
                                                                <td>Processing</td>
                                                                <td>₹ 125.00 for 2 item</td>
                                                                <td><a href="#" class="btn-small d-block">View</a></td>
                                                            </tr>
                                                            <tr>
                                                                <td>#2468</td>
                                                                <td>June 29, 2020</td>
                                                                <td>Completed</td>
                                                                <td>₹ 364.00 for 5 item</td>
                                                                <td><a href="#" class="btn-small d-block">View</a></td>
                                                            </tr>
                                                            <tr>
                                                                <td>#2366</td>
                                                                <td>August 02, 2020</td>
                                                                <td>Completed</td>
                                                                <td> 280.00 for 3 item</td>
                                                                <td><a href="#" class="btn-small d-block">View</a></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="track-orders" role="tabpanel" aria-labelledby="track-orders-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="mb-0">Orders tracking</h3>
                                            </div>
                                            <div class="card-body contact-from-area">
                                                <p>To track your order please enter your OrderID in the box below and press "Track" button. This was given to you on your receipt and in the confirmation email you should have received.</p>
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <form class="contact-form-style mt-30 mb-50" action="#" method="post">
                                                            <div class="input-style mb-20">
                                                                <label>Order ID</label>
                                                                <input name="order-id" placeholder="Found in your order confirmation email" type="text" />
                                                            </div>
                                                            <div class="input-style mb-20">
                                                                <label>Billing email</label>
                                                                <input name="billing-email" placeholder="Email you used during checkout" type="email" />
                                                            </div>
                                                            <button class="submit submit-auto-width" type="submit">Track</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="address" role="tabpanel" aria-labelledby="address-tab">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card mb-3 mb-lg-0">
                                                    <div class="card-header">
                                                        <h3 class="mb-0">Billing Address</h3>
                                                    </div>
                                                    <div class="card-body">
                                                        <address>
                                                            3522 Interstate<br />
                                                            75 Business Spur,<br />
                                                            Sault Ste. <br />Marie, MI 49783
                                                        </address>
                                                        <p>New York</p>
                                                        <a href="#" class="btn-small">Edit</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">Shipping Address</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <address>
                                                            4299 Express Lane<br />
                                                            Sarasota, <br />FL 34249 USA <br />Phone: 1.941.227.4444
                                                        </address>
                                                        <p>Sarasota</p>
                                                        <a href="#" class="btn-small">Edit</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--------------------------------------------- OUT OF DILIVERY --------------------------------------------------------->
                                    <div class="tab-pane fade" id="venderoutfordelivery" role="tabpanel" aria-labelledby="venderoutfordelivery-tab">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Out For Delivery</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="#">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span> 52.85</span>
                                                                <span class="old-price"> 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price">₹ 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />
                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span> 52.85</span>
                                                                <span class="old-price"> 55.8</span>
                                                            </div>
                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />
                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price">₹ 55.8</span>
                                                            </div>
                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!------------------------------------------------------------- DELIVERED ORDERS ------------------------------------------------------------------------------->
                                    <div class="tab-pane fade" id="venderdeliveredorders" role="tabpanel" aria-labelledby="venderdeliveredorders-tab">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Delivered Orders</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price">₹ 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span> 52.85</span>
                                                                <span class="old-price">₹ 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price"> 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo base_url('website/shopproductgrocery') ?>">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="<?php echo base_url('website/vendershop') ?>">Product</a>
                                                        </div>
                                                        <h2><a href="<?php echo base_url('#') ?>">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price">₹ 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#5858d6;">+91 88559859565</h2>
                                                        <h2 style="color:#ff6600;">Estimated Delivery Time : 30 minutes</h2>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-------------------------------------------------------------WAITING FOR PICUKUP------------------------------------------------------------------------------->

                                    <div class="tab-pane fade" id="venderwaitingforpickup" role="tabpanel" aria-labelledby="venderwaitingforpickup-tab">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Waiting For Picukup</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="#">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="#">Product</a>
                                                        </div>
                                                        <h2><a href="#">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span> 52.85</span>
                                                                <span class="old-price"> 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Diliver To : Rakesh kumar</a></h2>
                                                        <h2 style="color:#ff6600;">+91 9559859565</h2>
                                                        <h2>Diliverey Partner : Shivam Kumar</a></h2>
                                                        <h2 style="color:#ff6600;">+91 88559859565</h2>
                                                        <div class="product-card-bottom">
                                                            <div class="add-cart">
                                                                <a class="add" href="#" style="background-color:#ff6600; color:white;">Cencel</a>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!------------------------------------------------------------- VENDER CANCELLD ORDERS ------------------------------------------------------------------------------->

                                    <div class="tab-pane fade" id="vendercalledorder" role="tabpanel" aria-labelledby="vendercalledorder-tab">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Cencelled Orders</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="search-bar mb-3">
                                                    <input type="text" id="productSearchcencelorders" class="form-control" placeholder="Search for products..." style="border-color:#dbdcdc;">
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="col-lg-3 col-md-6 product-namesss">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="#">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="#">Product</a>
                                                        </div>
                                                        <h2 class="product-itemsss"><a href="#">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price">₹ 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Accepted On : 9:00 AM</a></h2>
                                                        <h2>Address : Ratu Road Ranchi</a></h2>
                                                        <h2>Deliver To : Someone</a></h2>
                                                        <h2 style="color:#ff6600;">Reason : Delay in Delivery</a></h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!------------------------------------------------------------- CONFIRMED ORDERS ------------------------------------------------------------------------------->

                                    <div class="tab-pane fade" id="venderconfirmorders" role="tabpanel" aria-labelledby="venderconfirmorders-tab">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Confirmed Orders</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="search-bar mb-3">
                                                    <input type="text" id="productSearchconfirmorders" class="form-control" placeholder="Search for products..." style="border-color:#dbdcdc;">
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="col-lg-3 col-md-6 product-itemss">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="#">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="#">Product</a>
                                                        </div>
                                                        <h2 class="product-namess"><a href="#">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span> 52.85</span>
                                                                <span class="old-price"> 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Accepted On : 9:00 AM</a></h2>
                                                        <h2>Address : Ratu Road Ranchi</a></h2>
                                                        <h2>Deliver To : Someone</a></h2>
                                                        <div class="product-card-bottom">
                                                            <div class="add-cart">
                                                                <a class="add" href="#" style="background-color:#ff6600; color:white;">Cencel </a>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                    <!------------------------------------------------------------- PENDING ORDERS ------------------------------------------------------------------------------->
                                    <div class="tab-pane fade" id="venderpendingorders" role="tabpanel" aria-labelledby="venderpendingorders-tab">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Pending Orders</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="search-bar mb-3">
                                                    <input type="text" id="productSearchpendingorders" class="form-control" placeholder="Search for products..." style="border-color:#dbdcdc;">
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="col-lg-3 col-md-6 product-items">
                                                <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="#">
                                                                <img class="default-img" src="<?php echo file_url('assets/imgs/shop/product-2-1.jpg') ?>" alt="" />

                                                            </a>
                                                        </div>
                                                        <div class="product-badges product-badges-position product-badges-mrg">
                                                            <span class="sale" style="background-color:#14d114;">Sale</span>
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <a href="#">Product</a>
                                                        </div>
                                                        <h2 class="product-names"><a href="#">All Natural Italian-Style Chicken Meatballs</a></h2>
                                                        <div class="product-rate-cover">
                                                        </div>

                                                        <div class="product-card-bottom">
                                                            <div class="product-price">
                                                                <span>₹ 52.85</span>
                                                                <span class="old-price"> 55.8</span>
                                                            </div>

                                                        </div>
                                                        <h2>Order ID : FGHFGH5778768</a></h2>
                                                        <h2>Order On : 9:00 AM</a></h2>
                                                        <h2>Address : Ranchi</a></h2>
                                                        <div class="product-card-bottom">
                                                            <div class="add-cart">
                                                                <a class="add" href="#" style="background-color:#14d114; color:white;">Accept</a>
                                                            </div>
                                                            <div class="add-cart">
                                                                <a class="add" href="#" style="background-color:#ff6600; color:white;">Reject </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!------------------------ FOOD CATEGORY ---------------->
                                    <div class="tab-pane fade <?php echo $_SESSION['page-redirectaddcategorysection'] ?>" id="addcategory" role="tabpanel" aria-labelledby="addcategory-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Add Food Category</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <form action="<?php echo base_url('website/foodvenderaddcategory') ?>" method="post">
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label>Category Name <span class="required">*</span></label>
                                                            <input type="text" class="form-control" name="categoryname" placeholder="Enter Category Name" required />
                                                        </div>

                                                        <input type="hidden" class="form-control" name="restaurantid" value="<?php echo $venderlogindata['restaurantDetails']['_id']; ?>" />

                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold" value="Submit">Save Category</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                    <!------------------------ CATEGORY LIST ---------------->
                                    <div class="tab-pane fade <?php echo $_SESSION['page-redirectcategorylistsection'] ?>" id="categorylist" role="tabpanel" aria-labelledby="categorylist-tab">

                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Category List</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Category Name</th>
                                                            <th scope="col">Edit</th>
                                                            <th scope="col">Delete</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (!empty($venderaddcategorylist)) {
                                                            $i = 0;
                                                            foreach ($venderaddcategorylist as $value) {
                                                                $i++; ?>
                                                                <tr>
                                                                    <td><?php echo $i; ?></td>
                                                                    <td><?php echo $value['categoryName']; ?></td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-sm btn-success updatecategory" data-toggle="modal" data-target="#exampleModal"
                                                                            data-catid="<?= $value['_id']; ?>"
                                                                            data-name="<?= $value['categoryName']; ?>">
                                                                            Edit</i>
                                                                        </button>


                                                                    </td>
                                                                    <td><a href="<?php echo base_url('website/venderfoodcategorylistdelete?catid=' . $value['_id']); ?>" style="background-color:#dd3040; color:white; padding:7px;border-radius:7px;"> Delete</a></td>

                                                                </tr>
                                                        <?php }
                                                        } ?>
                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>
                                    </div>
                                    <!------------------------ FOOD ADD SUBCATEGORY ---------------->
                                    <div class="tab-pane fade <?php echo $_SESSION['page-redirectaddsubcategorysection'] ?>" id="addsubcategory" role="tabpanel" aria-labelledby="addsubcategory-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Add Food Subcategory</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <form action="<?php echo base_url('website/foodvenderaddsubcategory') ?>" method="post">
                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <label>Category Name <span class="required">*</span></label>
                                                            <select required class="form-control" name="catid" style="height:59px;">
                                                                <option value="" disabled>Select Category</option>
                                                                <?php foreach ($venderaddcategorylist as $value) { ?>
                                                                    <option value="<?php echo $value['_id']; ?>"><?php echo $value['categoryName']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Subcategory Name <span class="required">*</span></label>
                                                            <input type="text" class="form-control " name="subcategoryname" placeholder="Enter SubCategory Name" required />
                                                        </div>
                                                        <input type="hidden" class="form-control " name="restaurantid" value="<?php echo $venderlogindata['restaurantDetails']['_id']; ?>" />
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold " value="Submit">Save SubCategory</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!------------------------ SUBCATEGORY LIST ---------------->
                                    <div class="tab-pane fade <?php echo $_SESSION['page-redirectsubcategorylistsection'] ?>" id="subcategorylist" role="tabpanel" aria-labelledby="subcategorylist-tab">

                                        <div class="card">
                                            <div class="card-header">
                                                <h5>SubCategory List</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Category Name</th>
                                                            <th scope="col">Subcategory Name</th>
                                                            <th scope="col">Edit</th>
                                                            <th scope="col">Delete</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (!empty($venderaddsubcategorylist)) {
                                                            $i = 0;
                                                            foreach ($venderaddsubcategorylist as $value) {
                                                                $i++; ?>
                                                                <tr>
                                                                    <td><?php echo $i; ?></td>
                                                                    <td><?php echo $value['categoryId']['categoryName']; ?></td>
                                                                    <td><?php echo $value['subcategoryName']; ?></td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-sm btn-success updatesubcategory" data-toggle="modal" data-target="#exampleModal1"
                                                                            data-catid="<?= $value['_id']; ?>"
                                                                            data-categoryname="<?= $value['categoryId']['categoryName']; ?>"
                                                                            data-subcategoryname="<?= $value['subcategoryName']; ?>"
                                                                            data-subcategoryid="<?= $value['_id']; ?>">
                                                                            Edit</i>
                                                                        </button>
                                                                    </td>

                                                                    <td><a href="<?php echo base_url('website/venderfoodsubcategorylistdelete?catsubid=' . $value['_id']); ?>" style="background-color:#dd3040; color:white; padding:7px;border-radius:7px;"> Delete</a></td>

                                                                </tr>
                                                        <?php }
                                                        } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!--------------- PRODUCT LIST---------------------------------------------->
                                    <div class="tab-pane fade  <?php echo $_SESSION['page-redirectproductlistsection'] ?>" id="venderproductlist" role="tabpanel" aria-labelledby="venderproductlist-tab">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Product List</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                               
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                    <button type="button" class="btn btn=sm btn-success messageshow">Save Data</button>
                                                </div>
                                            <div class="col-lg-6">
                                                <div class="search-bar mb-3">
                                                    <input type="text" id="productSearch" class="form-control" placeholder="Search for products..." style="border-color:#dbdcdc;">
                                                </div>
                                            </div>
                                            
                                            <hr>
                                            
                                           <article class="itemlist" id="yourDivId" >
                                                <div class="row align-items-center" style="background-color:#dbf9db;">
                                                     <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">#</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <a class="itemside" href="#">
                                                            <div class="info">
                                                                <span class="mb-0" style="font-size: 11px;font-weight: 900; color:#7E7E7E;">Item name</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                     
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Packing Charge</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Type</span></div>
                                                    </div>
                                                    <div class="col-lg-2 col-sm-2 col-4 col-date">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Qty</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Main Category</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Category</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Sub Category</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Recommend</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Product Image</span></div>
                                                    </div>
                                                    <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                        <div class="info"><span class="mb-0" style="font-size: 11px;font-weight: 900;">Action</span></div>
                                                    </div>
                                                </div>
                                                <hr>
                                            </article>
                                        <?php if (!empty($productfoodlist)) { $i=0;
                                            foreach ($productfoodlist as $value) { $i++;
                                                ?>
                                                      <article class="itemlist" style="font-size: 11px;font-weight: 900;">
                                                    <div class="row align-items-center">
                                                         <div class="col-lg-1 col-sm-1 col-1">
                                                            <span class="mb-0"><?= $i; ?></span>
                                                        </div>
                                                        
                                                        <div class="col-lg-1 col-sm-1 col-1 col-name">
                                                            <a class="itemside" href="#">
                                                                
                                                                <div class="info">
                                                                    <span class="mb-0"><?= $value['name']; ?></span>
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="col-lg-1 col-sm-1 col-1 col-price">     <div class="info"> <select name="packingcharge"  class=" packingcharge" style="background: transparent;border: 1px solid #dbd3d3;box-shadow: none;font-size: 16px;height: 30px;width: 80px;color: #7E7E7E;" data-productid="<?php echo $value['_id'];?>"  >
                                                        <option value="">Select Option</option>
                                                        <option value="Free Packing" <?php if(!empty($value['packingcharge'])){ if($value['packingcharge']=='Free Packing'){ echo "selected='selected'"; } }?>>Free Packing</option>
                                                        <option value="Container"  <?php if(!empty($value['packingcharge'])){ if($value['packingcharge']=='Container'){ echo "selected='selected'"; } }?>>Container</option>
                                                    </select></div></div>
                                                        <div class="col-lg-1 col-sm-1 col-1 col-price"><div class="info"><span class="mb-0"><?php if($value['symbol']=='Veg'){ echo '<span class="font-weight-bold text-success">'.$value['symbol'].'</span>'; }else if($value['symbol']=='Non-Veg'){ echo '<span class="font-weight-bold text-danger">'.$value['symbol'].'</span>'; }else if($value['symbol']=='Egg'){ echo '<span class="font-weight-bold text-warning">'.$value['symbol'].'</span>'; }else{ echo '<span class="font-weight-bold text-warning">No Data</span>'; } ?> </span></div></div>
                                                        <!-- <div class="col-lg-1 col-sm-1 col-1 col-status">
                                                            <span class="badge rounded-pill alert-warning">Type</span>
                                                        </div> -->
                                                        <div class="col-lg-2 col-sm-2 col-4 col-date">
                                                            <div class="info"><?php
                                                            if(!empty($value['quantitiesAndThePrices'])){
                                                               foreach ($value['quantitiesAndThePrices'] as $key => $qty) {
                                                                  ?>
                                                                    <p  ><?php echo $qty['qty']?></p>
                                                                    <input type="text" name="amount[]" style="border-radius: 0px;background: transparent;border: 1px solid #dbd3d3;box-shadow: none;font-size: 16px;height: 30px;width:40%;color: #7E7E7E;" text:left;" class="amount" data-productid="<?php echo $value['_id'];?>" data-qty="<?php echo $qty['qty'];?>" value="<?php if(!empty($qty['amount'])) echo $qty['amount'] ? $qty['amount']:0; else echo 0; ?>"/>
                                                                  
                                                                    <input type="text" name="resamount[]" style="border-radius: 0px;background: transparent;border: 1px solid #dbd3d3;box-shadow: none;text-align:left;font-size: 16px;height: 30px;width:40%;color: #7E7E7E;" class="resamount" data-qty="<?php echo $qty['qty'];?>" data-productid="<?php echo $value['_id'];?>" value="<?php if(!empty($qty['resamount'])) echo $qty['resamount'] ? $qty['resamount']:0; else echo 0; ?>"/>
                                                                    <p></p>
                                                                  <?php
                                                               }

                                                            }
                                                    ?></div>
                                                        </div>
                                                        <div class="col-lg-1 col-sm-1 col-1 col-price"><div class="info">  <?php
                                                    if (!empty($value['maincategory']['categoryName'])) { ?>
                                                        <span class="m-0" ><?php echo $value['maincategory']['categoryName']; ?></span>
                                                    <?php } else { ?>
                                                        <p></p>
                                                    <?php } ?></div></div>
                                                        <div class="col-lg-1 col-sm-1 col-1 col-price"><div class="info"><?php
                                                        if (!empty($value['foodcategory']['categoryName'])) { ?>
                                                            <span class="m-0" ><?php echo $value['foodcategory']['categoryName']; ?></span>
                                                        <?php } else { ?>
                                                            <p></p>
                                                        <?php } ?></div></div>
                                                        <div class="col-lg-1 col-sm-1 col-1 col-price"><div class="info">   <?php
                                                        if (!empty($value['foodsubCategory']['subcategoryName'])) { ?>
                                                            <span class="m-0" ><?php echo $value['foodsubCategory']['subcategoryName']; ?></span>
                                                        <?php } else { ?>
                                                            <p>-</p>
                                                        <?php } ?></div></div>
                                                        <div class="col-lg-1 col-sm-1 col-1 col-price">
                                                            <div class="info">
                                                                <?php if (!empty($value['recommended'])) { 
                                                                    if ($value['recommended'] == "on") { ?>
                                                                        <div class="col col-check flex-grow-0 d-flex justify-content-center align-items-center">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="checkbox" checked value="" onclick="window.location.href='<?php echo base_url('website/foodactive?productid_id=' . $value['_id'] . '&restaurant_id=' . $value['restaurantId']['_id']); ?>'" />
                                                                            </div>
                                                                        </div>
                                                                    <?php } else { ?>
                                                                        <div class="col col-check flex-grow-0 d-flex justify-content-center align-items-center">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="checkbox" value="" onclick="window.location.href='<?php echo base_url('website/fooddeactive?productid_id=' . $value['_id'] . '&restaurant_id=' . $value['restaurantId']['_id']); ?>'" />
                                                                            </div>
                                                                        </div>
                                                                    <?php } 
                                                                } else { ?>
                                                                    <div class="col col-check flex-grow-0 d-flex justify-content-center align-items-center">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox" value="" onclick="window.location.href='<?php echo base_url('website/fooddeactive?productid_id=' . $value['_id'] . '&restaurant_id=' . $value['restaurantId']['_id']); ?>'" />
                                                                        </div>
                                                                    </div>
                                                                <?php } ?>
                                                            </div>
                                                        </div>


                                                        <div class="col-lg-1 col-sm-1 col-1 col-price"><div class="info">    
                                                        <?php
                                                    if (!empty($value['displayImages'][0])) { ?>
                                                     
                                                        <img src="<?php echo 'https://Sinfokartapp.brightcodeapp.com/'  . $value['displayImages'][0]; ?>" width="100" height="100">
                                                        <span class="text-danger text-bold imagedelete" data-productid="<?php echo $value['_id'];?>" data-restaurantid="<?= $value['restaurantId']['_id']; ?>"  style="font-size:14px;"><a><i class="fa fa-trash"></i> Delete</a></span>
                                                    <?php } else { ?>
                                                        <span class=" text-bold" style="font-size:11px;">No Image</span>
                                                    <?php }
                                                    ?>
                                                   </div></div>
                                                   <div class="col-lg-1 col-sm-1 col-1 col-action text-end">
                                    <a href="#" class="btn btn-sm " style="font-size: 6px;border-radius:0px;"> <i class="material-icons md-edit"></i> Edit </a>
                                    <a href="#" class="btn btn-sm font-sm ml-1" style="background-color:red;font-size: 6px;border-radius:0px;"> <i class="material-icons md-delete_forever"></i> Delete </a>
                                </div>
                                                    </div>
                                                    <hr>
                                        </article>
                                                
                                     
                                                <?php
                                            }

                                        }?>








                                            <!-- <?php if (!empty($productfoodlist)) {
                                                $i = 0;
                                                foreach ($productfoodlist as $value) {
                                                    $i++; ?>
                                                    <div class="col-lg-3 col-md-6 product-item">
                                                        <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                            <div class="product-img-action-wrap">
                                                                <div class="product-img product-img-zoom">
                                                                    <a href="#">
                                                                        <?php
                                                                        if (!empty($value['displayImages'][0])) { ?>
                                                                            <img class="default-img" src="<?php echo 'https://Sinfokartapp.brightcodeapp.com/' . $value['displayImages'][0]; ?>" alt="" style="padding-top:15px" />
                                                                        <?php } else { ?>

                                                                             <img class="default-img" src="<?php echo base_url('assets/imgs/foodbanner/whiteimage.jpg')?>" alt="" style="padding-top:15px" />
                                                                        <?php } ?>


                                                                    </a>
                                                                </div>
                                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                                    <span class="sale" style="background-color:#14d114;"><?php echo $value['tags']; ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="product-content-wrap">
                                                                <div class="product-category">
                                                                    <a href="#"><?php echo $value['symbol']; ?></a>
                                                                </div>
                                                                <h2 class="product-name"><?php echo $value['maincategory']['categoryName']; ?></h2>
                                                                <h2 class="product-name"><?php echo $value['foodcategory']['categoryName']; ?></h2>
                                                                <h2><?php echo $value['name']; ?></h2>
                                                                <div class="product-rate-cover"></div>
                                                                <div class="product-card-bottom" style="margin-top:-10px;">
                                                                    <div class="product-price">
                                                                        <span>₹ <?php echo $value['quantitiesAndThePrices'][0]['amount']; ?></span>
                                                                    </div>
                                                                </div>
                                                                <h2><?php echo $value['description']; ?></h2>
                                                                <div class="product-card-bottom">
                                                                    <div class="add-cart">

                                                                        <button type="button" class="btn btn-sm btn-success edit" data-toggle="modal" data-target="#exampleModal2"
                                                                            data-productid="<?= $value['_id']; ?>"
                                                                            data-name="<?= $value['name']; ?>"
                                                                            data-category="<?= $value['category']; ?>"
                                                                            data-subcategory="<?= $value['subCategory']; ?>"
                                                                            data-shopid="<?= $value['shopId']; ?>"
                                                                            data-symbol="<?= $value['symbol']; ?>"
                                                                            data-description="<?= $value['description']; ?>"
                                                                            data-sgst="<?= $value['SGST']; ?>"
                                                                            data-cgst="<?= $value['CGST']; ?>"
                                                                            data-tags="<?= $value['tags'][0]; ?>"
                                                                            data-image="<?= $value['displayImages'][0]; ?>"
                                                                            data-restid="<?php echo $venderlogindata['restaurantDetails']['_id']; ?>"
                                                                            data-attributes="<?= htmlspecialchars(json_encode($value['quantitiesAndThePrices']), ENT_QUOTES, 'UTF-8'); ?>">
                                                                            Edit</i>
                                                                        </button></script>
                                                                    </div>
                                                                    <div class="add-cart">
                                                                        <a class="add" href="<?php echo base_url('website/venderproductlistdeletefood?productid=' . $value['_id']) ?>" style="background-color:#ff6600; color:white;">Delete</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php }
                                            } ?> -->
                                        </div>
                                    </div>
                                    <!-- JavaScript for Filtering -->
                                    <script>
                                        document.getElementById('productSearch').addEventListener('keyup', function() {
                                            const searchQuery = this.value.toLowerCase();
                                            const products = document.querySelectorAll('.product-item');

                                            products.forEach(function(product) {
                                                const productName = product.querySelector('.product-name').innerText.toLowerCase();
                                                if (productName.includes(searchQuery)) {
                                                    product.style.display = '';
                                                } else {
                                                    product.style.display = 'none';
                                                }
                                            });
                                        });
                                        document.getElementById('productSearchpendingorders').addEventListener('keyup', function() {
                                            const searchQuery = this.value.toLowerCase();
                                            const products = document.querySelectorAll('.product-items');

                                            products.forEach(function(product) {
                                                const productName = product.querySelector('.product-names').innerText.toLowerCase();
                                                if (productName.includes(searchQuery)) {
                                                    product.style.display = '';
                                                } else {
                                                    product.style.display = 'none';
                                                }
                                            });
                                        });
                                        document.getElementById('productSearchconfirmorders').addEventListener('keyup', function() {
                                            const searchQuery = this.value.toLowerCase();
                                            const products = document.querySelectorAll('.product-itemss');

                                            products.forEach(function(product) {
                                                const productName = product.querySelector('.product-namess').innerText.toLowerCase();
                                                if (productName.includes(searchQuery)) {
                                                    product.style.display = '';
                                                } else {
                                                    product.style.display = 'none';
                                                }
                                            });
                                        });
                                        document.getElementById('productSearchcencelorders').addEventListener('keyup', function() {
                                            const searchQuery = this.value.toLowerCase();
                                            const products = document.querySelectorAll('.product-itemsss');

                                            products.forEach(function(product) {
                                                const productName = product.querySelector('.product-namesss').innerText.toLowerCase();
                                                if (productName.includes(searchQuery)) {
                                                    product.style.display = '';
                                                } else {
                                                    product.style.display = 'none';
                                                }
                                            });
                                        });
                                    </script>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    </main>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Food Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo base_url('website/venderfoodcategoryupdate'); ?>" method="POST">
                        <div class="row">
                            <div class="col-lg-12">
                                <label>Category Name </label>
                                <!--<select required class="form-control" name="categoryname">-->
                                <!--    <option value="" disabled>Select Category</option>-->
                                <!--    <?php foreach ($venderaddcategorylist as $value) { ?>-->
                                <!--        <option value="<?php echo $value['categoryName']; ?>"><?php echo $value['categoryName']; ?></option>-->
                                <!--    <?php } ?>-->
                                <!--</select>-->
                               <input type="text" class="categoryname" name="categoryname">
                            </div>
                            <div class="col-lg-12">
                                <input type="hidden" class="catid" name="catid">
                            </div>
                            <div class="col-lg-4"></div>
                            <div class="col-lg-4"><br>
                                <button type="submit" class="form-control" style="background-color:#2ab52a; color:white; ">Submit</button>
                            </div>
                            <div class="col-lg-4"></div>

                            <br>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Food Subcategory</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo base_url('website/venderfoodsubcategoryupdate'); ?>" method="POST">
                        <div class="row">

                            <div class="col-lg-12">
                                <label>Category Name</label>
                                <select required class="form-control category-select" name="category">
                                    <option value="" disabled selected>Select Category</option>
                                    <?php foreach ($venderaddcategorylist as $value) { ?>
                                        <option value="<?php echo $value['_id']; ?>"><?php echo $value['categoryName']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-lg-12">
                                <label>Subcategory Name </label>
                                <input type="text" class="subcategoryname" name="subcategoryname">
                            </div>

                            <div class="col-lg-12">
                                <input type="hidden" class="catid" name="catid">

                            </div>
                            <div class="col-lg-4"></div>
                            <div class="col-lg-4"><br>
                                <button type="submit" class="form-control" style="background-color:#2ab52a; color:white; ">Submit</button>
                            </div>
                            <div class="col-lg-4"></div>

                            <br>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- product list edit modal -->
    <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Product List</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo base_url('website/venderfoodproductlistupdate'); ?>" method="POST">
                        <div class="row">
                            <div class="col-lg-4">
                                <label>Product Name </label>
                                <input type="text" class="name" name="name">
                            </div>

                            <div class="col-lg-4">
                                <label>Maincategory Name</label>
                                <select required="" class="form-control" name="maincategory" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                    <option value="" disabled>Main Category</option>
                                    <?php
                                    $selectedVendorType = $venderlogindata['vendorDetails']['vendorType'];
                                    if (!empty($category)) {
                                        foreach ($category as $key => $value) {
                                            if ($value['vendorType'] === $selectedVendorType) { ?>
                                                <option value="<?php echo $value['_id']; ?>">
                                                    <?php echo $value['categoryName']; ?>
                                                </option>
                                    <?php }
                                        }
                                    } ?>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <label>Food Category <span class="required">*</span></label>
                                <select class=" form-control categoryId" required name="categoryId" style="height:59px;">
                                    <option value="" disabled>Select Category</option>
                                    <?php foreach ($venderaddcategorylist as $value) { ?>
                                        <option value="<?php echo $value['_id']; ?>"><?php echo $value['categoryName']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <label>Food Subcategory</label>
                                <select class="subcategoryname form-control" name="subcategory" style="height:66px;">
                                    <option value="" disabled>Select Subcategory</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <label>Description </label>
                                <input type="text" class="description" name="description">
                            </div>
                            <div class="col-lg-4">
                                <label>SGST</label>
                                <input type="number" class="sgst" name="sgst">
                            </div>
                            <div class="col-lg-4">
                                <label>CGST</label>
                                <input type="number" class="cgst" name="cgst">
                            </div>
                            <div class="col-lg-4">
                                <label>Tag </label>
                                <select required class="form-control" name="tags">
                                    <option value="" disabled>Select Tag</option>
                                    <?php foreach ($taglist as $value) { ?>
                                        <option value="<?php echo $value['tag']; ?>"><?php echo $value['tag']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <label>Product Symbol <span class="required">*</span></label>
                                <select required class="form-control" name="symbol">
                                    <option value="" disabled>Select Symbol</option>
                                    <?php foreach ($symbollist as $value) { ?>
                                        <option value="<?php echo $value['symbol']; ?>"><?php echo $value['symbol']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <label>Image </label>
                                <input type="file" name="images" class="form-control img">
                                <img src="" id="img" height="100px" width="100px" class="mt-1 mb-1 img-fluid">
                            </div>
                            <input type="hidden" class="productid" name="productid">
                            <input type="hidden" class="restid" name="restid">
                            
                            <div class="col-lg-12">
                                <div class="dynamic-attributes">

                                </div>
                            </div>


                            <div class="col-lg-4"></div>
                            <div class="col-lg-4"><br>
                                <button type="submit" class="form-control" style="background-color:#2ab52a; color:white; ">Submit</button>
                            </div>
                            <div class="col-lg-4"></div>

                            <br>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>


    <?php include 'footer.php'; ?>
    <?php include 'footerlink.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('body').on('click', '.addrow', function() {

                html = '<div id="mm"><hr style="hight:2px;color:#a8c9ed;"> <div class="row">';
                html += '<div class="col-md-5">';
                html += '<label style="margin-bottom: 0;">Duration<span style="color:red">*</span></label>';
                html += '<input type="text" class="form-control" name="duration[]"  placeholder="Enter Duration">';
                html += '</div>';
                html += '<div class="col-md-5">';
                html += '<label style="margin-bottom: 0;">Quantity<span style="color:red"></span></label>';
                html += '<input type="number" class="form-control" name="quantity[]" placeholder="Enter Quantity">';
                html += '</div>';
                html += '<div class="col-md-1">';
                html += '<br>';
                html += '<button class="btn btn-sm btn-danger deleterow" type="button">Delete</button>';
                html += '</div>';
                html += ' </div>';
                html += ' <div class="row">';
                html += ' <div class="col-md-10">';
                html += '<label style="margin-bottom: 0;">Description<span style="color:red">*</span></label>';
                html += ' <textarea type="text" class="form-control" name="fdescription[]"  placeholder="Description"></textarea>';
                html += ' </div>';
                html += ' <div class="col-md-1"></div>';
                html += ' </div></div>';
                $('#finaloutput').append(html);
            });

            $('body').on('click', '.deleterow', function() {
                $(this).closest('#mm').remove();
            });

            $('body').on('click', '.addrowlink', function() {

                html = '<div id="nn"><hr style="border-color:#14d114;"><div class="row">';


                html += '<div class="col-md-3">';
                html += '<label style="margin-bottom: 0;">Quantity<span style="color:red">*</span></label>';
                html += ' <select required class="form-control" name="attribute[]"><option value="" disabled>Select Quantity</option><option value="Half">Half</option><option value="Full">Full</option><option value="Quarter">Quarter</option></select>';
                html += '</div>';

                html += ' <div class="col-md-2">';
                html += ' <label style="margin-bottom: 0;">User Rate<span style="color:red">*</span></label>';
                html += ' <input type="number" class="form-control" name="amount[]"  placeholder="In rupees" style="border-color:#dbdcdc;"></input>';
                html += '</div>';
                
                html += ' <div class="col-md-2">';
                html += ' <label style="margin-bottom: 0;">Restaurant rate<span style="color:red">*</span></label>';
                html += ' <input type="number" class="form-control" name="resamount[]"  placeholder="In rupees" style="border-color:#dbdcdc;"></input>';
                html += '</div>';

                html += ' <div class="col-md-2">';
                html += ' <label style="margin-bottom: 0;">Packaging Charge<span style="color:red"></span></label>';
                html += ' <input type="number" class="form-control" name="packingcharge[]"  placeholder="In rupees" style="border-color:#dbdcdc;">';

                html += '  </div>';
                html += '  <div class="col-md-2">';
                html += ' <br>';
                html += '<button class="btn btn-sm btn-danger deletelinkrow" type="button">Delete</button>';
                html += '</div>';
                html += ' </div></div>';
                $('#link').append(html);



            });

            $('.categoryId').change(function() {
                let categoryId = $(this).val();
                let categoryName = $(this).find('option:selected').text();
                let restaurantId = $('.restaurantId').val();


                $('.categoryname').val(categoryName);

                $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/getsubcategoryajaxcall') ?>",
                    data: {
                        'categoryId': categoryId,
                        'restaurantId': restaurantId
                    },
                    success: function(data) {
                        let subcategoryData = JSON.parse(data);
                        let subcategoryList = subcategoryData.productsubcategorylistnew;

                        $('.subcategoryname').empty();
                        $('.subcategoryname').append('<option value="" disabled>Select Subcategory</option>');

                        $.each(subcategoryList, function(index, subcategory) {
                            $('.subcategoryname').append(
                                '<option value="' + subcategory._id + '">' + subcategory.subcategoryName + '</option>'
                            );
                        });
                    },
                    error: function() {
                        alert("not create in subcategory name.");
                    }
                });
            });


            $('body').on('click', '.deletelinkrow', function() {
                $(this).closest('#nn').remove();
            });
        });
    </script>
    <script>
        $('body').on('click', '.updatecategory', function() {
            $('.categoryname').val($(this).data('name'));
            $('.catid').val($(this).data('catid'));
        });
        $('body').on('click', '.updatesubcategory', function() {
            $('.categoryname').val($(this).data('categoryname'));
            $('.catid').val($(this).data('catid'));
            $('.subcategoryname').val($(this).data('subcategoryname'));
            $('.subcategoryid').val($(this).data('subcategoryid'));

        });
        $('body').on('change', '.category-select', function() {
            var selectedCategoryName = $(this).val();
            $('.categoryname').val(selectedCategoryName);
        });
        $('body').on('click', '.updateproductlist', function() {
            $('.categoryname').val($(this).data('categoryname'));
            $('.catid').val($(this).data('catid'));
            $('.subcategoryname').val($(this).data('subcategoryname'));
            $('.symbol').val($(this).data('symbol'));
            $('.description').val($(this).data('description'));
            $('.sgst').val($(this).data('sgst'));
            $('.cgst').val($(this).data('cgst'));
            $('.tags').val($(this).data('tags'));
            $('.name').val($(this).data('name'));

        });
    </script>



    <!---------------------------------------- product update ------------------------------------>

    <script>
        function addDynamicAttribute(qty = '', amount = '', packingcharge = '') {

            $('.dynamic-attributes .row .action-buttons').remove();

            const index = $('.dynamic-attributes .row').length + 1;

            $('.dynamic-attributes').append(`
            <div class="row dynamic-attribute-row" style="border:1px solid #dadfe3; border-radius:10px; padding:17px; margin:5px;">

            <div class="col-lg-4">
            <label>Quantity ${index}</label>
             <select required class="form-control" name="attribute[]">
                <option value="${qty}">${qty}</option>
                <option value="Half">Half</option>
                <option value="Full">Full</option>
                <option value="Quarter">Quarter</option>

            </select>
            </div>
            <div class="col-lg-4">
            <label>Amount ${index}</label>
            <input type="text" name="amount[]" class="form-control amount" value="${amount}" style="margin-bottom: 8px;">
            </div>
            <div class="col-lg-3">
            <label>Packing Charge ${index}</label>
            <input type="text" name="packingcharge[]" class="form-control packingcharge" value="${packingcharge}" style="margin-bottom: 8px;">
            </div>

            <div class="col-lg-1 action-buttons">

            <button type="button" class="btn btn-danger remove-attribute" style="margin-top:-10px; background-color:red;">-</button><br><br>

            <button type="button" class="btn btn-warning add-attribute">+</button>
            </div>


            </div><br>`);
        }
        $(document).ready(function() {
            addDynamicAttribute()

            $('body').on('click', '.edit', function() {
                // alert($(this).data('symbol'))
                $('.productid').val($(this).data('productid'));
                $('.name').val($(this).data('name'));
                $('.catgry').val($(this).data('category'));
                $('.subcategory').val($(this).data('subcategory'));
                $('.shopid').val($(this).data('shopid'));
                $('.symbol').val($(this).data('symbol'));
                $('.restid').val($(this).data('restid'));
                $('.tags').val($(this).data('tags'));
                $('.sgst').val($(this).data('sgst'));
                $('.cgst').val($(this).data('cgst'));
                $('.description').val($(this).data('description'));
                var url = "<?php echo 'https://Sinfokartapp.brightcodeapp.com/'; ?>" + $(this).data('image');
                $('#img').attr("src", url);

                
                $('.dynamic-attributes').html('');


                let data_attributes = $(this).attr('data-attributes');
                let parse_data = JSON.parse(data_attributes);
                console.log(parse_data);


                for (let i = 0; i < parse_data.length; i++) {
                    addDynamicAttribute(parse_data[i]['qty'], parse_data[i]['amount'], parse_data[i]['packingcharge']);
                }


            });

            $('body').on('change', '.packingcharge', function() {
            let packingCharge = $(this).val();
            let productId = $(this).data('productid');

            $.ajax({
                url: '<?php echo base_url('website/changepackingcharge');?>', // Add your URL here
                method: 'POST', // Specify the request method (GET or POST)
                data: {
                    packingCharge: packingCharge,
                    productId: productId
                },
                dataType:'json',
                success: function(response) {
                    // alert(response.message);
                },
                error: function(xhr, status, error) {
                    // Handle the error response
                }
            });
        });

        $('body').on('keyup', '.amount', function() {
            let amount = $(this).val();
            let productId = $(this).data('productid');
            let qty = $(this).data('qty');
            // console.log(productId,amount,qty)


            $.ajax({
                url: '<?php echo base_url('website/amountchange');?>', // Add your URL here
                method: 'POST', // Specify the request method (GET or POST)
                data: {
                    amount: amount,
                    productId: productId,
                    qty: qty,
                },
                dataType:'json',
                success: function(response) {
                    console.log(response)
                    // alert(response.message);
                },
                error: function(xhr, status, error) {
                }
            });
        });

        $('body').on('keyup', '.resamount', function() {
            let resamount = $(this).val();
            let productId = $(this).data('productid');
            let qty = $(this).data('qty');
            // console.log(productId,amount,qty)


            $.ajax({
                url: '<?php echo base_url('website/resamountchange');?>', // Add your URL here
                method: 'POST', // Specify the request method (GET or POST)
                data: {
                    resamount: resamount,
                    productId: productId,
                    qty: qty,
                },
                dataType:'json',
                success: function(response) {
                    console.log(response)
                    // alert(response.message);
                },
                error: function(xhr, status, error) {
                }
            });
        });

        $('body').on('click','.imagedelete',function(){
             let productId = $(this).data('productid');
             let restaurantid = $(this).data('restaurantid');
          
             if(confirm("Are You Sure?")){
                  $.ajax({
                    url: '<?php echo base_url('website/imagedelete');?>', // Add your URL here
                    method: 'POST', // Specify the request method (GET or POST)
                    data: {
                        productId: productId,
                        restaurantid:restaurantid
                    },
                    dataType:'json',
                    success: function(response) {
                        console.log(response)
                        window.location.reload();
                        // alert(response.message);
                    },
                    error: function(xhr, status, error) {
                    }
                });
             }
        })

        $('body').on('click','.messageshow',function(){
            // alert("Data Save Successfully");
            window.location.reload();
        })




            $('body').on('click', '.add-attribute', function() {
                addDynamicAttribute();
            });


            $('body').on('click', '.remove-attribute', function() {
                $(this).closest('.dynamic-attribute-row').remove();


                if ($('.dynamic-attributes .row').length > 0) {
                    $('.dynamic-attributes .row .action-buttons').remove();
                    $('.dynamic-attributes .row:last').append(`
          <div class="col-lg-2 action-buttons">
           <button type="button" class="btn btn-danger remove-attribute" style="margin-top:-30px;">-</button>
            <button type="button" class="btn btn-warning add-attribute">+</button>
           
          </div>
        `);
                }
            });
        });
    </script>
</body>

</html>