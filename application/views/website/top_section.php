<?php error_reporting(0); ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?php if (isset($title)) {
            echo "$title - Little Chilli";
          } else {
            echo 'Little Chilli- Online Shopping Store';
          } ?></title>
  <link rel="icon" href="<?php echo file_url('assets/website/images/lclogo.jpg'); ?>" type="image/png">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/mdb.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/style2.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/glider.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/custom.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/slider.css'); ?>">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,300;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/owl.carousel.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/owl.theme.default.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css/menu.css'); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto&family=Ubuntu&display=swap" rel="stylesheet">
  <!-- headerlink -->
  <link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/website/css/style0.css'); ?>">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
  <!-- endlink -->
  <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-app.js"></script>
  <!-- <script src="https://pranaybandhan.com/firebase-messaging-sw.js"></script> -->
  <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-analytics.js"></script>
  <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-database.js"></script>
  <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-auth.js"></script>
  <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-firestore.js"></script>
  <script src="https://www.gstatic.com/firebasejs/7.16.1/firebase-messaging.js"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <!-- ..................bhatiadisc -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/css_copy/mdb.min.css'); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/website/css_copy/style.css'); ?>">
  <link href="<?php echo file_url('assets/website/css_copy/main.css'); ?>" rel="stylesheet" type="text/css">
  <link href="<?php echo file_url('assets/website/css_copy/slider.css'); ?>" rel="stylesheet" type="text/css">
  <link href="<?php echo file_url('assets/website/css_copy/animate.css'); ?>" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="<?php echo file_url('assets/website/owlcarousel/owl.carousel.min.css'); ?>">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/website/css/lightbox.css'); ?>">
  <link rel='stylesheet' href='https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdn.datatables.net/fixedheader/3.1.5/css/fixedHeader.bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css'>
  <link rel='stylesheet' href='https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.css'>
  <!-- ..................bhatiadisc -->
</head>
<style>
  .logoo img {
    height: 40px;
  }

  img {
    vertical-align: middle;
    border-style: none;
  }

  @media screen and (max-width: 2200px) {
    /* #playstore {width: 300px !important; } */

  }
</style>

<body>
  <section class="top-strip" style="background-color:#ff191a">
    <div class="container">
      <div class="row">
        <div class="col-12">
        </div>
      </div>
    </div>
  </section>
  <section class="top-part" style="background-color:#d2b560">
    <div class="container">
      <div class="row">
        <div class="col-2">
          <div id="myNav" class="overlay5">
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()" style="color: #fff;">&times;</a>
            <div class="overlay-content5">
              <div class="row">
                <div class="col-8 sidehome">
                  <a href="<?php echo base_url() ?>" style="color: #fff;font-weight: bold;padding-bottom: 20px;"><i class="fas fa-home"></i>&nbsp;&nbsp;&nbsp;Home</a>
                </div>
                <div class="col-4 sidelogo"><a href="" style="padding-bottom: 20px;"><img src="<?php echo base_url('assets/images/lclogo.jpg'); ?>"></a></div>
              </div>
              <div class="home2">
                <a href="<?php echo base_url('website/allproduct') ?>" style="padding-top: 20px;"><i class="fas fa-th-large"></i>&nbsp;&nbsp;&nbsp;All Products</a>
                <hr>
                <a href="<?php echo base_url('register/') ?>"><i class="fa fa-sign-in-alt"></i>&nbsp;&nbsp;&nbsp;Register</a>
                <hr>
                <a href="<?php echo base_url('cart') ?>"><i class="fas fa-shopping-cart"></i>&nbsp;&nbsp;&nbsp;My cart</a>
                <hr>
                <a href="<?php echo base_url('website/myorders') ?>"><i class="fas fa-shopping-basket"></i>&nbsp;&nbsp;&nbsp;My Order</a>
                <hr>
                <a href="<?php echo base_url('website/seller_form'); ?>"><i class="fa fa-users" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;Join as Seller</a>
                <hr>
                <a href="<?php echo base_url('adminpanel'); ?>"><i class="fa fa-users" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;Login as Seller</a>
                <hr>
                <a href="<?php echo base_url('website/privacy_policy'); ?>"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Privacy Policy</a>
                <hr>
                <a href="<?php echo base_url('website/return_refund'); ?>"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Return and Refund</a>
                <hr>
                <a href="<?php echo base_url('website/termandservices'); ?>"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Term and Services</a>
                <hr>
                <a href="<?php echo base_url('website/qualityassurance'); ?>"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Quality Assurance</a>
                <hr>
                <a href="<?php echo base_url('website/aboutus'); ?>"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;About us</a>
                <hr>
                <a href="<?php echo base_url('website/contactus'); ?>"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Contact us</a>
                <hr>
              </div>
            </div>
          </div>
          <div class="nav-menu">
            <h6 style="cursor:pointer; margin-top: 5px;color: black;font-size:20px !important;" onclick="openNav()" style=" margin-bottom:0;"><i class="fas fa-bars fa-lg" style="color: black;"></i> <i class="fa fa-hand-pointer-o" aria-hidden="true"></i></h6>
          </div>
        </div>
        <div class="col-3" style="padding-left: 0px;">
          <div style="margin-top:2px;">
            <a href="<?php echo base_url('/'); ?>"><img src="<?php echo base_url('assets/images/lclogoindx.jpg'); ?>" class="img-fluid"></a>
          </div>
        </div>
        <div class="col-2">
          <div class="userprofile">
            <a href="<?php echo base_url("website/seller_form") ?>" type="button" class="btn" style="font-size:20px">
              <i class="fa fa-users fa-lg"></i>
            </a>
          </div>
        </div>
        <div class="col-2">
          <div class="kart"><a href="<?php echo base_url('/cart'); ?>" type="button" class="btn" style="font-size:20px">
              <i class="fas fa-cart-plus fa-lg" style="color: black;"></i>
              <?php $cart_count_once = $this->Website_model->get_cartcount(); ?>
            </a>
            <div class="kartItems"><b style="color:black !important;font-size:15px !important;"><?php echo $cart_count_once; ?></b></div>
          </div>
        </div>
        <!-- <div class="col-2">
          <div class="kart"><a href="<php echo base_url('/cart'); ?>" type="button" class="btn" style="font-size:20px" >
              <i class="fas fa-cart-plus fa-lg" style="color: black;"></i>
              <php $cart_count_once = $this->Website_model->get_cartcount(); ?>
            </a>
            <div class="kartItems"><b style="color:black !important;font-size:15px !important;"><php echo $cart_count_once; ?></b></div>
          </div>
        </div> -->
        <div class="col-3">
          <div class="userprofile">
            <?php $login_status = $this->Master_model->checkcustomer_login();

            if ($login_status) { ?>
              <a class="nav-link" onclick="return  confirm('Are you sure want to logout??')" href="<?php echo base_url('/userlogout'); ?>" style="font-size:20px" class="nav-link">
                <i class="fas fa-user fa-lg" style="color:black;"></i>
              </a>
            <?php } else { ?>
              <a class="nav-link" style="font-size:20px" href="<?php echo base_url('/userlogin'); ?>">
                <i class="fas fa-user fa-lg" style="color:black;"></i>
              </a>
            <?php } ?>
            </a>
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="row">
        <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xs-9">
          <div class="searchBox">
            <form action="<?php echo base_url('/search'); ?>" method="GET">
              <div class="search">
                <?php $shoplist = $this->Master_model->getall_shopdetail(array('status' => '1'), 'all'); ?>
                <select class="form-control city" style="display:none" id="location_city_once">
                  <?php if (!empty($shoplist)) {
                    $i = 0;
                    foreach ($shoplist as $s_list) {
                      $i++; ?>
                      <option value="<?php echo $s_list['id']; ?>" <?php if ($i == 1) {
                                                                      $shop_session = array('id' => "$s_list[id]", 'name' => "$s_list[name]");
                                                                      $sh_session = $this->session->shop_session;
                                                                      if (empty($sh_session)) {
                                                                        $this->session->set_userdata('shop_session', $sh_session);
                                                                      }
                                                                    }
                                                                    if (!empty($sh_session)) {
                                                                      $settedid = $sh_session['id'];
                                                                      if ($settedid == $s_list['id']) {
                                                                        echo 'selected';
                                                                      }
                                                                    }
                                                                    ?>>
                        <?php echo $s_list['name']; ?>
                      </option>
                  <?php }
                  } ?>
                </select>
                <input type="search" name="q" placeholder="Search Here product.." value='<?php if (!empty($_GET['q'])) {
                                                                                            echo $_GET['q'];
                                                                                          } ?>' class="form-control searchTerm" required>
                <div class="input-group-append">
                  <button type="submit" class="input-group-text searchButton"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="col-3 col-sm-3 col-md-3 col-lg-3 col-xs-3">
          <div style="margin-top:17px;" class="input-group-append">
            <a href="https://play.google.com/store/apps/details?id=com.ecom.littlechilies"><img src="<?php echo base_url('assets/website/images/58.png'); ?>" id="playstore" class="rounded float-start "> </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!---------------------------------- Response Msg ------------------------------------------->
  <?php
  $popup = "d-none";
  $msg = $pstatus = $picon = '';
  if ($this->session->flashdata('request_msg') !== NULL) {
    $msg = $this->session->flashdata('request_msg');
    $pstatus = "success";
    $picon = "check";
    $popup = "";
    unset($_SESSION['request_msg']);
  }
  if ($this->session->flashdata('request_err_msg') !== NULL) {
    $msg = $this->session->flashdata('request_err_msg');
    $pstatus = "danger";
    $picon = "exclamation";
    $popup = "";
    unset($_SESSION['request_err_msg']);
  }
  ?>
  <div class="alert_msg" data-msg="<?php echo $msg; ?>" data-pstatus="<?php echo $pstatus; ?>"></div>


  <!---------------------------------- End Response Msg ------------------------------------------->