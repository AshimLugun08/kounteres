<!-- <section>
   <div class="container">
    <div class="row">
      <div class="col-md-2 col-3"><a class="navbar-brand" href="<?php echo base_url('/');?>"><img src="<?php echo base_url('assets/images/lclogo.jpg');?>" class="logo"   ></a></div>

        <div class="col-md-5 col-7 mb-4">
          <div class="row">
            <div class="col-md-3 mt-4">
                  <div class=" dropdown">
        <a class=" dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Category
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
           <?php
            $categorydata = $this->Master_model->getall_category(array('status' => '1'), 'all');
                if (!empty($categorydata)) {
                    $i = 0;
                      foreach ($categorydata as $cat) { ?>
          <a class="dropdown-item" href="<?php echo base_url('cat/'.$cat['slug']); ?>"><?php echo $cat['name']; ?></a>
          <?php }
                       } ?>
        
          
        
        </div>
      </div>
            </div>
                <div class="col-md-9 col-12 mt-4">
            <div class="wrap">
              <form action="<?php echo base_url('/search');?>" method="GET">
                <div class="search">
            
                  <?php $shoplist = $this->Master_model->getall_shopdetail(array('status'=>'1'),'all'); ?>
                   <select class="form-control city" id="location_city_once">
                     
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
            </div>
          </div>


          </div>
        </div>

        <div class="col-md-5 col-12 mt-0">
          <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand" href="#"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" style="margin-top: -73px; margin-right: -32px;"><span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarSupportedContent">
              <ul class="navbar-nav ml-auto img">
                <li class="nav-item active">
                  <a class="nav-link" href="<?php echo base_url('website/seller_form'); ?>"> <img src="<?php echo base_url('assets/website/images/07.png');?>" width="20%">&nbsp;Join a Seller <span class="sr-only">(current)</span></a>
              </li>
           <li class="nav-item">
            <?php $login_status = $this->Master_model->checkcustomer_login();

                  if($login_status){ ?>
                     <a class="nav-link" href="<?php echo base_url('/userlogout');?>" class="nav-link"><img src="<?php echo file_url('assets/website/images/08.png'); ?>" alt="Logout" width="20%">&nbsp;&nbsp;Logout</a>
                        <?php }
                        else{ ?>
             <a class="nav-link" href="<?php echo base_url('/userlogin');?>"><img src="<?php echo base_url('assets/website/images/08.png');?>" width="20%">&nbsp;Login</a>
              <?php } ?>

           </li>

           <li class="nav-item">

             <a class="nav-link" href="<?php echo base_url('/cart');?>">
                  <?php $cart_count_once = $this->Website_model->get_cartcount();
                 ?>
              <img src="<?php echo base_url('assets/website/images/09.png');?>" width="20%">
              <span style="margin-right: 20px; position: absolute; z-index: 999; margin-top: -9px; margin-left: -12px; color: white; background-color: #413608;     border-radius: 50%;"><?php echo $cart_count_once; ?></span> My Cart
             </a>
           </li>
     
         </ul>
       </div>
     </nav>
        </div>
      </div>
  </div>
</section> -->
<section class="top-part">
		<div class="container">
<div class="row">
				<div class="col-2">
					<div id="myNav" class="overlay5">
						<a href="javascript:void(0)" class="closebtn" onclick="closeNav()" style="color: #fff;">&times;</a>
						<div class="overlay-content5">
							<div class="row">
								<div class="col-8 sidehome">
									<a href="<?php echo base_url('/'); ?>" style="color: #fff;font-weight: bold;padding-bottom: 20px;"><i class="fas fa-home"></i>&nbsp;&nbsp;&nbsp;Home</a>
								</div>
								<div class="col-4 sidelogo"><a href="<?php echo base_url('/'); ?>" style="padding-bottom: 20px;"><img src="<?php echo file_url('assets/website/images/NBDC_Logo.png'); ?>"></a></div>
							</div>
							<div class="home2">
								<a href="<?php echo base_url('website/allproducts'); ?>" style="padding-top: 20px;"><i class="fas fa-th-large"></i>&nbsp;&nbsp;&nbsp;All Products</a>
								<hr>
								<?php $login_status = $this->Master_model->checkcustomer_login();
								if ($login_status) { ?>
									<a href="<?php echo base_url('/profile'); ?>"><i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;My Profile</a>
									<hr>
								<?php } else { ?>
									<a href="<?php echo base_url('/register'); ?>"><i class="fa fa-sign-in-alt"></i>&nbsp;&nbsp;&nbsp;Register</a>
									<hr>
								<?php } ?>
								<a href="<?php echo base_url('/cart'); ?>"><i class="fas fa-shopping-cart"></i>&nbsp;&nbsp;&nbsp;My cart</a>
								<hr>
								<a href="<?php echo base_url('/wishlist'); ?>"><i class="fas fa-heart"></i>&nbsp;&nbsp;&nbsp;My Wishlist</a>
								<hr>
								<!-- <a href="#notification.php"><i class="far fa-bell"></i>&nbsp;&nbsp;&nbsp;Notification</a><hr> -->
								<a href="<?php echo base_url('website/myorders'); ?>"><i class="fas fa-shopping-basket"></i>&nbsp;&nbsp;&nbsp;My Order</a>
								<hr>
								<!-- <a href="#login.php"><i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;Login</a><hr> -->
								<!-- <a href="#refer.php"><i class="fas fa-coins"></i>&nbsp;&nbsp;&nbsp;Refer & Earn</a><hr> -->
								<a href="<?php echo base_url('website/setting'); ?>"><i class="fas fa-cog"></i>&nbsp;&nbsp;&nbsp;Settings</a>
								<hr>
								<a href="<?php echo base_url('website/tollfreenumber'); ?>"><i class="fa fa-spinner fa-spin fa-fw"></i>&nbsp;&nbsp;&nbsp;Toll Free Number</a>
								<hr>
								<!-- <a href="#videos.php"><i class="fas fa-download"></i>&nbsp;&nbsp;&nbsp;videos</a><hr> -->
								<!-- <a href="#transaction.php"><i class="fas fa-sync-alt"></i>&nbsp;&nbsp;&nbsp;Transactions</a><hr> -->
								<a href="#about.php"><i class="far fa-building"></i>&nbsp;&nbsp;&nbsp;About us</a>
								<hr>
								<a href="<?php echo base_url('website/contact'); ?>"><i class="fas fa-id-card-alt"></i>&nbsp;&nbsp;&nbsp;Contact Us</a>
								<hr>
								<a href="#help.php"><i class="fas fa-info-circle"></i>&nbsp;&nbsp;&nbsp;Cancellation/Refund Policies</a>
								<hr>
								<a href="#faqs.php"><i class="fas fa-info-circle"></i>&nbsp;&nbsp;&nbsp;Terms & Conditions</a>
								<hr>
								<a href="#privacy.php"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Privacy Policy</a>
								<hr>
								<!-- <a href="#return.php"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Returns Policy</a><hr>
					<a href="#shipping_policy.php"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;&nbsp;Shipping Policy</a><hr> -->
								<?php $login_status = $this->Master_model->checkcustomer_login();
								if ($login_status) { ?>
									<a href="<?php echo base_url('/userlogout'); ?>"><i class="fas fa-sign-out-alt"></i>&nbsp;&nbsp;&nbsp;Logout</a>
								<?php } ?>
							</div>
						</div>
					</div>
					<div class="nav-menu">
						<p style="cursor:pointer; margin-top: 5px;" onclick="openNav()" style=" margin-bottom:0;"><i class="fas fa-bars"></i></p>
					</div>
				</div>

				<div class="col-3" style="padding-left: 0px;">
					<div class="logo"><a href="<?php echo base_url('/'); ?>">
							<img src="<?php echo file_url('assets/website/images/NBDC_Logo.png'); ?>">
						</a>
						<!-- <p>New Bhatiya Disc Center</p> -->
					</div>
				</div>
				<div class="col-2">
					<div class="bell">
						<a href="#notification.php" type="button" class="btn">
							<!-- <img src="images/Header_Icon/Notice_Icon.png" style="width: 22px;height: 22px;"> -->
							<span><i class="far fa-bell" style="color: #fff;"></i><span>
						</a>
					</div>
				</div>
				<div class="col-2">
					<div class="kart"><a href="<?php echo base_url('/cart'); ?>" type="button" class="btn">
							<!-- <img src="images/Header_Icon/Shopping_icon.png" style="width: 22px;height: 22px;"> -->
							<i class="fas fa-cart-plus" style="color: #fff;"></i>
							<?php $cart_count_once = $this->Website_model->get_cartcount(); ?>
						</a>
						<div class="kartItems"><?php echo $cart_count_once; ?></div>
					</div>
				</div>
				<div class="col-3">
					<div class="userprofile">
					<li class="nav-item">
            <?php $login_status = $this->Master_model->checkcustomer_login();

                  if($login_status){ ?>
                     <a class="nav-link" href="<?php echo base_url('/userlogout');?>" class="nav-link"><img src="<?php echo file_url('assets/website/images/08.png'); ?>" alt="Logout" width="20%">&nbsp;&nbsp;Logout</a>
                        <?php }
                        else{ ?>
             <a class="nav-link" href="<?php echo base_url('/userlogin');?>"><img src="<?php echo base_url('assets/website/images/08.png');?>" width="20%">&nbsp;Login</a>
              <?php } ?>

           </li>
						<!-- <php $login_status = $this->Master_model->checkcustomer_login();
						if ($login_status) { ?>
							<a href="<?php echo base_url('/userlogout'); ?>" type="button" class="btn">
								<img src="images/Header_Icon/login_icon.png" style="width: 22px;height: 22px;">
								<i class="fas fa-user" style="color: #fff;"></i><span style="color: #fff; font-size: 14px;">&nbsp;Logout</span>
							</a>
						 <php } else { ?> -->
							<!-- <a href="<?php echo base_url('/userlogin'); ?>" type="button" class="btn">
								<img src="images/Header_Icon/login_icon.png" style="width: 22px;height: 22px;">
								<i class="fas fa-user" style="color: #fff;"></i><span style="color: #fff;">&nbsp;Login</span>
							</a>
						<php } ?>  -->
					</div>

					<div class="clearfix"></div>
			</div>
			
            </div>
            </section>