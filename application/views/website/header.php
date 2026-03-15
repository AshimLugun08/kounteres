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
							<a href="<?php echo base_url('website/myorders'); ?>"><i class="fas fa-shopping-basket"></i>&nbsp;&nbsp;&nbsp;My Order</a>
							<hr>
							<a href="<?php echo base_url('website/setting'); ?>"><i class="fas fa-cog"></i>&nbsp;&nbsp;&nbsp;Settings</a>
							<hr>
							<a href="<?php echo base_url('website/tollfreenumber'); ?>"><i class="fa fa-spinner fa-spin fa-fw"></i>&nbsp;&nbsp;&nbsp;Toll Free Number</a>
							<hr>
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
				</div>
			</div>
			<div class="col-2">
				<div class="bell">
					<a href="#notification.php" type="button" class="btn">
						<span><i class="far fa-bell" style="color: #fff;"></i><span>
					</a>
				</div>
			</div>
			<div class="col-2">
				<div class="kart"><a href="<?php echo base_url('/cart'); ?>" type="button" class="btn">
						<i class="fas fa-cart-plus" style="color: #fff;"></i>
						<?php $cart_count_once = $this->Website_model->get_cartcount(); ?>
					</a>
					<div class="kartItems"><?php echo $cart_count_once; ?></div>
				</div>
			</div>
			<div class="col-2">
				<div class="kart"><a href="<?php echo base_url('/cart'); ?>" type="button" class="btn">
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
						if ($login_status) { ?>
							<a class="nav-link" href="<?php echo base_url('/userlogout'); ?>" class="nav-link"><img src="<?php echo file_url('assets/website/images/08.png'); ?>" alt="Logout" width="20%">&nbsp;&nbsp;Logout</a>
						<?php } else { ?>
							<a class="nav-link" href="<?php echo base_url('/userlogin'); ?>"><img src="<?php echo base_url('assets/website/images/08.png'); ?>" width="20%">&nbsp;Login</a>
						<?php } ?>
					</li>
				</div>
				<!-- <div class="clearfix"></div> -->
			</div>
		</div>
</section>