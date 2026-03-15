<header>
  <div class="container">
    <div class="row">
      <div class="col-sm-3 col-md-4 col-lg-3"><div class="logo"><a href="<?php echo base_url('/');?>"><img src="<?php echo file_url('assets/website/images/logo.png'); ?>" alt="Logo" class="img-fluid w-50"></a></div></div>
      <div class="col-sm-9 col-md-8 col-lg-9">
        <div class="row">
          <div class="col-lg-12">
            <div class="loginLayer">
              <ul>
              
              <!-- <li>Beacome a Merchant</li> -->
                <li><div id="google_translate_element"></div></li>
                <li><b><a href="tel:123456789">Helpline No. :-<img src="<?php echo file_url('assets/website/images/phone.svg'); ?>" alt="Support"> 123456789</a></b> </li>
                <li>
                  <?php $login_status =$this->Master_model->checkcustomer_login();
                  if($login_status){ ?>
                  <a href="<?php echo base_url('/userlogout');?>"><img src="<?php echo file_url('assets/website/images/logout.svg'); ?>" alt="Login"> Logout</a>
                  <?php }else{?>
                  <a href="<?php echo base_url('/userlogin');?>"><img src="<?php echo file_url('assets/website/images/login.svg'); ?>" alt="Login"> Login / Sign Up</a>
                  <?php } ?>
                </li>
                <?php 
                 if($login_status){ ?>
                <li class="cust_profile_part">
                <!-- <a href="#"> -->
                  <a class="nav-link dropdown-toggle p-0" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="<?php echo file_url('assets/website/images/account-fill-black.svg'); ?>" alt="Account"> 
                    <?php $username = $this->session->name;
                    echo ucwords($username);
                    $cuser_id = $this->session->cuserid;
                    //$walletpoint = $this->Website_model->total_walletpoint($cuser_id); 
                    ?>          
                  </a>
                  <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a href="<?php echo base_url('/profile');?>"><img src="<?php echo file_url('assets/website/images/account-fill-black.svg'); ?>" alt="Account"> &nbsp;Profile</a>
                    <!-- <a href="#"><img src="<?php //echo file_url('assets/website/images/wallet.svg'); ?>" alt="wallet"> &nbsp;Wallet (<?php //echo $walletpoint['totalpoint'].' points';?>)</a>                     -->
                    <a href="<?php echo base_url('website/myorders');?>">&nbsp;My Orders</a>
                    <a href="#">&nbsp;Become a Member</a>

                  </div>
                </li>
                <?php } else {  ?>
                <li>
                  <a href="#">
                    <img src="<?php echo file_url('assets/website/images/account-fill-black.svg'); ?>" alt="Account"> 
                    <?php echo 'Account'; ?>          
                  </a>  
                </li>
                <?php } ?>
              </ul>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12 col-sm-10 col-md-11 col-lg-11">
            <div class="searchBox">
              <form action="<?php echo base_url('/search');?>" method="GET">
                <div class="input-group">
                <input type="text" placeholder="Select Shop" class="form-control pin" readonly> 

                  <!-- <input type="text" name="pincode" maxlength="6" placeholder="Pincode" class="form-control pin">  -->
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
                         }
                      }          
                        ?>>
                      <?php  echo $s_list['name'];?>
                    </option>
                    <?php } } ?>                   
                  </select> 
                  <input type="search" name="q" placeholder="Search Here.." value='<?php if(!empty($_GET['q'])){echo $_GET['q']; }?>' class="form-control searchInputArea" required>
                  <div class="input-group-append">
                    <button type="submit" class="input-group-text"> <img src="<?php echo file_url('assets/website/images/search-white.svg'); ?>" alt="search Icon"> </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-12 col-sm-2 col-md-1 col-lg-1">
            <div class="cart">
              <a href="<?php echo base_url('/cart');?>">
                <img src="<?php echo file_url('assets/website/images/shopping-cart.svg'); ?>" alt="cart">
                <div class="cartItem">
                  <?php $cart_count_once = $this->Website_model->get_cartcount(); ?>
                  <p class="count"><?php echo $cart_count_once; ?></p>
                  <p>Cart</p>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="clearfix"></div>
    </div>
  </div>
</header>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en',includedLanguages: 'ar,hy,bn,hi,en,ja,zh-CN',layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async="true"></script>

<?php //print_r($_SESSION['shop_session']);die;?>
<?php //unset($_SESSION['shop_session']);?>
