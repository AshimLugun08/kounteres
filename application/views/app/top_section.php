
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/app/css/style.css'); ?>">
	<link rel="stylesheet" type="text/css" href="<?php echo file_url('assets/app/css/style1.css'); ?>">

	<link href="<?php echo file_url('assets/app/css/slider.css'); ?>" rel="stylesheet" type="text/css">
	<link href="<?php echo file_url('assets/app/css/animate.css'); ?>" rel="stylesheet" type="text/css">
    
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo file_url('assets/app/owlcarousel/owl.carousel.min.css') ?>">
     <link rel="stylesheet" href="<?php echo file_url('assets/app/owlcarousel/owl.theme.default.min.css') ?>">

    <title>ShiviMart</title>
 
  </head>
  <body style="background: whitesmoke;">
<section class="top-part">
	<div class="container">
		<!-- <div class="row">
			<div class="col-2">
				<i class="fas fa-bars"></i>
			</div>
			<div class="col-8">
				<h2>OXY</h2>
			</div>
			<div class="col-2">
				<i class="far fa-bell"></i>
			</div>
			<div class="clearfix"></div>
		</div> -->
		 <div class="row">
          <div class="col-4">
            <div id="myNav" class="overlay5">
              <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                  
              <div class="overlay-content5">
              <?php $login_status = $this->Master_model->checkcustomer_login();
                  if($login_status){ $username = $this->session->name; 
                    $id= $this->session->userdata('cuserid');
                  $userdetail=$this->db->get_where('customer_detail',array('id'=>$id ,'status'=>'1'))->row_array();
                  ?>
                   <img src="<?php echo file_url("$userdetail[image_path]") ?>" class="img-fluid rounded-circle w-25 float-left m-2" alt="profile pic">
                 <a href="<?php echo base_url('app/profile');?>">Welcome,&nbsp;<?php echo ucwords($username); ?> </a>&nbsp;&nbsp;<a href="<?php echo base_url('app/userlogout');?>"><i class="fas fa-sign-out-alt"></i>&nbsp;Logout</a><hr>
                  <?php }else{?>
                  <a href="<?php echo base_url('app/login');?>"><i class="far fa-user"></i>&nbsp; Login / Sign Up</a><hr>
                  <?php } ?>  
                <a href="<?php echo base_url('app/');?>"><i class="fas fa-home"></i>&nbsp; Home</a><hr>
                <a href="<?php echo base_url('app/about');?>"><i class="fas fa-user-circle"></i>&nbsp; About</a><hr>
                <a href="<?php echo base_url('app/profile');?>"><i class="fas fa-user"></i>&nbsp;Profile</a><hr>
                <a href="<?php echo base_url('app/myorders');?>"><i class="fab fa-opencart"></i>&nbsp;My Orders</a><hr>
                <a href="<?php echo base_url('app/contact');?>"><i class="fas fa-phone-square-alt"></i>&nbsp;Contact Us</a><hr>
                <a href="<?php echo base_url('app/privacy');?>"><i class="fas fa-clipboard-list"></i>&nbsp;Privacy Policy</a><hr> 
                <a href="<?php echo base_url('app/term');?>"><i class="fas fa-clipboard-list"></i>&nbsp;Term & Conditions</a><hr> 
                <a href="<?php echo base_url('app/refund');?>"><i class="fas fa-clipboard-list"></i>&nbsp;Cancel & Refund Policy</a><hr>  
                           

              </div>
            </div>
            <div class="nav-menu"><p style="cursor:pointer; color:#033399;" onclick="openNav()" style=" margin-bottom:0;">&#9776; Menu</p></div>
          </div>
           <div class="col-4">
			<a href="<?php echo base_url('app/') ?>"><img src="<?php echo file_url('assets/app/images/logo.jpg'); ?>" alt="logo" style="width:100%; height:100%"></a>
			</div>
           <div class="col-4">
            <!-- <a href="login.php" style="color:#fff; margin-bottom:0;"><p><i class="fas fa-user"></i>&nbsp;Account</p></a> -->
            <div class="cart">
              <a href="<?php echo base_url('app/cart');?>">
                <img src="<?php echo file_url('assets/website/images/shopping-cart.svg'); ?>" alt="cart">
                <div class="cartItem">
                  <?php $cart_count_once = $this->Website_model->get_cartcount();?>
                  <p class="count"><?php echo $cart_count_once;?></p>
                </div>
              </a>
            </div>
        </div>
</div>
		<div class="row">
			<div class="col-12">
      <div class="searchBox">
              <form action="<?php echo base_url('app/search');?>" method="GET">
                <div class="input-group">
                 <!--  <input type="text" name="pincode" maxlength="6" placeholder="Pincode" class="form-control pin"> 
                  <?php //$locationlist = $this->Master_model->getall_location(array('t1.status'=>'1'),'all');?>
                   <select class="form-control city" id="location_city_once">
                    <?php //if(!empty($locationlist)){ $i=0;
                      //foreach($locationlist as $l_list){ $i++;?>
                    <option value="<?php //echo $l_list['id'];?>" 
                      <?php //if($i==1){
                        //$location_session = array('id'=>"$l_list[id]",'name'=>"$l_list[name] -of- $l_list[statename]");
                        //$loc_session = $this->session->location_session;
                        //if(empty($loc_session)){ 
                         // $this->session->set_userdata('location_session',$location_session);
                       // } }
                        //if(!empty($loc_session)){
                         // $settedid = $loc_session['id'];
                          //if($settedid == $l_list['id']){
                         // echo 'selected';
                         // }
                      //  }
                       
                        ?>>
                      <?php // echo $l_list['name'].' -of- '.$l_list['statename'];?>
                    </option>
                    <?php // } } ?>                   
                  </select>--> 
                  <input type="search" name="q" placeholder="Search Here.." value='<?php if(!empty($_GET['q'])){echo $_GET['q']; }?>' class="form-control searchInputArea" required>
                  <div class="input-group-append">
                    <button type="submit" class="input-group-text"> <img src="<?php echo file_url('assets/website/images/search-white.svg'); ?>" alt="search Icon"> </button>
                  </div>
                </div>
              </form>
            </div>
            <!-- <a href="#">Helpline No. :- <a href="tel:18003090129">18003090129</a></a>  -->
            <b><a href="tel:18003090129" class="text-dark" style="text-decoration: none;"><img src="<?php echo file_url('assets/website/images/phone.svg'); ?>" style="width: 15px; height:15px;" alt="Support"> Helpline No. :- 18003090129</a></b> 
				<!-- <div class="mic-icon">
					<i class="fas fa-microphone"></i>
				</div> -->
			</div>
		</div>
	</div>
</section>