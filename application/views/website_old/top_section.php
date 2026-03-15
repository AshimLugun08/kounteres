<?php error_reporting(0); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php if(isset($title)){ echo "$title - Little Chilli";}else{ echo 'Little Chilli- Online Shopping Store';}?></title>
    <link rel="icon" href="<?php echo file_url('assets/website/images/lclogo.jpg');?>" type="image/png">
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
    <link rel="stylesheet" href="<?php echo file_url('assets/website/css/owl.theme.default.min.css');?>">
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
    <!-- <link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/website/css_copy/custom.css'); ?>"> -->
	<link href="<?php echo file_url('assets/website/css_copy/slider.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo file_url('assets/website/css_copy/animate.css'); ?>" rel="stylesheet" type="text/css"> 
  <link rel="stylesheet" href="<?php echo file_url('assets/website/owlcarousel/owl.carousel.min.css'); ?>">
     <!-- <link rel="stylesheet" href="<?php echo file_url('assets/website/owlcarousel/owl.theme.default.min.css'); ?>"> -->

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/website/css/lightbox.css'); ?>">

    <!-- data table css -->
    <link rel='stylesheet' href='https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css'>
   <link rel='stylesheet' href='https://cdn.datatables.net/fixedheader/3.1.5/css/fixedHeader.bootstrap.min.css'>
   <link rel='stylesheet' href='https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css'>
   <link rel='stylesheet' href='https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.css'>
<!-- ..................bhatiadisc -->
  </head>
  <!-- <body> -->
    <style>
      /* font-family: 'Montserrat', sans-serif;
font-family: 'Roboto', sans-serif;
font-family: 'Ubuntu', sans-serif; */
.logoo img {
    height: 40px;
	
}
img {
    vertical-align: middle;
    border-style: none;
}
      </style>
     <body  >
	 
	<section class="top-strip" style="background-color:#fff" >
	<div class="container">
		<div class="row">
			<div class="col-12">
			</div>
		</div>
	</div>
</section>
	<section class="top-part" >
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
								<div class="col-4 sidelogo"><a href="" style="padding-bottom: 20px;"><img src="<?php echo base_url('assets/images/lclogo.jpg');?>"></a></div>
							</div>
							<div class="home2">
								<a href="<?php echo base_url('website/allproduct') ?>" style="padding-top: 20px;"><i class="fas fa-th-large"></i>&nbsp;&nbsp;&nbsp;All Products</a>
								<hr>
																	<a href="<?php echo base_url('register/') ?>"><i class="fa fa-sign-in-alt"></i>&nbsp;&nbsp;&nbsp;Register</a>
									<hr>
																<a href="<?php echo base_url('cart') ?>"><i class="fas fa-shopping-cart"></i>&nbsp;&nbsp;&nbsp;My cart</a>
								<hr>
								<!-- <a href=""><i class="fas fa-heart"></i>&nbsp;&nbsp;&nbsp;My Wishlist</a>
								<hr> -->
								<!-- <a href="#notification.php"><i class="far fa-bell"></i>&nbsp;&nbsp;&nbsp;Notification</a><hr> -->
								<a href="<?php echo base_url('website/myorders') ?>"><i class="fas fa-shopping-basket"></i>&nbsp;&nbsp;&nbsp;My Order</a>
								<hr>
								<!-- <a href="#login.php"><i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;Login</a><hr> -->
								<!-- <a href="#refer.php"><i class="fas fa-coins"></i>&nbsp;&nbsp;&nbsp;Refer & Earn</a><hr> -->
								<!-- <a href=""><i class="fas fa-cog"></i>&nbsp;&nbsp;&nbsp;Settings</a> -->
								<!-- <hr>
								<a href=""><i class="fa fa-spinner fa-spin fa-fw"></i>&nbsp;&nbsp;&nbsp;Toll Free Number</a>
								<hr> -->
								<!-- <a href="#videos.php"><i class="fas fa-download"></i>&nbsp;&nbsp;&nbsp;videos</a><hr> -->
								<!-- <a href="#transaction.php"><i class="fas fa-sync-alt"></i>&nbsp;&nbsp;&nbsp;Transactions</a><hr> -->
								<!-- <a href="#about.php"><i class="far fa-building"></i>&nbsp;&nbsp;&nbsp;About us</a>
								<hr> -->
								<!-- <a href=""><i class="fas fa-id-card-alt"></i>&nbsp;&nbsp;&nbsp;Contact Us</a>
								<hr> -->
								<a href="<?php echo base_url('website/seller_form'); ?>"><i class="fa fa-users" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;Join as Seller</a>
								<hr>
								<a href="#faqs.php"><i class="fas fa-info-circle"></i>&nbsp;&nbsp;&nbsp;Terms & Conditions</a>
								<hr>
								<a href="#privacy.php"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Privacy Policy</a>
								<hr>
								
								<!-- <a href="#return.php"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Returns Policy</a><hr>
					<a href="#shipping_policy.php"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Shipping Policy</a><hr> -->
															</div>
						</div>
					</div>
					<div class="nav-menu">
						<h6 style="cursor:pointer; margin-top: 5px;color: black;font-size:20px;" onclick="openNav()" style=" margin-bottom:0;"><i class="fas fa-bars fa-lg" style="color: black;"></i> All </h6>
					</div>
				</div>

				<div class="col-3" style="padding-left: 0px;">
					<div  style="margin-top:2px;">
					<!-- class="logo" -->
							<!-- <img src="<php echo base_url('assets/images/lclogo.jpg');?>"> -->
           <a  href="<?php echo base_url('/');?>"><img src="<?php echo base_url('assets/images/lclogoindx.jpg');?>"  class="img-fluid"   ></a>
						<!-- </a> -->
						<!-- <p>New Bhatiya Disc Center</p> -->
					</div>
				</div>
				<div class="col-2">
					<div class="bell">
						<a href="<?php echo base_url("website/seller_form") ?>" type="button" class="btn" style="font-size:20px";>
							<!-- <img src="images/Header_Icon/Notice_Icon.png" style="width: 22px;height: 22px;"> -->
							<span><i class="fa fa-users fa-xl" ></i><span>
						</a>
					</div>
				</div>
				<div class="col-2">
				<div class="kart"><a href="<?php echo base_url('/cart'); ?>" type="button" class="btn" style="font-size:17px";>
							<!-- <img src="images/Header_Icon/Shopping_icon.png" style="width: 22px;height: 22px;"> -->
							<i class="fas fa-cart-plus fa-lg" style="color: black;"></i>
							<?php $cart_count_once = $this->Website_model->get_cartcount(); ?>
						</a>
						<div class="kartItems"><?php echo $cart_count_once; ?></div>
					</div>
					<!-- <div class="kart"><a href="" type="button" class="btn">
							<img src="images/Header_Icon/Shopping_icon.png" style="width: 22px;height: 22px;">
							<i class="fas fa-cart-plus" style="color: black;"></i>
													</a>
						<div class="kartItems">0</div>
					</div> -->
				</div>
				<div class="col-3">
					<div class="userprofile">
					<?php $login_status = $this->Master_model->checkcustomer_login();

if($login_status){ ?>
   <a class="nav-link" href="<?php echo base_url('/userlogout');?>" style="font-size:20px" class="nav-link">
   <i class="fas fa-user fa-lg" style="color:black;"></i>
   <!-- <img src="<php echo file_url('assets/website/images/08.png'); ?>" alt="Logout" width="20%"> -->
   &nbsp;&nbsp;Logout</a>
	  <?php }
	  else{ ?>
<a class="nav-link" style="font-size:20px" href="<?php echo base_url('/userlogin');?>">
<i class="fas fa-user fa-lg" style="color:black;"></i>
&nbsp;Login</a>
<?php } ?>
													<!-- <a href="" type="button" class="btn"> -->
								<!-- <img src="images/Header_Icon/login_icon.png" style="width: 22px;height: 22px;"> -->
								<!-- <i class="fas fa-user" style="color:black;"></i><span style="color: #fff;">&nbsp;Login</span> -->
							</a>
											</div>
				</div>
				<div class="clearfix"></div>
			</div>    <div class="row">
        <div class="col-12 col-sm-10 col-md-11 col-lg-11">
            <div class="searchBox">
			<form action="<?php echo base_url('/search');?>" method="GET">
                <div class="search">
            
                  <?php $shoplist = $this->Master_model->getall_shopdetail(array('status'=>'1'),'all'); ?>
                   <select class="form-control city" style="display:none" id="location_city_once">
                     
                    <?php if(!empty($shoplist)){ $i=0;
                      foreach($shoplist as $s_list){ $i++;?>
                    <option value="<?php echo $s_list['id'];?>" 
                      <?php if($i==1){
                        $shop_session = array('id'=>"$s_list[id]",'name'=>"$s_list[name]");
                        $sh_session = $this->session->shop_session;
                        if(empty($sh_session)){ 
                         $this->session->set_userdata('shop_session',$sh_session);
                       } }
                        if(!empty($sh_session)){
                         $settedid = $sh_session['id'];
                          if($settedid == $s_list['id']){
                            echo 'selected';
                         } }          
                        ?>>
                      <?php  echo $s_list['name'];?>
                    </option>
                    <?php } } ?>                   
                  </select> 
                  <input type="search" name="q" placeholder="Search Here product.." value='<?php if(!empty($_GET['q'])){echo $_GET['q']; }?>' class="form-control searchTerm" required>
                  <div class="input-group-append">
                    <button type="submit" class="input-group-text searchButton"><i class="fa fa-search"></i></button>
                  </div>
                </div>
              </form>
              <!-- <form action="" method="GET">
                <div class="input-group">
                  <input type="search" name="q" id="search_product" autocomplete="off" placeholder="Search Here.." value='' class="form-control searchInputArea" style="font-size: 10px;" required>
                    <input type="hidden" name="productformid" id="productformid" >
                    <div id="product_suggestion" style="position:absolute; top:30px; width:90%; margin:14px 0; z-index:100 "></div>
                  <div class="input-group-append">
                    <button type="submit" class="input-group-text"> <img class="img-fluid" width="15px" src="http://localhost/Manohar/nbdc/assets/website/images/search-white.svg" alt="search Icon"> </button>
                  </div>
                </div>
              </form> -->
            </div>
        </div>
    </div>
</div>
</section>

    <!-- <php include 'header.php' ; ?> -->
    <?php //include 'category.php' ; ?>
  <!---------------------------------- Response Msg ------------------------------------------->
  <?php 
            $popup="d-none";
            $msg=$pstatus=$picon='';
            if($this->session->flashdata('request_msg')!==NULL){
              $msg=$this->session->flashdata('request_msg');
              $pstatus="success";
              $picon="check";
              $popup="";
              unset($_SESSION['request_msg']);
            }
            if($this->session->flashdata('request_err_msg')!==NULL){
              $msg=$this->session->flashdata('request_err_msg');
              $pstatus="danger";
              $picon="exclamation";
              $popup="";
              unset($_SESSION['request_err_msg']);
            }
        ?>
        <!-- <div class="alert alert-<?php //echo $pstatus ?> alert-dismissible msg-popup <?php //echo $popup ?>">
          <button type="button" id='msgpopup' class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fa fa-<?php //echo $picon ?>"></i>
          <?php //echo $msg; ?>
        </div> -->
        <div class="alert_msg" data-msg="<?php echo $msg; ?>" data-pstatus="<?php echo $pstatus; ?>"></div>

        
    <!---------------------------------- End Response Msg ------------------------------------------->   