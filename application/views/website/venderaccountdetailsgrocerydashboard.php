<?php
// echo PRE;
// print_r($profile);die;
header('Cache-Control: no cache');
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
  .checkbox-wrapper-34 {
      --blue: #28d16b;
    --g08: #fb450b;
    --g04: #fff;
  }

  .checkbox-wrapper-34 .tgl {
    display: none;
  }
  .checkbox-wrapper-34 .tgl,
  .checkbox-wrapper-34 .tgl:after,
  .checkbox-wrapper-34 .tgl:before,
  .checkbox-wrapper-34 .tgl *,
  .checkbox-wrapper-34 .tgl *:after,
  .checkbox-wrapper-34 .tgl *:before,
  .checkbox-wrapper-34 .tgl + .tgl-btn {
    box-sizing: border-box;
  }
  .checkbox-wrapper-34 .tgl::selection,
  .checkbox-wrapper-34 .tgl:after::selection,
  .checkbox-wrapper-34 .tgl:before::selection,
  .checkbox-wrapper-34 .tgl *::selection,
  .checkbox-wrapper-34 .tgl *:after::selection,
  .checkbox-wrapper-34 .tgl *:before::selection,
  .checkbox-wrapper-34 .tgl + .tgl-btn::selection {
    background: none;
  }
  .checkbox-wrapper-34 .tgl + .tgl-btn {
    outline: 0;
    display: block;
    width: 57px;
    height: 27px;
    position: relative;
    cursor: pointer;
    user-select: none;
    font-size: 12px;
    font-weight: 400;
    color: #fff;
  }
  .checkbox-wrapper-34 .tgl + .tgl-btn:after,
  .checkbox-wrapper-34 .tgl + .tgl-btn:before {
    position: relative;
    display: block;
    content: "";
    width: 44%;
    height: 100%;
  }
  .checkbox-wrapper-34 .tgl + .tgl-btn:after {
    left: 0;
  }
  .checkbox-wrapper-34 .tgl + .tgl-btn:before {
    display: inline;
    position: absolute;
    top: 7px;
  }
  .checkbox-wrapper-34 .tgl:checked + .tgl-btn:after {
    left: 56.5%;
  }

  .checkbox-wrapper-34 .tgl-ios + .tgl-btn {
    background: var(--g08);
    border-radius: 20rem;
    padding: 2px;
    transition: all 0.4s ease;
    box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.1);
  }
  .checkbox-wrapper-34 .tgl-ios + .tgl-btn:after {
    border-radius: 2em;
    background: #fff;
    transition: left 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), padding 0.3s ease, margin 0.3s ease;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2);
  }
  .checkbox-wrapper-34 .tgl-ios + .tgl-btn:before {
    content: "OFF";
    left: 35px;
    color: var(--g04);
        margin: -5px;
    transition: left 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .checkbox-wrapper-34 .tgl-ios + .tgl-btn:active {
    box-shadow: inset 0 0 0 30px rgba(0, 0, 0, 0.1);
  }
  .checkbox-wrapper-34 .tgl-ios + .tgl-btn:active:after {
    padding-right: 0.4em;
  }
  .checkbox-wrapper-34 .tgl-ios:checked + .tgl-btn {
    background: var(--blue);
  }
  .checkbox-wrapper-34 .tgl-ios:checked + .tgl-btn:active {
    box-shadow: inset 0 0 0 30px rgba(0, 0, 0, 0.1);
  }
  .checkbox-wrapper-34 .tgl-ios:checked + .tgl-btn:active:after {
    margin-left: -0.4em;
  }
  .checkbox-wrapper-34 .tgl-ios:checked + .tgl-btn:before {
    content: "ON";
    left: 12px;
    color: #fff;
        margin: -5px;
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
            @media(max-width:2560px){
.ffffffffffffffff{
    width: 24%!important;
}
            }
            @media(max-width:576px){
.ffffffffffffffff{
    width: 100%!important;
}
            }

        </style>
     
        <!------------------------------------------------------------- NAVBAR -------------------------------------------------------------------------->
           <?php include 'navbar.php' ?>
    </header>
    <!-- mobile navbar -->
    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo">
                    <a href="<?php echo base_url('website/index') ?>"><img src="<?php echo file_url('assets/imgs/banner/logo.png') ?>" alt="logo" /></a>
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
                        <input type="text" placeholder="Search for items" />
                        <button type="submit"><i class="fi-rs-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu-wrap mobile-header-border">
                    <nav>
                        <ul class="mobile-menu font-heading">
                            <a href="<?php echo base_url("website/food"); ?>"><span class="sasu" style="background-color:#cda63f;color:#fff;border-radius:5px; padding:10px">Food</span></a>&nbsp;&nbsp;&nbsp;
                            <a href="<?php echo base_url("website/index"); ?>"><span class="sasu" style="background-color:#cda63f;color:#fff;border-radius:5px; padding:10px">Grocery</span></a>
                            <li><a href="<?php echo base_url("website/index"); ?>">Home</a></li>
                            <li><a href="<?php echo base_url("website/pageabout"); ?>">About Us</a></li>
                            <li><a href="<?php echo base_url("website/venderlogin"); ?>">Vender Login</a></li>
                            <li><a href="<?php echo base_url("website/cart"); ?>">Cart</a></li>
                            <li><a href="<?php echo base_url("website/contact"); ?>">Contact</a></li>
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
                <div class="site-copyright">Copyright 2024 © Sinfokart.in. All rights reserved. Powered by Brightcode.</div>
            </div>
        </div>
    </div>
    <!--  -->
    <main class="main pages">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url('website/index')?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Pages <span></span> Vender Account
                </div>
            </div>
        </div>
        <div class="page-content pt-80 pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 m-auto">
                        <div class="row">
                            <div class="col-md-2">

                                <div class="dashboard-menu">
                                    <ul class="nav flex-column" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link  <?php if(!empty($_SESSION['page-redirecttabdashboard'])) echo $_SESSION['page-redirecttabdashboard']; ?>" id="dashboard-tab" data-bs-toggle="tab" href="#dashboard" role="tab" aria-controls="dashboard" aria-selected="false"><i class="fi-rs-settings-sliders mr-10"></i>Dashboard </a>
                                        </li>
                                         <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirecttabvendorsetting'])) echo $_SESSION['page-redirecttabvendorsetting']; ?>" id="vendorsetting-tab" data-bs-toggle="tab" href="#vendorsetting" role="tab" aria-controls="vendorsetting" aria-selected="false"><i class="fi fi-rs-settings mr-10"></i>Vendor Setting</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirecttabaddproductgrocery'])) echo $_SESSION['page-redirecttabaddproductgrocery']; ?>" id="addproduct-tab" data-bs-toggle="tab" href="#addproduct" role="tab" aria-controls="addproduct" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Add Product</a>
                                        </li>
                                        <!--<li class="nav-item">-->
                                        <!--    <a class="nav-link <?php if(!empty($_SESSION['page-redirecttabproductlist'])) echo $_SESSION['page-redirecttabproductlist']; ?>" id="venderproductlist-tab" data-bs-toggle="tab" href="#venderproductlist" role="tab" aria-controls="venderproductlist" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Product List</a>-->
                                        <!--</li>-->
                                        <li class="nav-item">
                                            <a class="nav-link <?php if(!empty($_SESSION['page-redirecttabproductlisttable'])) echo $_SESSION['page-redirecttabproductlisttable']; ?>" id="venderallproductlist-tab" data-bs-toggle="tab" href="#venderallproductlist" role="tab" aria-controls="venderallproductlist" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>All Product List</a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderpendingorders-tab" data-bs-toggle="tab" href="#venderpendingorders" role="tab" aria-controls="venderpendingorders" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Orders List</a>
                                        </li>

                                        <!-- <li class="nav-item">
                                            <a class="nav-link" id="venderconfirmorders-tab" data-bs-toggle="tab" href="#venderconfirmorders" role="tab" aria-controls="venderconfirmorders" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Confirmed Orders</a>
                                        </li> -->

                                        <!-- <li class="nav-item">
                                            <a class="nav-link" id="vendercalledorder-tab" data-bs-toggle="tab" href="#vendercalledorder" role="tab" aria-controls="vendercalledorder" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Cencelled Orders</a>
                                        </li> -->

                                        <!-- <li class="nav-item">
                                            <a class="nav-link" id="venderwaitingforpickup-tab" data-bs-toggle="tab" href="#venderwaitingforpickup" role="tab" aria-controls="venderwaitingforpickup" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Waiting For Picukup</a>
                                        </li> -->

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderoutfordelivery-tab" data-bs-toggle="tab" href="#venderoutfordelivery" role="tab" aria-controls="venderoutfordelivery" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Add Stock</a>
                                        </li>
                                        <!-- <li class="nav-item">
                                            <a class="nav-link" id="venderoutfordelivery-tab" data-bs-toggle="tab" href="#venderoutfordelivery" role="tab" aria-controls="venderoutfordelivery" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Stock List</a>
                                        </li> -->

                                        <li class="nav-item">
                                            <a class="nav-link" id="venderdeliveredorders-tab" data-bs-toggle="tab" href="#venderdeliveredorders" role="tab" aria-controls="venderdeliveredorders" aria-selected="false"><i class="fi-rs-shopping-bag mr-10"></i>Stock List</a>
                                        </li>

                                        <!-- <li class="nav-item">
                                            <a class="nav-link" id="address-tab" data-bs-toggle="tab" href="#address" role="tab" aria-controls="address" aria-selected="true"><i class="fi-rs-marker mr-10"></i>My Address</a>
                                        </li> -->
                                        <li class="nav-item">
                                            <a class="nav-link" href="<?php echo base_url("website/venderlogout"); ?>"><i class="fi-rs-sign-out mr-10"></i>Logout</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <?php
                            //    echo PRE;
                            //    print_r($_SESSION); die;

                            ?>
                            <div class="col-md-10">
                                <div class="tab-content account dashboard-content">
                                <div class="tab-pane fade <?php echo !empty($_SESSION['page-redirecttabdashboardsection']) ? $_SESSION['page-redirecttabdashboardsection'] : ''; ?>" 
     id="dashboard" 
     role="tabpanel" 
     aria-labelledby="dashboard-tab">
                                    <!-- <div class="tab-pane fade <?php echo $_SESSION['page-redirecttabdashboardsection'] ?>" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab"> -->
                                        <div class="card">
                                            <!--<div class="card-header">-->
                                            <!--    <h3 class="mb-0">Hello <?php echo $venderlogindata['groceryShopDetails']['ownerName']; ?>  </h3>-->
                                            <!--    <h4 class="mb-0" style="color:#cda63f;"><?php echo $venderlogindata['groceryShopDetails']['shopName']; ?></h4>-->
                                            <!--    <p>BUSINESS EMAIL -<?php echo $venderlogindata['groceryShopDetails']['businessEmail']; ?></p>-->
                                            <!--    <p>EMAIL :- <?php echo $venderlogindata['vendorDetails']['email']; ?></p>-->
                                            <!--    <p>BUSINESS PHONE NUMBER -<?php echo $venderlogindata['groceryShopDetails']['businessPhoneNumber']; ?></p>-->
                                            <!--    <p>VENDER ID - #<?php echo $venderlogindata['groceryShopDetails']['_id']; ?></p>-->
                                            <!--     <p>ADDRESS - <?php echo $venderlogindata['groceryShopDetails']['location']; ?></p>-->
                                                    <!--<a href="#" class="btn-small">Edit</a>-->
                                            <!--</div>-->
                                            <div class="card-header">
                                                <h3 class="text-center">Order List</h3>
                                            </div>
                                            <div class="invoice-center">
                                                <div class="table-responsive">
                                                    <table class="table table-striped invoice-table" style="font-size:12px;">
                                                        <thead class="bg-dark">
                                                            <tr>
                                                                <th style="background: #cda63f;color: #fff;">Sl.No.</th>
                                                                <th style="background: #cda63f;color: #fff;">Order Id</th>
                                                                 <th style="background: #cda63f;color: #fff;">Branch</th>
                                                                 <th style="background: #cda63f;color: #fff;">Shop Name</th>
                                                                  <th style="background: #cda63f;color: #fff;">Customer</th>
                                                                  <th style="background: #cda63f;color: #fff;">Cust. Email</th>
                                                                      <th style="background: #cda63f;color: #fff;">Cust. Address</th>
                                                                  <th style="background: #cda63f;color: #fff;">Mode</th>
                                                                  <th style="background: #cda63f;color: #fff;">Status</th>
                                                                  <th style="background: #cda63f;color: #fff;">Total</th>
                                                                  <th style="background: #cda63f;color: #fff;">Date & Time</th>
                                                                   <th style="background: #cda63f;color: #fff;">Delivery Boy</th>
                                                                   <th style="background: #cda63f;color: #fff;">Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="text-align:center;">
                                                                    <td>1</td>
                                                                    <td>#001</td>
                                                                     <td>Siliguri</td>
                                                                      <td>A 2 Z Grocery Shop</td>
                                                                      <td>Sashi Pandey</td>
                                                                      <td>sashi@gmail.com</td>
                                                                      <td>Nagrakata NJP</td>
                                                                      <td>COD</td>
                                                                      <td>Order Panding</td>
                                                                      <td>520</td>
                                                                      <td>25-01-2025 01:26PM</td>
                                                                       <td>Parween</td>
                                                                       <td><button class="btn btn-sm btn-success" data-toggle="modal" data-target=".bd-example-modal-xl">View Order</button></td>
                                                                </tr>
                                                            </tbody>
                                                            </table>
                                                            </div>
                                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!--'''''''''''''''''''''''''''''''''''''''''''''''''''Order Details Modal'''''''''''''''''''''''''''''''''''''''''''''''''''''-->
                                    <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                           <div class="modal-header">
                                            <h5 class="modal-title">View Order</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                          </div>
                                          <div class="modal-body">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray; font-weight:100;">Order ID : <Span style="color:black;" class="text-bold">#6179</Span></h6>
                                                                
                                                            </div>
                                                             <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Branch Name : <Span style="color:black;" class="text-bold">Siliguri</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Location : <Span style="color:black;" class="text-bold">Nagrakata (NJP) WB</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Vendor : <Span style="color:black;" class="text-bold">RAW FISH SHOP</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Customer Name : <Span style="color:black;" class="text-bold"> Sashi Pandey</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Customer Email : <Span style="color:black;" class="text-bold"> sashi123@gmail.com</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Address : <Span style="color:black;" class="text-bold"> Nagrakata Near Mandal Garage, New Jalpaiguri 735225</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Landmark : <Span style="color:black;" class="text-bold"> Near Mandal Garage</Span></h6>
                                                                
                                                            </div>
                                                              <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Flat No. : <Span style="color:black;" class="text-bold"> 1st floor</Span></h6>
                                                                
                                                            </div>
                                                             <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Time : <Span style="color:black;" class="text-bold"> 0 Min</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Shop Payble : <Span style="color:black;" class="text-bold">  ₹332</Span></h6>
                                                                
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <h6 style="color:gray;font-weight:100;">Order Status : <span class="badge badge-warning">Vendor Panding</span></h6>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card" style="border: 2px dotted powderblue; box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;">
                                                              <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-1">1</div>
                                                                    <div class="col-md-5"><span class="text-info " style="font-size:12px;">Bata Fish (Medium)</span></div>
                                                                    <div class="col-md-2"><img src="<?php echo base_url('assets/imgs/shop/bata.jpg');?>" class="img-fluid"></div>
                                                                    <div class="col-md-2 text-center" style="font-size:12px;">500Gm</span></div>
                                                                    <div class="col-md-2 text-end" > ₹ 185</div>
                                                                    <div class="col-md-1">2</div>
                                                                    <div class="col-md-5"><span class="text-info" style="font-size:12px;">Rui Fish (Medium) [Without Head]</span></div>
                                                                    <div class="col-md-2"><img src="<?php echo base_url('assets/imgs/shop/ruifish.jpg');?>" class="img-fluid"></div>
                                                                    <div class="col-md-2 text-center" style="font-size:12px;">1Kg</span></div>
                                                                    <div class="col-md-2 text-end" >₹ 210</div>
                                                                     
                                                                    <div class="col-md-12"><hr></div>
                                                                     <div class="col-md-6 text-bold"><span class="text-info ">Sub Total</span></div>
                                                                    <div class="col-md-6 text-end text-bold" >₹ 395</div>
                                                                    <div class="col-md-12"><hr></div>
                                                                     <div class="col-md-6"><span class="text-info">Packing Cost</span></div>
                                                                    <div class="col-md-6 text-end" > ₹ 20</div>
                                                                     <div class="col-md-6"><span class="text-info">Tax</span>
                                                                     <span class="d-inline-block" tabindex="0" 
                                                                          data-bs-toggle="popover" 
                                                                          data-bs-trigger="hover focus" 
                                                                          title="CGST: 0%" 
                                                                          data-bs-content="SGST: 0%" 
                                                                          style="font-size: 12px; padding: 2px;">
                                                                        <i class="fi fi-rs-info ml-2 mr-2" style="font-size: 10px;"></i>
                                                                    </span>
                                                                     
                                                                     </div>
                                                                    <div class="col-md-6 text-end" >₹ 0</div>
                                                                    <!--<div class="col-md-6"><span class="text-info">Tax</span></div>-->
                                                                    <!--<div class="col-md-6 text-end" >₹ 0</div>-->
                                                                    <!--<div class="col-md-6"><span class="text-info">Delivery Charge</span></div>-->
                                                                    <!--<div class="col-md-6 text-end" >₹ 30</div>-->
                                                                    <!-- <div class="col-md-6"><span class="text-info">Rainy Day</span></div>-->
                                                                    <!--<div class="col-md-6 text-end" >₹ 0</div>-->
                                                                  
                                                                    <div class="col-md-12"><hr></div>
                                                                     <div class="col-md-6"><h6 class="text-info">Total Bill Amount</h6></div>
                                                                    <div class="col-md-6 text-end" >₹ 415</div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                          
                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-primary">Accept Order</button>
                                             <button type="button" class="btn" style="background-color:red;">Cancel Order</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <!------------------------------------------------------- Vendor Setting ------------------------------------------------------->
                                    <div class="tab-pane fade <?php echo !empty($_SESSION['page-redirecttabvendorsetting']) ? $_SESSION['page-redirecttabvendorsetting'] : ''; ?>" 
     id="vendorsetting" 
     role="tabpanel" 
     aria-labelledby="vendorsetting-tab">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3>Vendor Edit</h3>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <form action="<?php echo base_url("website/venderprofileupdate"); ?>" method="POST" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="form-group col-md-4">
                                                            <label>Vendor Shop Name <span class="required">*</span></label>
                                                            <input required="" value="<?php if(!empty($profile[0])){ echo $profile[0]['shopName']; } ?>" class="form-control" name="shopName" type="text" />
                                                        </div>
                                                        
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Shop Image <span class="required">*</span></label>
                                                             <input class="form-control" name="shopPhotos" type="file" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Description <span class="required">*</span></label>
                                                             <input required="" value="<?php if(!empty($profile[0]['shopDescription'])){ echo $profile[0]['shopDescription']; } ?>" class="form-control" name="shopDescription" type="text" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Rating <span class="required">*</span></label>
                                                           
                                                            <input class="form-control" name="ratingAndReviews" type="text" required value="<?= !empty($profile[0]['ratingAndReviews'][0]) ? $profile[0]['ratingAndReviews'][0] : '' ?>" />
                                                        </div>
                                                         
                                                          <div class="form-group col-md-4">
                                                            <label>Vendor Mobile Number <span class="required">*</span></label>
                                                             <input required="" value="<?php if(!empty($profile[0]['businessPhoneNumber'])){ echo $profile[0]['businessPhoneNumber']; } ?>" class="form-control" name="businessPhoneNumber" type="text" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Shop Address <span class="required">*</span></label>
                                                              <input required="" value="<?php if(!empty($profile[0])){ echo $profile[0]['location']; } ?>" class="form-control" name="location" type="text" />
                                                         </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>Vendor Payment Method  <span class="required">*</span></label>
                                                              <input required="" value="<?php if(!empty($profile[0]['paymentMethod'])){ echo $profile[0]['paymentMethod']; } ?>" class="form-control" name="paymentMethod" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Trade Licence Number  <span class="required">*</span></label>
                                                             <input required="" value="<?php if(!empty($profile[0]['tradeLicenceNumber'])){ echo $profile[0]['tradeLicenceNumber']; } ?>" class="form-control" name="tradeLicenceNumber" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Email <span class="required">*</span></label>
                                                              <input required="" value="<?php if(!empty($profile[0])){ echo $profile[0]['businessEmail']; } ?>" class="form-control" name="businessEmail" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-4">
                                                            <label> Vendor Tag  <span class="required">*</span></label>
                                                             <input required="" value="<?php if(!empty($profile[0]['vendorTag'])){ echo $profile[0]['vendorTag']; } ?>"class="form-control" name="vendorTag" type="text" />
                                                         </div>
                                                          <div class="form-group col-md-12">
                                                              <h4>Shop Time schedule</h4>
                                                          </div>
                                                            <div class="form-group col-md-6">
                                                               <h5>Morning Time</h5>
                                                          </div>
                                                           <div class="form-group col-md-6">
                                                              <h5>Evening Time</h5>
                                                          </div>
                                                           <div class="form-group col-md-2">
                                                            
                                                            <label> Opening Days  <span class="required">*</span></label>
                                                             <input required="" value="Sunday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                            <label> Hrs. <span class="required">*</span></label>
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <label> Min.  <span class="required">*</span></label>
                                                             <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <label> Hrs.  <span class="required">*</span></label>
                                                             <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <label> Min.  <span class="required">*</span></label>
                                                            <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                         <div class="form-group col-md-2">
                                                            
                                                             <input required="" value="Monday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['shopOpeningTime'])){ echo $profile[0]['shopOpeningTime'];}?>"    class="form-control" name="shopOpeningTime" type="time" />-->
                                                                <select class="form-control" name="shopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['shopClosingTime'])){ echo $profile[0]['shopClosingTime'];}?>" class="form-control" name="shopClosingTime" type="time" />-->
                                                           <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['eveshopOpeningTime'])){ echo $profile[0]['eveshopOpeningTime'];}?>" class="form-control" name="eveshopOpeningTime" type="time" />-->
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                             
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['eveshopClosingTime'])){ echo $profile[0]['eveshopClosingTime'];}?>"  class="form-control" name="eveshopClosingTime" type="time" />-->
                                                             <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                         <div class="form-group col-md-2">
                                                            
                                                             <input required="" value="Tuesday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['shopOpeningTime'])){ echo $profile[0]['shopOpeningTime'];}?>"    class="form-control" name="shopOpeningTime" type="time" />-->
                                                             <select class="form-control" name="shopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['shopClosingTime'])){ echo $profile[0]['shopClosingTime'];}?>" class="form-control" name="shopClosingTime" type="time" />-->
                                                            <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['eveshopOpeningTime'])){ echo $profile[0]['eveshopOpeningTime'];}?>" class="form-control" name="eveshopOpeningTime" type="time" />-->
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['eveshopClosingTime'])){ echo $profile[0]['eveshopClosingTime'];}?>"  class="form-control" name="eveshopClosingTime" type="time" />-->
                                                             <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                         <div class="form-group col-md-2">
                                                            
                                                             <input required="" value="Wednesday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                             <select class="form-control" name="shopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['shopClosingTime'])){ echo $profile[0]['shopClosingTime'];}?>" class="form-control" name="shopClosingTime" type="time" />-->
                                                            <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['eveshopOpeningTime'])){ echo $profile[0]['eveshopOpeningTime'];}?>" class="form-control" name="eveshopOpeningTime" type="time" />-->
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['eveshopClosingTime'])){ echo $profile[0]['eveshopClosingTime'];}?>"  class="form-control" name="eveshopClosingTime" type="time" />-->
                                                             <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                          <div class="form-group col-md-2">
                                                            
                                                             <input required="" value="Thursday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['shopOpeningTime'])){ echo $profile[0]['shopOpeningTime'];}?>"    class="form-control" name="shopOpeningTime" type="time" />-->
                                                             <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['shopClosingTime'])){ echo $profile[0]['shopClosingTime'];}?>" class="form-control" name="shopClosingTime" type="time" />-->
                                                            <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['eveshopOpeningTime'])){ echo $profile[0]['eveshopOpeningTime'];}?>" class="form-control" name="eveshopOpeningTime" type="time" />-->
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['eveshopClosingTime'])){ echo $profile[0]['eveshopClosingTime'];}?>"  class="form-control" name="eveshopClosingTime" type="time" />-->
                                                             <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                         
                                                         <div class="form-group col-md-2">
                                                            
                                                             <input required="" value="Friday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['shopOpeningTime'])){ echo $profile[0]['shopOpeningTime'];}?>"    class="form-control" name="shopOpeningTime" type="time" />-->
                                                             <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['shopClosingTime'])){ echo $profile[0]['shopClosingTime'];}?>" class="form-control" name="shopClosingTime" type="time" />-->
                                                            <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['eveshopOpeningTime'])){ echo $profile[0]['eveshopOpeningTime'];}?>" class="form-control" name="eveshopOpeningTime" type="time" />-->
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['eveshopClosingTime'])){ echo $profile[0]['eveshopClosingTime'];}?>"  class="form-control" name="eveshopClosingTime" type="time" />-->
                                                             <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         
                                                         
                                                         <div class="form-group col-md-2">
                                                            
                                                             <input required="" value="Saturday" readonly   class="form-control" name="shopOpeningDays" type="text" />
                                                         </div>
                                                         <div class="form-group col-md-3">
                                                            
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['shopOpeningTime'])){ echo $profile[0]['shopOpeningTime'];}?>"    class="form-control" name="shopOpeningTime" type="time" />-->
                                                             <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['shopClosingTime'])){ echo $profile[0]['shopClosingTime'];}?>" class="form-control" name="shopClosingTime" type="time" />-->
                                                            <select class="form-control" name="shopClosingTime" >
                                                               <?php
                                                                 for($i=0;$i<50;$i++){
                                                                     ?><option value="<?php echo $i;?>"><?php echo $i;?></option><?php
                                                                 }
                                                               
                                                               
                                                               ?>
                                                           </select>
                                                         </div>
                                                         
                                                         <div class="form-group col-md-3">
                                                            
                                                            <!--<input required="" value="<?php if(!empty($profile[0]['eveshopOpeningTime'])){ echo $profile[0]['eveshopOpeningTime'];}?>" class="form-control" name="eveshopOpeningTime" type="time" />-->
                                                            <select class="form-control" name="eveshopOpeningTime" >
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
                                                         <div class="form-group col-md-2">
                                                             <!--<input required="" value="<?php if(!empty($profile[0]['eveshopClosingTime'])){ echo $profile[0]['eveshopClosingTime'];}?>"  class="form-control" name="eveshopClosingTime" type="time" />-->
                                                             <select class="form-control" name="shopClosingTime" >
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
                                                                <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Sunday'){ echo 'selected="selected"';} }?> value="Sunday">Sunday</option>
                                                                <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Monday'){ echo 'selected="selected"';} }?> value="Monday">Monday</option>
                                                                <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Tuesday'){ echo 'selected="selected"';} }?> value="Tuesday">Tuesday</option>
                                                                <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Wednesday'){ echo 'selected="selected"';} }?> value="Wednesday">Wednesday</option>
                                                                <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Thursday'){ echo 'selected="selected"';} }?> value="Thursday">Thursday</option>
                                                                <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Friday'){ echo 'selected="selected"';} }?> value="Friday">Friday</option>
                                                                 <option <?php if(!empty($profile[0]['closingDay'])){ if($profile[0]['closingDay']=='Saturday'){ echo 'selected="selected"';} }?> value="Saturday">Saturday</option>
                                                            </Select>
                                                          </div>
                                                         
                                                         <div class="form-group col-md-4">
                                                            <label>On / OFF Swich <span class="required">*</span></label>
                                                            <div class="checkbox-wrapper-34">
                                                                   <input 
                                                                        class='tgl tgl-ios updproductrecommend' 
                                                                        id='toggle-34' 
                                                                        name="isAvailable" 
                                                                        type='checkbox' 
                                                                        <?php if (!empty($profile[0]['isAvailable']) && $profile[0]['isAvailable'] == 'on') { echo 'checked'; } ?>
                                                                    >
                                                                    <label class='tgl-btn' for='toggle-34'></label>
                                                                </div>
                                                         </div>
                                                        
                                                        
                                                        <!--  <div class="form-group col-md-4">-->
                                                        <!--    <label>Low Category</label>-->
                                                        <!--    <select class="lowcategoryname" class="form-control" name="lowcategory" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">-->
                                                        <!--        <option value="" disabled >Select Lowcategory</option>-->
                                                        <!--    </select>-->
                                                        <!--</div>-->
                                                 
                                                        <!--<div class="form-group col-md-3">-->
                                                        <!--    <label>Offer (%)<span class="required">*</span></label>-->
                                                        <!--    <input required="" class="form-control" name="offers" type="number" style="height:47px;" />-->
                                                        <!--</div>-->

                                                      

                                                        <div class="col-md-12">

                                                            <input type="hidden" name="active" value="active">
                                                            <input type="hidden" name="showactive" value="show active">

                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold" value="Submit">Save Change</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!------------------------------------------------------- ADD PRODUCT ------------------------------------------------------->
                                    <div class="tab-pane fade <?php echo isset($_SESSION['page-redirecttabpaddgrocerysection']) ? $_SESSION['page-redirecttabpaddgrocerysection'] : ''; ?>" id="addproduct" role="tabpanel" aria-labelledby="addproduct-tab">

                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Add Product</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <form action="<?php echo base_url("website/venderproductaddgrocery"); ?>" method="POST" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <!--<div class="form-group col-md-4">-->
                                                        <!--    <label>Product Name <span class="required">*</span></label>-->
                                                        <!--    <input required="" class="form-control" name="productname" type="text" />-->
                                                        <!--</div>-->
                                                        <div class="form-group col-md-4">
                                                            <label>Product Name <span class="required">*</span></label>
                                                            <!-- ?php
                                                            echo PRE;
                                                            print_r($category);
                                                            ?> -->
                                                            <select required="" class="form-control catsname" name="category" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                <option value="" disabled selected>Select Product</option>
                                                                <?php
                                                                $selectedVendorType = $venderlogindata['vendorDetails']['vendorType'];
                                                                if (!empty($category)) {
                                                                  
                                                                    foreach ($category as $key => $value) {
                                                                        if ($value['vendorType'] === $selectedVendorType) { ?>
                                                                            <option value="<?php echo $value['categoryName']; ?>" data-hsn= "<?php echo $value['hsn_code']; ?>">
                                                                                <?php echo $value['categoryName']; ?>
                                                                            </option>
                                                                <?php }
                                                                    }
                                                                } ?>
                                                            </select>
                                                        </div>
                                                      
                                                        
                                                          <div class="form-group col-md-4">
                                                            <label>Company/Brand</label>
                                                            <select class="form-control branddetails" name="brand" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                                            <option value="" disabled >Select Company/Brand</option>
                                                         
                                                            </select>
                                                        </div>
                                                        
                                                 <div class="form-group col-md-4">
                                                            <label>Model</label>
                                                            <select class="form-control modeldetails" name="model" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                                            <option value="" disabled >Select Model</option>
                                                           
                                                            </select>
                                                        </div>        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        <!-- <div class="form-group col-md-3">
                                                            <label>SGST <span class="required">*</span></label>
                                                            <input required="" class="form-control" name="sgst" type="number" />
                                                        </div> -->
                                                           <div class="form-group col-md-3">
                                                            <label>HSN Code <span class="required">*</span></label>
                                                            <input required="" class="form-control hsncode" readonly name="hsn_code" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Description </label>
                                                            <input class="form-control" name="description" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>GST <span class="required">*</span></label>
                                                            <input required="" class="form-control" name="cgst" type="number" />
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Add A Tag <span class="required">*</span></label>
                                                            <select required class="form-control" name="tag">
                                                                <option value="" disabled >Select Tag</option>
                                                                <?php foreach ($taglist as $value) { ?>
                                                                    <option value="<?php echo $value['id']; ?>"><?php echo $value['tag']; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Product Images <span class="required">*</span></label>
                                                            <input required class="form-control" name="images[]" type="file" multiple />
                                                        </div>
                                                       

                                                        <div id="link" style="background-color:#fff;padding:18px;">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label style="margin-bottom: 0;">Rate <span style="color:red"></span></label>
                                                                    <input class="form-control" name="rate" placeholder="Rate" type="text" style="border-color:#dbdcdc;" required />
                                                                </div>
                                                                 <div class="col-md-4">
                                                                    <label style="margin-bottom: 0;">Discount <span style="color:red"></span></label>
                                                                    <input class="form-control" name="discount" placeholder="Discount" type="text" style="border-color:#dbdcdc;" required />
                                                                </div>
                                                                <!--<div class="col-md-3">-->
                                                                <!--    <label style="margin-bottom: 0;">Unit<span style="color:red"></span></label>-->
                                                                <!--    <select required class="form-control" name="unit[]">-->
                                                                <!--        <option value="" disabled >Select Unit</option>-->
                                                                <!--        <?php foreach ($unitlist as $value) { ?>-->
                                                                <!--            <option value="<?php echo $value['unit']; ?>"><?php echo $value['unit']; ?></option>-->
                                                                <!--        <?php } ?>-->
                                                                <!--    </select>-->
                                                                <!--</div>-->
                                                                <!--<div class="col-md-2">-->
                                                                <!--    <label style="margin-bottom: 0;">Amount<span style="color:red"></span></label>-->
                                                                <!--    <input class="form-control" name="amount[]" type="number" placeholder="In rupees" style="border-color:#dbdcdc;" />-->
                                                                <!--</div>-->
                                                                <div class="col-md-4">
                                                                    <label style="margin-bottom: 0;">Color<span style="color:red"></span></label>
                                                                    <input class="form-control" name="color" type="text" placeholder="Color" style="border-color:#dbdcdc;" />
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <br>
                                                                    <!--<button class="btn btn-sm btn-success addrowlink " type="button">Add</button>-->
                                                                </div>
                                                            </div>
                                                        </div>


                                                       
                                                        <input class="form-control" value="<?php if(!empty($_SESSION['venderlogindata']['id'])) echo $_SESSION['venderlogindata']['id']; ?>" name="shopid" type="hidden" />
                                                        <div class="col-md-12">

                                                            <input type="hidden" name="active" value="active">
                                                            <input type="hidden" name="showactive" value="show active">

                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold" value="Submit">Save Change</button>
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
                                                                <td> 125.00 for 2 item</td>
                                                                <td><a href="#" class="btn-small d-block">View</a></td>
                                                            </tr>
                                                            <tr>
                                                                <td>#2468</td>
                                                                <td>June 29, 2020</td>
                                                                <td>Completed</td>
                                                                <td> 364.00 for 5 item</td>
                                                                <td><a href="#" class="btn-small d-block">View</a></td>
                                                            </tr>
                                                            <tr>
                                                                <td>#2366</td>
                                                                <td>August 02, 2020</td>
                                                                <td>Completed</td>
                                                                <td>₹ 280.00 for 3 item</td>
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
                                    <!--------------------------------------------- Add Stock --------------------------------------------------------->
                                    <div class="tab-pane fade" id="venderoutfordelivery" role="tabpanel" aria-labelledby="venderoutfordelivery-tab">
                                    <div class="card">
                                            <div class="card-header">
                                                <h5>Add Stock</h5>
                                            </div>
                                            <hr>
                                            <div class="card-body">
                                                <form action="<?php echo base_url("website/venderstockadd"); ?>" method="POST" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="form-group col-md-4">
                                                            <label>Date <span class="required">*</span></label>
                                                            <input required="" class="form-control" value="<?php echo date('Y-m-d');?>" name="productname" type="date" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Category <span class="required">*</span></label>
                                                            <select required="" class="form-control categorynamesss" name="category" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                <option value="" disabled selected>Select Category</option>
                                                                <?php
                                                                $selectedVendorType = $venderlogindata['vendorDetails']['vendorType'];
                                                                if (!empty($category)) {
                                                                    foreach ($category as $key => $value) {
                                                                        if ($value['vendorType'] === $selectedVendorType) { ?>
                                                                            <option value="<?php echo $value['categoryName']; ?>">
                                                                                <?php echo $value['categoryName']; ?>
                                                                            </option>
                                                                <?php }
                                                                    }
                                                                } ?>
                                                            </select>
                                                            <input type="hidden" class="selectedCategoryName" name="selectedCategoryName" value="">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Sub Category <span class="required">*</span></label>
                                                            <select required="" class="form-control subcategoryname" name="subcategory" style="height:60px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                <option value="" disabled >Select Subcategory</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Product Name <span class="required">*</span></label>
                                                            <input required="" class="form-control" value="" name="productname" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Units <span class="required">*</span></label>
                                                            <input required="" class="form-control" value="" name="productname" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Rate <span class="required">*</span></label>
                                                            <input required="" class="form-control" value="" name="productname" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Qty <span class="required">*</span></label>
                                                            <input required="" class="form-control" value="" name="productname" type="text" />
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Total <span class="required">*</span></label>
                                                            <input required="" class="form-control" value="" name="productname" type="text" />
                                                        </div>
                                                        
                                                     

                                                   


                                                  
                                                        <div class="col-md-12">

                                                            <input type="hidden" name="active" value="active">
                                                            <input type="hidden" name="showactive" value="show active">

                                                            <button type="submit" class="btn btn-fill-out submit font-weight-bold" value="Submit">Save Change</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!----------------------- DELIVERED ORDERS ------------------------------------------------->
                                    <div class="tab-pane fade" id="venderdeliveredorders" role="tabpanel" aria-labelledby="venderdeliveredorders-tab">
                                    <div class="card">
                                            <!--<div class="card-header">-->
                                            <!--    <h3 class="mb-0">Hello <?php echo $venderlogindata['groceryShopDetails']['ownerName']; ?>  </h3>-->
                                            <!--    <h4 class="mb-0" style="color:#cda63f;"><?php echo $venderlogindata['groceryShopDetails']['shopName']; ?></h4>-->
                                            <!--    <p>BUSINESS EMAIL -<?php echo $venderlogindata['groceryShopDetails']['businessEmail']; ?></p>-->
                                            <!--    <p>EMAIL :- <?php echo $venderlogindata['vendorDetails']['email']; ?></p>-->
                                            <!--    <p>BUSINESS PHONE NUMBER -<?php echo $venderlogindata['groceryShopDetails']['businessPhoneNumber']; ?></p>-->
                                            <!--    <p>VENDER ID - #<?php echo $venderlogindata['groceryShopDetails']['_id']; ?></p>-->
                                            <!--     <p>ADDRESS - <?php echo $venderlogindata['groceryShopDetails']['location']; ?></p>-->
                                                    <!--<a href="#" class="btn-small">Edit</a>-->
                                            <!--</div>-->
                                            <div class="card-header">
                                                <h3 class="text-center">Stock List</h3>
                                            </div>
                                            <div class="invoice-center">
                                                <div class="table-responsive">
                                                    <table class="table table-striped invoice-table" style="font-size:12px;">
                                                        <thead class="bg-dark">
                                                            <tr>
                                                                <th style="background: #cda63f;color: #fff;">Sl.No.</th>
                                                                <th style="background: #cda63f;color: #fff;">Product Name</th>
                                                                 <th style="background: #cda63f;color: #fff;">Modal</th>
                                                                 <th style="background: #cda63f;color: #fff;">Unit</th>
                                                                  <th style="background: #cda63f;color: #fff;">Available Qty</th>
                                                                  <th style="background: #cda63f;color: #fff;">Out Quantity</th>
                                                                     
                                                                   <th style="background: #cda63f;color: #fff;">Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>ABC</td>
                                                                     <td>#0098</td>
                                                                      <td>Kg</td>
                                                                      <td>50</td>
                                                                      <td>20</td>
                                                                     
                                                                       <td><button class="btn btn-sm btn-success" data-toggle="modal" data-target=".bd-example-modal-xls">Edit</button></td>
                                                                </tr>
                                                            </tbody>
                                                            </table>
                                                            </div>
                                                            </div>
                                        </div>
                                    </div>
                                    <!----------------------------WAITING FOR PICUKUP------------------------------------------->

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
                                                            <span class="sale" style="background-color:#cda63f;">Sale</span>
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


                                    <!--------------------- VENDER CANCELLD ORDERS ---------------------------------->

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
                                                            <span class="sale" style="background-color:#cda63f;">Sale</span>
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
                                                                <span> 52.85</span>
                                                                <span class="old-price"> 55.8</span>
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

                                    <!-------------------------- CONFIRMED ORDERS ----------------------------------->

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
                                                            <span class="sale" style="background-color:#cda63f;">Sale</span>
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
                                    <!-------------------------- PENDING ORDERS --------------------------------->
                                    <div class="tab-pane fade" id="venderpendingorders" role="tabpanel" aria-labelledby="venderpendingorders-tab">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>All Order List</h3>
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
                                                            <span class="sale" style="background-color:#cda63f;">Sale</span>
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
                                                                <a class="add" href="#" style="background-color:#cda63f; color:white;">Accept</a>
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
                                    <!--------------------------- PRODUCT LIST TAB-------------------->
                                    <div class="tab-pane fade <?php echo isset($_SESSION['page-redirecttabproductlistsection']) ? $_SESSION['page-redirecttabproductlistsection'] : ''; ?>" id="venderproductlist" role="tabpanel" aria-labelledby="venderproductlist-tab">

                                    <!-- <div class="tab-pane fade <?php echo $_SESSION['page-redirecttabproductlistsection'] ?>" id="venderproductlist" role="tabpanel" aria-labelledby="venderproductlist-tab"> -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>Product List</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="search-bar mb-3">
                                                    <input type="text" id="productSearch" class="form-control" placeholder="Search for products name" style="border-color:#dbdcdc;">
                                                </div>
                                            </div>
                                            <div class="col-lg-3">

                                                
                                            </div>
                                            <input type="hidden" class="shopId" name="shopId" value="<?php echo $venderlogindata['groceryShopDetails']['_id'] ?>">
                                            <input type="hidden" class="selectedCategoryName" name="selectedCategoryName" value="">
                                            
                                            <div class="col-lg-3">
                                                <div class="search-bar mb-3">
                                                    <button class="btn btn-warning searchgroceryproductlists">Search</button>
                                                </div>
                                            </div>
                                            <hr>
                                            <!-- <div class="col-lg-12">
                                                <div class="row">
                                                    <div class="col-lg-3">

                                                    </div>
                                                </div>
                                            </div> -->

                                           

                                        </div>
                                    </div>
                                   
                                    <!---------------------------PRODUCT LIST MODAL-------------------->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Grocery Product</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="<?php echo base_url('website/editgroceryproduct'); ?>" method="POST" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="col-lg-4">
                                                                <label>Product Name </label>
                                                                <input type="text" name="name" class="form-control name">
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Category Name </label>
                                                                <select required class="form-control catgry categoryname" name="category" style="height:50px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                    <option value="" disabled selected>Select Category</option>
                                                                    <?php
                                                                    $selectedVendorType = $venderlogindata['vendorDetails']['vendorType'];
                                                                    if (!empty($categorylist)) {
                                                                        foreach ($categorylist as $value) {
                                                                            if ($value['vendorType'] == $selectedVendorType) { ?>
                                                                                <option value="<?php echo $value['categoryName']; ?>" 
                                                                                    <?php if (isset($selectedCategory) && $selectedCategory == $value['categoryName']) echo 'selected'; ?>>
                                                                                    <?php echo $value['categoryName']; ?>
                                                                                </option>
                                                                    <?php   }
                                                                        }
                                                                    } else { ?>
                                                                        <option disabled>No categories available</option>
                                                                    <?php } ?>
                                                                </select>
                                                                <!--<input type="hidden" class="selectedCategoryName" name="selectedCategoryName" value="">-->
                                                                <!--<input type="hidden" name="categoryy" class="form-control category">-->
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>SubCategory Name </label>
                                                                <select class="form-control subcatg subcategoryname" name="subcategory" style="height:50px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                    <option value="" disabled >Select Subcategory</option>
                                                                </select>
                                                                <!-- <input type="text" name="subcategory" class="form-control subcategory"> -->
                                                            </div>
                                                               <div class="col-lg-4">
                                                                <label>LowCategory Name </label>
                                                                <select class="form-control lowcatg lowcategoryname" name="lowcategory" style="height:50px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                    <option value="" disabled >Select Lowcategory</option>
                                                                </select>
                                                                <!-- <input type="text" name="subcategory" class="form-control subcategory"> -->
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Symbol </label>
                                                                <select required class="form-control symbol" name="symbol">
                                                                    <option value="" disabled >Select Symbol</option>
                                                                    <?php foreach ($symbollist as $value) { ?>
                                                                        <option value="<?php echo $value['symbol']; ?>"><?php echo $value['symbol']; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Tag </label>
                                                                <select required class="form-control tags" name="tags">
                                                                    <option value="" disabled >Select Tag</option>
                                                                    <?php foreach ($taglist as $value) { ?>
                                                                        <option value="<?php echo $value['tag']; ?>"><?php echo $value['tag']; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>SGST</label>
                                                                <input type="number" name="sgst" class="form-control sgst">
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>CGST </label>
                                                                <input type="number" name="cgst" class="form-control cgst">
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Description </label>
                                                                <textarea class="form-control description" name="description" rows="3"></textarea>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Image </label>
                                                                <input type="file" name="images" class="form-control img">
                                                                <img src="" id="img" height="100px" width="100px" class="mt-1 mb-1 img-fluid">
                                                                <input type="hidden" name="productid" class="form-control productid">
                                                                <input type="hidden" name="shopid" class="form-control shopid">
                                                                <input type="hidden" name="active" value="active">
                                                                <input type="hidden" name="showactive" value="show active">
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <div class="dynamic-attributes">

                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4"></div>
                                                            <div class="col-lg-4">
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
                    
                    
                    
                    
                     <!--------------------------- ALL PRODUCT LIST TAB-------------------->
                     <div class="tab-pane fade <?php echo isset($_SESSION['page-redirecttabproductlistsectiontable']) ? $_SESSION['page-redirecttabproductlistsectiontable'] : ''; ?>" id="venderallproductlist" role="tabpanel" aria-labelledby="venderallproductlist-tab">

                                    <!-- <div class="tab-pane fade <?php echo $_SESSION['page-redirecttabproductlistsectiontable'] ?>" id="venderallproductlist" role="tabpanel" aria-labelledby="venderallproductlist-tab"> -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                                                    <h3>All Product List</h3>
                                                </div>
                                            </div>
                                            
                                           
                                            <hr>
                                            
                                            
                                          
                                           <style>
                                              input {
                                                border: 1px solid #ececec;
                                                border-radius: 10px;
                                                
                                                box-shadow: none;
                                                padding-left: 20px;
                                                
                                                font-size: unset; /* Removes the font-size from external CSS */
                                                        /* Resets the width width: unset; */
                                                    height: unset;
                                                                                        }
 
                                              
                                           </style>
                                           <div class="col-lg-12"> <hr></div>
                                                 <div class="col-lg-12 col-md-12">
                                                           <div class="invoice-center">
                                                <div class="table-responsive">
                                                    <table class="table table-striped invoice-table" style="font-size:12px;">
                                                        <thead class="bg-active">
                                                            <tr class="text-center">
                                                                <th>Sl. No.</th>
                                                                <th class="text-center">Menu ON / OFF  </th>
                                                                <th class="text-center">Product Name</th>
                                                                <th class="text-center">Brand Name  </th>
                                                                <th class="text-center">Model</th>
                                                                  <th class="text-right">HSN Code</th>
                                                                   <th class="text-right">Description</th>
                                                                   <th class="text-right">GST</th>
                                                                    <th class="text-center">Tag</th>
                                                                    <!-- <th class="text-center">Image </th> -->
                                                                     <th class="text-center">Color </th>
                                                                    <th class="text-center">Rate </th>
                                                                    <th class="text-center">Discount </th>
                                                                     <th class="text-center">Date </th>
                                                                 <!--    <th class="text-center">Sgst & Cgst   </th>-->
                                                                 <!--<th class="text-center">Description </th>-->
                                                                
                                                                <th class="text-center">Action </th>
                                                            </tr>
                                                        </thead>
                                                         <tbody id="showlist">
                                                <?php if (!empty($groceryproductlist)) {
                                                    $i = 0;
                                                    foreach ($groceryproductlist as $value) {
                                                        $i++; ?>
                                                    <tr class="predata">
                                                        <td><?php echo $i;?></td>
                                                        <td class="text-center">
                                                            
                                                             <div class="checkbox-wrapper-34">
                                                                    <input 
                                                                        class='tgl tgl-ios updproductrecommend' 
                                                                        id='toggle-34-<?php echo $value['id']; ?>' 
                                                                        value="true" 
                                                                        name="status" 
                                                                        <?php if ($value['isAvailable'] == true) { echo 'checked'; } ?> 
                                                                        data-id="<?php echo $value['id']; ?>" 
                                                                        type='checkbox'>
                                                                    <label class='tgl-btn' for='toggle-34-<?php echo $value['id']; ?>'></label>
                                                                </div>



                                                            
                                                           </td>
                                                        
                                                        <td class="text-center"><?php echo $value['category']?></td>
                                                         <td class="text-center"><?php echo $value['brandName']?></td>
                                                         <td class="text-center"><?php echo $value['model']?></td>
                                                          <td class="text-center"><?php echo $value['hsn_code']?></td>
                                                           <td class="text-center"><?php echo $value['description']?></td>
                                                           
                                                            <td class="text-center"><?php echo $value['cgst']?></td>
                                                            <td class="text-center"><?php echo $value['tagName']?></td>
                                                             <td class="text-center"><?php echo $value['color']?></td>
                                                             <td class="text-center"><?php echo $value['rate']?></td>
                                                             <td class="text-center"><?php echo $value['discount']?></td>
                                                             <td class="text-center"><?php echo $value['added_on']?></td>
                                                        
                                                       
                                                     
                                                  
                                                          
                                                       <!--<td class="text-center">-->
                                                       <!-- <select style="width: 100px;  border: 1px solid black; " data-id = "<?php echo $value['_id'];?>" data-keys = "<?php echo $keys; ?>" class="updproducttags" name="tags[]">-->
                                                       <!--     <option value="">Select Option</option>-->
                                                       <!--     <option  <?php if($value['tags'][0]=='Bestseller'){ echo 'selected="selected"'; }?> value="Bestseller">BestSeller</option>-->
                                                       <!--     <option <?php if($value['tags'][0]=='Must Try'){ echo 'selected="selected"'; }?> value="Must Try">Must Try</option>-->
                                                       <!--      <option <?php if($value['tags'][0]=='Popular'){ echo 'selected="selected"'; }?> value="Popular">Popular</option>-->
                                                       <!--      <option <?php if($value['tags'][0]=='Top Seller'){ echo 'selected="selected"'; }?> value="Top Seller">Top Seller</option>-->
                                                       <!--      <option <?php if($value['tags'][0]=='Top Rated'){ echo 'selected="selected"'; }?> value="Top Rated">Top Rated</option>-->
                                                       <!-- </select>-->
                                                       <!--</td>-->
                                                        <!--<td class="text-center"><?php echo $value['category'];?></td>-->
                                                        <!--<td class="text-center"><?php echo $value['subCategory'];?></td>-->
                                                        <!-- <td class="text-center"><?php echo $value['lowCategory'];?></td>-->
                                                    
                                                     
                                                       
                                                        <td>
                                                           
                                                             <div class="add-cart">
                                                                <button type="button" class="btn btn-sm btn-success edit" data-toggle="modal" style="font-size:12px;" data-target="#exampleModaltable"
                                                                    data-productid="<?= $value['id']; ?>"
                                                                    data-category="<?= $value['category']; ?>"
                                                                    data-brandName="<?= $value['brandName']; ?>"
                                                                     data-model="<?php if(!empty($value['model'])){ echo $value['model']; } ?>"
                                                                    
                                                                    data-description="<?= $value['description']; ?>"
                                                                    data-cgst="<?= $value['cgst']; ?>"
                                                                    data-tagName="<?= $value['tagName']; ?>"
                                                                    data-color="<?= $value['color']; ?>"
                                                                    data-rate="<?= $value['rate']; ?>"
                                                                    data-discount="<?= $value['discount']; ?>"
                                                                    data-added_on="<?= $value['added_on']; ?>">
                                                                    Edit
                                                                </button>
                                                                <button type="button" data-id = "<?php echo $value['id']; ?>" style="background: red;font-sixe:12px;" class="btn btn-sm btn-danger deleteproduct">Delete</button>
                                                             </div>     
                                                        </td>
                                                    </tr>       
                                      
                                                <?php }
                                                } ?>
                                                </tbody>
                                                <tbody class="product_listhide"></tbody>
                                            </table>
                                            </div>
                                             </div>
                                    </div>
                                            <!--</div>-->

                                        </div>
                                    </div>
                                    
                                    <!--------------------------- ALL PRODUCT LIST MODAL-------------------->
                                    <div class="modal fade" id="exampleModaltable" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Grocery Product TABLE</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="<?php echo base_url('website/editgroceryproducttable'); ?>" method="POST" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="col-lg-4">
                                                                <label>Product Name </label>
                                                                <input type="text" name="name" class="form-control name">
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Category Name </label>
                                                                <select required class="form-control catgry categoryname" name="category" style="height:50px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                    <option value="" disabled selected>Select Category</option>
                                                                    <?php
                                                                    $selectedVendorType = $venderlogindata['vendorDetails']['vendorType'];
                                                                    if (!empty($categorylist)) {
                                                                        foreach ($categorylist as $value) {
                                                                            if ($value['vendorType'] == $selectedVendorType) { ?>
                                                                                <option value="<?php echo $value['categoryName']; ?>" 
                                                                                    <?php if (isset($selectedCategory) && $selectedCategory == $value['categoryName']) echo 'selected'; ?>>
                                                                                    <?php echo $value['categoryName']; ?>
                                                                                </option>
                                                                    <?php   }
                                                                        }
                                                                    } else { ?>
                                                                        <option disabled>No categories available</option>
                                                                    <?php } ?>
                                                                </select>
                                                                <!--<input type="hidden" class="selectedCategoryName" name="selectedCategoryName" value="">-->
                                                                <!--<input type="hidden" name="categoryy" class="form-control category">-->
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>SubCategory Name </label>
                                                                <select class="form-control subcatg subcategoryname" name="subcategory" style="height:50px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                    <option value="" disabled >Select Subcategory</option>
                                                                </select>
                                                                <!-- <input type="text" name="subcategory" class="form-control subcategory"> -->
                                                            </div>
                                                               <div class="col-lg-4">
                                                                <label>LowCategory Name </label>
                                                                <select class="form-control lowcatg lowcategoryname" name="lowcategory" style="height:50px; border:1px solid #f0e9ff; border-radius:10px;">
                                                                    <option value="" disabled >Select Lowcategory</option>
                                                                </select>
                                                                <!-- <input type="text" name="subcategory" class="form-control subcategory"> -->
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Symbol </label>
                                                                <select required class="form-control symbol" name="symbol">
                                                                    <option value="" disabled >Select Symbol</option>
                                                                    <?php foreach ($symbollist as $value) { ?>
                                                                        <option value="<?php echo $value['symbol']; ?>"><?php echo $value['symbol']; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Tag </label>
                                                                <select required class="form-control tags" name="tags">
                                                                    <option value="" disabled >Select Tag</option>
                                                                    <?php foreach ($taglist as $value) { ?>
                                                                        <option value="<?php echo $value['tag']; ?>"><?php echo $value['tag']; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>SGST</label>
                                                                <input type="number" name="sgst" class="form-control sgst">
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>CGST </label>
                                                                <input type="number" name="cgst" class="form-control cgst">
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Description </label>
                                                                <textarea class="form-control description" name="description" rows="3"></textarea>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <label>Image </label>
                                                                <input type="file" name="images" class="form-control img">
                                                                <img src="" id="img" height="100px" width="100px" class="mt-1 mb-1 img-fluid">
                                                                <input type="hidden" name="productid" class="form-control productid">
                                                                <input type="hidden" name="shopid" class="form-control shopid">
                                                                <input type="hidden" name="active" value="active">
                                                                <input type="hidden" name="showactive" value="show active">
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <div class="dynamic-attributes">

                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4"></div>
                                                            <div class="col-lg-4">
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
                                            products.forEach(function(product) {
                                                const productName = product.querySelector('.product-categoryname').innerText.toLowerCase();
                                                if (productName.includes(searchQuery)) {
                                                    product.style.display = '';
                                                } else {
                                                    product.style.display = 'none';
                                                }
                                            });
                                            products.forEach(function(product) {
                                                const productName = product.querySelector('.product-subcategoryname').innerText.toLowerCase();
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
            $(document).ready(function() {
                $('body').on('click', '.addrowlink', function() {
             
                html = '<div id="nn"><hr style="border-color:#cda63f;"><div class="row">';
                html += ' <div class="col-md-3">';
                html += ' <label style="margin-bottom: 0;">Attributes<span style="color:red">*</span></label>';
                html += ' <input type="text" class="form-control" name="attribute[]"  placeholder="Attributes" style="border-color:#dbdcdc;"></input>';
                html += '</div>';

                html += '<div class="col-md-3">';
                html += '<label style="margin-bottom: 0;">Unit<span style="color:red">*</span></label>';
                html += '<select required class="form-control" name="unit[]" style="height:50px;>';
                html += '<option value="" selected>Select Unit</option>';
                <?php if (!empty($unitlist)) { ?>
                    <?php foreach ($unitlist as $valueeeeee) { ?>
                        html += '<option value="<?php echo $valueeeeee['unit']; ?>"><?php echo $valueeeeee['unit']; ?></option>';
                    <?php } ?>
                <?php } ?>

                html += '</select>';
                html += '</div>';

                html += ' <div class="col-md-2">';
                html += ' <label style="margin-bottom: 0;">Amount<span style="color:red">*</span></label>';
                html += ' <input type="number" class="form-control" name="amount[]"  placeholder="In rupees" style="border-color:#dbdcdc;"></input>';
                html += '</div>';

                html += ' <div class="col-md-2">';
                html += ' <label style="margin-bottom: 0;">Color<span style="color:red">*</span></label>';
                html += ' <input class="form-control" name="color[]" type="text" placeholder="Color" style="border-color:#dbdcdc;" />';
                html += '</div>';

                html += '  <div class="col-md-2">';
                html += ' <br>';
                html += '<button class="btn btn-sm btn-danger deletelinkrow" type="button">Delete</button>';
                html += '</div>';
                html += ' </div></div>';
                $('#link').append(html);



            });

            $('body').on('click', '.deletelinkrow', function() {
                $(this).closest('#nn').remove();
            });
            });
        </script>


    <?php include 'footer.php'; ?>
    <?php include 'footerlink.php' ?>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
   
    
    
    <!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <script>
    $(document).ready(function(){
        $('body').on('change', '.catsname', function() {
    let categoryName = $(this).val();
    let hsncode = $(this).find(':selected').attr('data-hsn');
    $('.hsncode').val(hsncode);
    
    $.ajax({
        method: "post",
        url: "<?php echo base_url('website/getbrandbyproduct') ?>",
        data: { 'categoryname': categoryName },
        success: function(data) {
            let branddetails = JSON.parse(data);
            $('.branddetails').empty().append('<option value="" disabled selected>Select Brand</option>');

            if (branddetails.length > 0) {
                $.each(branddetails, function(index, brand) {
                    $('.branddetails').append('<option value="' + brand.id + '" data-id="' + brand.id + '">' + brand.brandName + '</option>');
                });
            }

            $('.branddetails').trigger('change');
            $('.modeldetails').empty().append('<option value="" disabled selected>Select Model</option>'); // Clear models when category changes
        },
        error: function() {
            alert("Failed to fetch brand. Please try again.");
        }
    });
});

$('body').on('change', '.branddetails', function() {
    let brnd = $(this).val();
    let cat = $('.catsname').val();
    
    $.ajax({
        method: "post",
        url: "<?php echo base_url('website/getmodelbybrnad') ?>",
        data: { 'categoryname': cat, 'brandid': brnd },
        success: function(response) {
            let modeldetails = JSON.parse(response);

            $('.modeldetails').empty().append('<option value="" disabled selected>Select Model</option>');

            if (modeldetails.modelName && modeldetails.modelName.length > 0) {
                let modelList = JSON.parse(modeldetails.modelName);
                $.each(modelList, function(index, model) {
                    $('.modeldetails').append('<option value="' + model + '" data-id="' + model + '">' + model + '</option>');
                });
            }

            $('.modeldetails').trigger('change');
        },
        error: function() {
            alert("Failed to fetch models. Please try again.");
        }
    });
});






            $('body').on('change','.categorynamesss',function(){
                
                        
                let categoryName = $(this).val();
                
                
                let selectedOption = $(this).find('option:selected').text().trim();
                $('.selectedCategoryName').val(selectedOption);

                    $.ajax({
                        method: "post",
                        url: "<?php echo base_url('website/getsubcategoryajax') ?>",
                        data: {
                            'categoryname': categoryName
                        },
                        success: function(data) {
                            let subcategoryData = JSON.parse(data);
                            console.log("PANKAJ MANI TIWARI",subcategoryData)
                            let subcategoryList = subcategoryData.subcategorylist;
                            

                            $('.subcategoryname').empty();
                            $('.subcategoryname').append('<option value="" disabled>Select Subcategory</option>');

                            $.each(subcategoryList, function(index, subcategory) {
                                $('.subcategoryname').append(
                                    '<option value="' + subcategory.subcategoryName + '" data-subcategoryNames="' + subcategory.subcategoryName + '">' + subcategory.subcategoryName + '</option>'
                                );
                                
                            });
                            
                        },
                        error: function() {
                            alert("Failed to fetch subcategories. Please try again.");
                        }
                    });
            }); 

            $('.subcategoryname').change(function() {
               
               let subcategoryNames = $(this).find('option:selected').data('subcategoryNames'); 
              
             alert(subcategoryNames)
               let selectedOption = $(this).find('option:selected').text().trim();
               $('.selectedsubCategoryName').val(selectedOption);

               $.ajax({
                   method: "post",
                //    url: "php echo base_url('website/getlowcategoryajax') ?>",
                   url: "<?php echo base_url('website/getproductnamebysubcategory') ?>",
                   data: {
                       'subcategoryName': subcategoryName
                   },
                   success: function(data) {
                    alert(data)
                       let lowcategoryData = JSON.parse(data);
                       console.log("PANKAJ",lowcategoryData);
                       let lowcategoryList = lowcategoryData.lowcategorylist;
                    

                       $('.lowcategoryname').empty();
                       $('.lowcategoryname').append('<option value="" disabled>Select Lowcategory</option>');

                       $.each(lowcategoryList, function(index, lowcategory) {
                           $('.lowcategoryname').append(
                               '<option value="' + lowcategory.lowcategoryName + '">' + lowcategory.lowcategoryName + '</option>'
                           );
                          
                       });
                     
                   },
                   error: function() {
                       alert("Failed to fetch subcategories. Please try again.");
                   }
               });
           }); 
    })
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script>
        





        $(document).ready(function() {
            $('.product_listhide').hide();

            $('body').on('change','.categorynamesss',function(){
           
                
                    let categoryName = $(this).val();
                    alert(categoryName);
                    
                    let selectedOption = $(this).find('option:selected').text().trim();
                    $('.selectedCategoryName').val(selectedOption);

                        $.ajax({
                            method: "post",
                            url: "<?php echo base_url('website/getsubcategoryajax') ?>",
                            data: {
                                'categoryname': categoryName
                            },
                            success: function(data) {
                                let subcategoryData = JSON.parse(data);
                                console.log("PANKAJ MANI TIWARI",subcategoryData)
                                let subcategoryList = subcategoryData.subcategorylist;
                                

                                $('.subcategoryname').empty();
                                $('.subcategoryname').append('<option value="" disabled>Select Subcategory</option>');

                                $.each(subcategoryList, function(index, subcategory) {
                                    $('.subcategoryname').append(
                                        '<option value="' + subcategory.subcategoryName + '" data-id="' + subcategory._id + '">' + subcategory.subcategoryName + '</option>'
                                    );
                                    
                                });
                                
                            },
                            error: function() {
                                alert("Failed to fetch subcategories. Please try again.");
                            }
                        });
              }); 



             
            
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
            
            
            $('body').on('keyup','.updpackingcharge',function(){
                let keys = $(this).data('keys');
                let id = $(this).data('id');
                let packingcharge = $(this).val();
                 $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updatepackingcharge') ?>",
                    data: {
                        'keys': keys,
                        'id':id,
                        'packingcharge':packingcharge
                    },
                    success: function(result) {
                      console.log("PANKAJMANITIWARI",result);
                      
                    },
                    error: function() {
                        alert("Failed to fetch subcategories. Please try again.");
                    }
                });
                
            })
            
            $('body').on('keyup','.updproductqty',function(){
                let keys = $(this).data('keys');
                let id = $(this).data('id');
                let qty = $(this).val();
                 $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updateproductqty') ?>",
                    data: {
                        'keys': keys,
                        'id':id,
                        'qty':qty
                    },
                    success: function(result) {
                      console.log("PANKAJMANITIWARI",result);
                      
                    },
                    error: function() {
                        alert("Failed to fetch subcategories. Please try again.");
                    }
                });
                
            })
            
              $('body').on('click','.deleteproduct',function(){
                let id = $(this).data('id');
               
                if(confirm('Are You Sure')==true){
                    $.ajax({
                    method: "get",
                    url: "<?php echo base_url('website/venderproductlistdelete?productid_id='+id); ?>",
                    
                    success: function(result) {
                     alert("delete successfully");
                     location.reload();
                      
                    },
                    error: function() {
                        alert("Failed to delete product. Please try again.");
                    }
                });
                }
                    
                });
            
            $('body').on('click', '.message', function () {
                setTimeout(() => {
                      swal('Sinfokart!', 'All Data Updated', 'success');
                    // alert('All Data Updated');
                }, 2000); // Correct function name
            });
            
             $('body').on('keyup','.updproductunit',function(){
                let keys = $(this).data('keys');
                let id = $(this).data('id');
                let unit = $(this).val();
                 $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updateproductunit') ?>",
                    data: {
                        'keys': keys,
                        'id':id,
                        'unit':unit
                    },
                    success: function(result) {
                      console.log("PANKAJMANITIWARI",result);
                      
                    },
                    error: function() {
                        alert("Failed to fetch subcategories. Please try again.");
                    }
                });
                
            })
            
            $('body').on('keyup','.updproductamount',function(){
                let keys = $(this).data('keys');
                let id = $(this).data('id');
                let amount = $(this).val();
                 $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updateproductamount') ?>",
                    data: {
                        'keys': keys,
                        'id':id,
                        'amount':amount
                    },
                    success: function(result) {
                      console.log("PANKAJMANITIWARI",result);
                      
                    },
                    error: function() {
                        alert("Failed to fetch subcategories. Please try again.");
                    }
                });
                
            })
            
            $('body').on('change','.updproductsymbol',function(){
                let keys = $(this).data('keys');
                let id = $(this).data('id');
                let symbol = $(this).val();
                 $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updateproductsymbol') ?>",
                    data: {
                        'keys': keys,
                        'id':id,
                        'symbol':symbol
                    },
                    success: function(result) {
                      console.log("PANKAJMANITIWARI",result);
                      
                    },
                    error: function() {
                        alert("Failed to fetch Symbol. Please try again.");
                    }
                });
                
            })
            
             $('body').on('change','.updproducttags',function(){
                
                let id = $(this).data('id');
                let tags = $(this).val();
                   let keys = $(this).data('keys');
               
                 $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updateproducttags') ?>",
                    data: {
                        'id':id,
                        'tag':tags,
                         'keys': keys,
                    },
                    success: function(result) {
                      console.log("PANKAJMANITIWARI",result);
                      
                    },
                    error: function() {
                        alert("Failed to fetch Symbol. Please try again.");
                    }
                });
                
            })
 
            
            $('body').on('change', '.updproductrecommend', function () {
                let id = $(this).data('id');
                let isChecked = $(this).prop('checked');
                let isAvailable = isChecked ? 'true' : 'false';

                console.log("Checkbox ID:", id, "Checked:", isChecked);

                $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/updateproductrecommend') ?>",
                    data: {
                        'id': id,
                        'isAvailable': isAvailable,
                    },
                    success: function (result) {
                        $('.searchgroceryproductlisttable').trigger('click');
                    },
                    error: function () {
                        alert("Failed to fetch Symbol. Please try again.");
                    }
                });
            });
 

            $('body').on('click', '.deleterow', function() {
                $(this).closest('#mm').remove();
            });

           
            
             
            
           
            
            
          
            

            // $('.filtercategoryname').change(function() {
                $('body').on('change','.filtercategoryname',function(){
                
                let categoryName = $(this).val();
               
               
                // let selectedOption = $(this).find('option:selected').text().trim();
                // $('.selectedCategoryName').val(selectedOption);

                $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/getsubcategoryajax') ?>",
                    data: {
                        'categoryname': categoryName
                    },
                    success: function(data) {
                        let subcategoryData = JSON.parse(data);
                        let subcategoryList = subcategoryData.subcategorylist;


                        $('.filtersubcategory').empty();
                        $('.filtersubcategory').append('<option value="" disabled>Select Subcategory</option>');

                        $.each(subcategoryList, function(index, subcategory) {
                            
                            $('.filtersubcategory').append(
                                '<option value="' + subcategory.subcategoryName + '">' + subcategory.subcategoryName + '</option>'
                            );
                        });
                        
                         let sessionSubcategory = "<?php echo addslashes($_SESSION['subcatname']); ?>";
                        $('.filtersubcategory').val(sessionSubcategory).trigger('change');
                        
                        
                        
                        if ($('.searchgroceryproductlisttable').length) {
                            console.log('Element found, triggering click...');
                            $('.searchgroceryproductlisttable').trigger('click');
                        } else {
                            console.log('Element not found.');
                        }
                        
                        
                        
                        
                      
                    },
                    error: function() {
                        alert("Failed to fetch subcategories. Please try again.");
                    }
                });
            });
            
            
              $('body').on('change','.filtercategorynamefirst',function(){
                
                let categoryName = $(this).val();
               
               
                // let selectedOption = $(this).find('option:selected').text().trim();
                // $('.selectedCategoryName').val(selectedOption);

                $.ajax({
                    method: "post",
                    url: "<?php echo base_url('website/getsubcategoryajax') ?>",
                    data: {
                        'categoryname': categoryName
                    },
                    success: function(data) {
                        let subcategoryData = JSON.parse(data);
                        let subcategoryList = subcategoryData.subcategorylist;


                        $('.filtersubcategoryfirst').empty();
                        $('.filtersubcategoryfirst').append('<option value="" disabled>Select Subcategory</option>');

                        $.each(subcategoryList, function(index, subcategory) {
                            
                            $('.filtersubcategoryfirst').append(
                                '<option value="' + subcategory.subcategoryName + '">' + subcategory.subcategoryName + '</option>'
                            );
                        });
                        
                         let sessionSubcategory = "<?php echo addslashes($_SESSION['subcatename']); ?>";
                        $('.filtersubcategoryfirst').val(sessionSubcategory).trigger('change');
                        
                        
                        
                        if ($('.searchgroceryproductlists').length) {
                            console.log('Element found, triggering click...');
                            $('.searchgroceryproductlists').trigger('click');
                        } else {
                            console.log('Element not found.');
                        }
                        
                        
                        
                        
                      
                    },
                    error: function() {
                        alert("Failed to fetch subcategories. Please try again.");
                    }
                });
            });
            
                $('.filtercategoryname').val("<?php echo addslashes($_SESSION['catname']); ?>").trigger('change');
            $('.filtercategorynamefirst').val("<?php echo addslashes($_SESSION['catename']); ?>").trigger('change');

          

            $('.searchgroceryproductlists').on('click', function() {
                // var category = $('.selectedCategoryName').val();
                 var category = $('.filtercategorynamefirst').val();
             
                var subcategory = $('#subcategoryname').val();
               
                var shopId = $('.shopId').val();

                $.ajax({
                    url: '<?php echo base_url('website/getgroceryproductlistserchbyfirst') ?>',
                    type: 'GET',
                    data: {
                        category: category,
                        subcategory: subcategory,
                        shopId: shopId
                    },
                    success: function(result) {
                        console.log("PANKAJ",result)
                        $('.product_list').html('');


                        let prod_list = JSON.parse(result)['groceryproductlist'];
                        product_html = '';
                        let base = 'https://Sinfokartapp.brightcodeapp.com/';
                        for (let i = 0; i < prod_list.length; i++) {

                            product_html += `<div class="col-lg-3 col-md-6 product-item" style="margin:5px; width:24%;">
                                                            <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                                                <div class="product-img-action-wrap">
                                                                    <div class="product-img product-img-zoom">
                                                                        <a href="<?php echo base_url('website/venderaccountdetails') ?>">
                                                                            <img class="default-img" src="${base+prod_list[i]['displayImages'][0]}" alt="" style="padding-top:15px" />
                                                                        </a>
                                                                    </div>
                                                                    <div class="product-badges product-badges-position product-badges-mrg">
                                                                        <span class="sale" style="background-color:#cda63f;">${prod_list[i]['tags'][0]}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="product-content-wrap">
                                                                    <div class="product-category">
                                                                        <a href="<?php echo base_url('website/venderaccountdetails') ?>">${prod_list[i]['category']}</a>
                                                                    </div>
                                                                    <h2 class="product-name">${prod_list[i]['subCategory']}</h2>
                                                                      
                                                                    <h2>${prod_list[i]['name']}</h2>
                                                                    <div class="product-rate-cover"></div>
                                                                    <div class="product-card-bottom" style="margin-top:-10px;">
                                                                        <div class="product-price">
                                                                            <span>${prod_list[i]['attributes'][0]['amount']}</span>
                                                                        </div>
                                                                    </div>
                                                                    <h2>Details: ${prod_list[i]['description']}</h2>
                                                                    <div class="product-card-bottom">
                                                                        <div class="add-cart">
                                                                         <button type="button" class="btn btn-sm btn-success edit" data-toggle="modal" data-target="#exampleModal"
    data-productid="${prod_list[i]._id}"
    data-name="${prod_list[i].name}"
    data-category="${prod_list[i].category}"
    data-subcategory="${prod_list[i].subCategory}"
    data-lowcategory="${prod_list[i].lowCategory}"
    data-shopid="${prod_list[i].shopId}"
    data-symbol="${prod_list[i].symbol}"
    data-description="${prod_list[i].description}"
    data-sgst="${prod_list[i].SGST}"
    data-cgst="${prod_list[i].CGST}"
    data-tags="${prod_list[i].tags[0]}"
    data-image="${prod_list[i].displayImages[0]}"
    data-attributes='${JSON.stringify(prod_list[i].attributes)}'>
    Edit
</button>
                                                                        </div>
                                                                        <div class="add-cart">
                                                                        <a class="add" href="http://localhost/ashok2024/Sinfokart/website/venderproductlistdelete?productid_id=${prod_list[i]['_id']}&active=active&showactive=show active" style="background-color:#ff6600; color:white;">Delete</a>

                                                                             </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>`;


                        }
                        $('.product_list').html(product_html);
                    },
                    error: function(error) {
                        console.log('Error fetching data:', error);
                    }
                });
            });
            
            
            
            
            
            
            
            $('.searchgroceryproductlisttable').on('click', function () {
                var name = $('.filterproductname').val();
                   
                var category = $('.getcategorydata').val();
                var subcategory = $('.getsubcategorydata').val();
                var shopId = $('.shopId').val();
                

    $.ajax({
        url: '<?php echo base_url('website/getgroceryproductlistserchby') ?>',
        type: 'GET',
        data: {
            name:name,
            category: category,
            subcategory: subcategory,
            shopId: shopId
        },
        success: function (result) {
            console.log("PANKAJ", result);

            $('.product_listtable').html('');
            $('#showlist').hide();
            $('#showlist').css('display', 'none');

            let prod_list = JSON.parse(result)['groceryproductlist'];
            let product_html = '';
            let base = 'https://Sinfokartapp.brightcodeapp.com/';

            for (let i = 0; i < prod_list.length; i++) {
                let product = prod_list[i];

                product_html += `<tr class="predata">
                    <td>${i+1}</td>
                    <td class="text-center">
           <div class="checkbox-wrapper-34">
                <input 
                    class='tgl tgl-ios updproductrecommend' 
                    id='toggle-34-${product._id}' 
                    value="true" 
                    name="status" 
                    ${product.isAvailable ? 'checked' : ''} 
                    data-id="${product._id}" 
                    type='checkbox'>
                <label class='tgl-btn' for='toggle-34-${product._id}'></label>
            </div>
        </td>
                    <td class="text-center">${product.name}</td>
                    <td class="text-center">
                        <select style="width: 100px; border: 1px solid black; box-sizing: border-box;" data-id="${product._id}" data-keys="${i}" class="updproductsymbol" name="symbol[]">
                            <option value="">Select Option</option>
                            <option ${product.symbol === 'Veg' ? 'selected' : ''} value="Veg">Veg</option>
                            <option ${product.symbol === 'Non-Veg' ? 'selected' : ''} value="Non-Veg">Non-Veg</option>
                            <option ${product.symbol === 'Egg' ? 'selected' : ''} value="Egg">Egg</option>
                            <option ${product.symbol === 'Pure Veg' ? 'selected' : ''} value="Pure Veg">Pure Veg</option>
                        </select>
                    </td>`;

                if (product.attributes && product.attributes.length > 0) {
    // Quantity
    product_html += `<td class="text-center">`;
    product.attributes.forEach((attr, keys) => {
        product_html += `
            <input type="text" value="${attr.qty}" 
                data-id="${product._id}" 
                data-keys="${keys}" 
                class="updproductqty" 
                name="qty[]"
                style="margin-bottom: 5px; width: 60px;">`;
    });
    product_html += `</td>`;

    // Unit
    product_html += `<td class="text-right">`;
    product.attributes.forEach((attr, keys) => {
        product_html += `
            <input type="text" value="${attr.unit}" 
                data-id="${product._id}" 
                data-keys="${keys}" 
                class="updproductunit" 
                name="unit[]"
                style="margin-bottom: 5px; width: 60px;">`;
    });
    product_html += `</td>`;

    // Amount
    product_html += `<td class="text-right">`;
    product.attributes.forEach((attr, keys) => {
        product_html += `
            <input type="text" value="${attr.amount}" 
                data-id="${product._id}" 
                data-keys="${keys}" 
                class="updproductamount" 
                name="amount[]"
                style="margin-bottom: 5px; width: 60px;">`;
    });
    product_html += `</td>`;

    // Packing Charge
    product_html += `<td class="text-center">`;
    product.attributes.forEach((attr, keys) => {
        product_html += `
            <input type="text" value="${attr.packingcharge}" 
                data-id="${product._id}" 
                data-keys="${keys}" 
                class="updpackingcharge" 
                name="packingcharge[]"
                style="margin-bottom: 5px; width: 60px;">`;
    });
    product_html += `</td>`;
}


                product_html += `
                    <td class="text-center">
                        <img class="img-fluid" src="${base + product.displayImages[0]}" alt="" style="padding-top:15px; max-width: 100%; height: auto;" />
                        <input type="file" class="form-control" />
                    </td>
                    <td class="text-center">
                        <select style="width: 100px; border: 1px solid black;" data-id="${product._id}" data-keys="${i}" class="updproducttags" name="tags[]">
                            <option value="">Select Option</option>
                            <option ${product.tags.includes('Bestseller') ? 'selected' : ''} value="Bestseller">BestSeller</option>
                            <option ${product.tags.includes('Must Try') ? 'selected' : ''} value="Must Try">Must Try</option>
                            <option ${product.tags.includes('Popular') ? 'selected' : ''} value="Popular">Popular</option>
                            <option ${product.tags.includes('Top Seller') ? 'selected' : ''} value="Top Seller">Top Seller</option>
                            <option ${product.tags.includes('Top Rated') ? 'selected' : ''} value="Top Rated">Top Rated</option>
                        </select>
                    </td>
                    <td class="text-center">${product.category}</td>
                    <td class="text-center">${product.subCategory}</td>
                    <td class="text-center">${product.lowCategory}</td>
                   
                    <td>
                        <div class="add-cart">
                            <button type="button" class="btn btn-sm btn-success edit" data-toggle="modal" style="font-size:12px;" data-target="#exampleModaltable"
                                data-productid="${product._id}" 
                                data-name="${product.name}" 
                                data-category="${product.category}" 
                                data-subcategory="${product.subCategory}" 
                                data-lowCategory="${product.lowCategory || ''}" 
                                data-shopid="${product.shopId}" 
                                data-symbol="${product.symbol}" 
                                data-description="${product.description}" 
                                data-sgst="${product.SGST}" 
                                data-cgst="${product.CGST}" 
                                data-tags="${product.tags[0]}" 
                                data-image="${product.displayImages[0]}" 
                                data-attributes='${JSON.stringify(product.attributes)}'>Edit
                            </button>
                            
                            
                            <button type="button" data-id = "${product._id}" style="background: red;font-sixe:12px;" class="btn btn-sm btn-danger deleteproduct">Delete</button>
                        </div>
                    </td>
                </tr>`;
            }
            // $('.product_listhide').css('display', 'block');
            $('.product_listhide').show().html(product_html);
        },
        error: function (error) {
            console.log('Error fetching data:', error);
        }
    });
});
    
            function addDynamicAttribute(qty = '', unit = '', amount = '', packingcharge = '') {

                $('.dynamic-attributes .row .action-buttons').remove();

                const index = $('.dynamic-attributes .row').length + 1;

                $('.dynamic-attributes').append(`
        <div class="row dynamic-attribute-row" style="border:1px solid #dadfe3; border-radius:10px; padding:17px; margin:5px;">
        
          <div class="col-lg-3">
            <label>Quantity ${index}</label>
            <input type="text" name="qty[]" class="form-control qty" value="${qty}">
          </div>
    <div class="col-lg-3">
    <label>Unit ${index}</label>
    
    <!-- Hidden Input Field -->
    <input type="text" class="form-control unit" value="${unit}" style="display: none;" oninput="updateSelect(this)">

    <!-- Select Box -->
    <select required class="form-control" name="unit[]" style="height:63px;">
        <!-- Placeholder for dynamic option -->
        <option value="${unit}">${unit}</option> <!-- This will be hidden initially -->
       
        <?php foreach ($unitlist as $value) { ?>
            <option value="<?php echo $value['unit']; ?>"><?php echo $value['unit']; ?></option>
        <?php } ?>
    </select>
</div>
          <div class="col-lg-3">
            <label>Amount ${index}</label>
            <input type="text" name="amount[]" class="form-control amount" value="${amount}" style="margin-bottom: 8px;">
          </div>
          <div class="col-lg-2">
            <label>Packing Charge ${index}</label>
            <input type="text" name="packingcharge[]" class="form-control packingcharge" value="${packingcharge}" style="margin-bottom: 8px;">
          </div>
          
          <div class="col-lg-1 action-buttons">
          
            <button type="button" class="btn btn-danger remove-attribute" style="margin-top:-10px; background-color:red;">-</button><br><br>

             <button type="button" class="btn btn-warning add-attribute">+</button>
          </div>
          
          
        </div><br>
      `);
            }

            $('body').on('click', '.edit', function() {
                // alert($(this).data('symbol'))
                $('.productid').val($(this).data('productid'));
                $('.name').val($(this).data('name'));
                $('.catgry').val($(this).data('category'));
                $('.subcategory').val($(this).data('subcategory'));
                 $('lowcategory').val($(this).data('lowcategory'));
                $('.shopid').val($(this).data('shopid'));
                $('.symbol').val($(this).data('symbol'));
                $('.tags').val($(this).data('tags'));
                $('.sgst').val($(this).data('sgst'));
                $('.cgst').val($(this).data('cgst'));
                $('.description').val($(this).data('description'));
                var url = "<?php echo 'https://Sinfokartapp.brightcodeapp.com/'; ?>" + $(this).data('image');
                $('#img').attr("src", url);


                $('.dynamic-attributes').html('');


                let data_attributes = $(this).attr('data-attributes');
                console.log(data_attributes);
                let parse_data = JSON.parse(data_attributes);


                for (let i = 0; i < parse_data.length; i++) {
                    addDynamicAttribute(parse_data[i]['qty'], parse_data[i]['unit'], parse_data[i]['amount'], parse_data[i]['packingcharge']);
                }
                
                
            });
            
             $('body').on('click','.edit',function(){
                 
                     let catname = $(this).data('category');
                     let subcategory =  $(this).data('subcategory');
                    
                   
                     $.ajax({
                        url: '<?php echo base_url('website/getsubcategorybycategoryname');?>',
                        type: 'POST',
                        data: {
                            catname: catname,
                            subcategory: subcategory
                        },
                        // dataType: 'json',
                        success: function(response) {
                            // console.log('Data submitted successfully:', response);
                            $('.subcatg').html(response);
                            //   $('.subcategory').val($(this).data('subcategory'));
                        }
                    });
             })
             
               $('body').on('click','.edit',function(){
                 
                    
                     let subcategory =  $(this).data('subcategory');
                       let lowcategory =  $(this).data('lowcategory');
                     
               
                   
                     $.ajax({
                        url: '<?php echo base_url('website/getlowcategorybysubcategoryId');?>',
                        type: 'POST',
                        data: {
                           lowcategory:lowcategory,
                            subcategory: subcategory
                        },
                        // dataType: 'json',
                        success: function(response) {
                           
                            $('.lowcatg').html(response);
                             $('.lowcategory').val($(this).data('lowcategory'));
                        }
                    });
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

    <script>
    document.addEventListener('DOMContentLoaded', function () {
  var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
  popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
  });
});
        document.addEventListener("DOMContentLoaded", function() {
            var productListDiv = document.querySelector('.product_list');
            if (productListDiv && productListDiv.innerHTML.trim() !== '') {
                document.getElementById('groceryProductList').style.display = 'block';
            }
        });
    </script>
    <script>
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
        function updateSelect(input) {Vendor Edit

            const select = input.nextElementSibling;

            const inputValue = input.value.trim();
            if (inputValue) {

                select.options[0].value = inputValue;
                select.options[0].textContent = inputValue;
                select.options[0].style.display = 'block';
            } else {
                select.options[0].style.display = 'block';
            }
        }
    </script>
    
    <!--    <script>-->
    <!--    $(document).ready(function () {-->
    <!--        if ($('.searchgroceryproductlisttable').length) {-->
    <!--            console.log('Element found, triggering click...');-->
    <!--            $('.searchgroceryproductlisttable').trigger('click');-->
    <!--        } else {-->
    <!--            console.log('Element not found.');-->
    <!--        }-->
    <!--    });-->
    <!--</script>-->

</body>

</html>