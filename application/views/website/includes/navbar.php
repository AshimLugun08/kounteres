<?php
// echo "<pre>";
// print_r($this->session->userdata());die;

?>

<header class="header-area header-style-1 header-height-2" style="font-family: 'Poppins', sans-serif;">
    <div class="mobile-promotion">
        <span>Grand opening, <strong>up to 15%</strong> off all items. Limited <strong>Period</strong> Offers</span>
    </div>

    <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
        <div class="container">
            <div class="header-wrap">
                <div class="logo logo-width-1">
                    <a href="<?php echo base_url('website/'); ?>"><img src="<?php echo base_url('assets/imgs/theme/logo.jpg'); ?>" alt="logo" width="100%" /></a>
                </div>
                <div class="header-right">
                    <div class="search-style-2">
                        <form action="#">
                            <select class="select-active">
                                <option>All Categories</option>
                                <option>Cards</option>
                                <option>Venue</option>
                                <option>Photographer</option>
                                <option>Carerer</option>
                                <option>Event Planner</option>
                                <option>Band</option>
                            </select>
                            <input type="text" placeholder="Search for items..." />
                        </form>
                    </div>
                    <div class="header-action-right">
                        <div class="header-action-2">
                        
                            <div class="header-action-icon-2">
                                <a href="<?php echo base_url('website/login'); ?>">
                                    <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-heart.svg'); ?>" />
                                    <span class="pro-count blue">0</span>
                                </a>
                                <a href="<?php echo base_url('website/login'); ?>"><span class="lable">Wishlist</span></a>
                            </div>

                            <div class="header-action-icon-2">
                                <a href="#">
                                    <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-compare.svg'); ?>" />
                                    <span class="pro-count blue">0</span>
                                </a>
                                <a href="<?php echo base_url('website/view_demo_cart'); ?>"><span class="lable ml-0">Demo Cart</span></a>
                            </div>

                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="<?php echo base_url('website/shopcart'); ?>">
                                    <img alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-cart.svg'); ?>" />
                                    <span class="pro-count blue">0</span>
                                </a>
                                <a href="<?php echo base_url('website/shopcart'); ?>"><span class="lable">Cart</span></a>

                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="<?php echo base_url('website/shop'); ?>"><img alt="Nest" src="<?php echo base_url('assets/imgs/page/about-2.png'); ?>" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="<?php echo base_url('website/shop'); ?>">Mugs</a></h4>
                                                <h4><span>1 × </span>₹800.00</h4>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>

                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="<?php echo base_url('website/shop'); ?>"><img alt="Nest" src="<?php echo base_url('assets/imgs/page/about-3.png'); ?>" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="<?php echo base_url('website/shop'); ?>">T-Shirt</a></h4>
                                                <h4><span>1 × </span>₹3200.00</h4>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                    </ul>

                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Total <span>₹4000.00</span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="<?php echo base_url('website/shopcart'); ?>" class="outline">View cart</a>
                                            <a href="shop-checkout.php">Checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            $user_id   = $this->session->userdata('user_id');
                            $user_name = $this->session->userdata('name');  // FIXED
                            
                            ?>


                            <div class="header-action-icon-2">

                                <?php if (!$user_id) : ?>
                                    <!-- ------------------- NOT LOGGED IN ------------------- -->
                                    <a href="<?php echo base_url('website/login'); ?>">
                                        <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-user.svg'); ?>" />
                                    </a>
                                    <a href="<?php echo base_url('website/login'); ?>">
                                        <span class="lable ml-0">Account</span>
                                    </a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2 account-dropdown">
                                        <ul>
                                            <li><a href="<?php echo base_url('website/login'); ?>"><i class="fi fi-rs-user mr-10"></i>Login</a></li>
                                            <li><a href="<?php echo base_url('login/'); ?>"><i class="fi fi-rs-user mr-10"></i>Vendor Login</a></li>
                                            <li><a href="<?php echo base_url('website/vendor_register'); ?>"><i class="fi fi-rs-user mr-10"></i>Vendor Register</a></li>
                                        </ul>
                                    </div>

                                <?php else : ?>
                                    <!-- ------------------- LOGGED IN ------------------- -->
                                    <a href="<?php echo base_url('website/profile'); ?>">
                                        <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-user.svg'); ?>" />
                                    </a>

                                    <!-- SHOW USER NAME HERE -->
                                    <a href="<?php echo base_url('website/profile'); ?>">
                                        <span class="lable ml-0"><?php echo $user_name; ?></span>
                                    </a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2 account-dropdown">
                                        <ul>
                                            <li><a href="<?php echo base_url('website/profile'); ?>">
                                                    <i class="fi fi-rs-user mr-10"></i>Profile
                                                </a></li>

                                            <li><a href="<?php echo base_url('website/orders'); ?>"><i class="fi fi-rs-box mr-10"></i>Orders</a></li>
                                            <li><a href="#"><i class="fa fa-archive" aria-hidden="true"></i> &nbsp;Demo Orders</a></li>
                                            <!-- <li><a href="#"><i class="fa fa-user-plus" aria-hidden="true"></i> &nbsp;Referrals</a></li> -->

                                            <li><a href="<?php echo base_url('website/logout'); ?>">
                                                    <i class="fi fi-rs-sign-out mr-10"></i>Logout
                                                </a></li>
                                        </ul>
                                    </div>

                                <?php endif; ?>

                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-bottom header-bottom-bg-color sticky-bar ">
        <div class="container">
            <div class="header-wrap header-space-between position-relative">
                <div class="logo logo-width-1 d-block d-lg-none">
                    <a href="index.php"><img src="<?php echo base_url('assets/imgs/theme/logo.jpg'); ?>" alt="logo" /></a>
                </div>
                <div class="header-nav d-none d-lg-flex">
                    <!-- <div class="main-categori-wrap d-none d-lg-block">
                        <a class="categories-button-active" href="#">
                            <span class="fi-rs-apps"></span> <span class="et">Browse</span> All Categories
                            <i class="fi-rs-angle-down"></i>
                        </a>
                        <div class="categories-dropdown-wrap categories-dropdown-active-large font-heading">
                            <div class="d-flex categori-dropdown-inner">
                                <ul>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Visiting Cards</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Stationery</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Letterheads</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" /> Notebooks</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Pet</a>
                                    </li>

                                </ul>
                                <ul class="end">
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Labels, Stickers & Packaging</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Clothing, Caps & Bags</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Mugs, Albums & Gifts</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Invitation and Announcements</a>
                                    </li>
                                    <li>
                                        <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Rain Coats</a>
                                    </li>


                                </ul>
                            </div>
                            <div class="more_slide_open" style="display: none">
                                <div class="d-flex categori-dropdown-inner">
                                    <ul>
                                        <li>
                                            <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Signs, Posters</a>
                                        </li>
                                        <li>
                                            <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Marketing Materials</a>
                                        </li>
                                    </ul>
                                    <ul class="end">
                                        <li>
                                            <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Personalised Pens</a>
                                        </li>
                                        <li>
                                            <a href="shop-fullwidth.php"> <img src="<?php echo base_url(); ?>assets/imgs/theme/icons/arrowri.png" alt="" />Stamps and Ink</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="more_categories"><span class="icon"></span> <span class="heading-sm-1">Show more...</span></div>
                        </div>
                    </div> -->
                    <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading">
                        <nav>
                            <ul>
                                <!-- <li class="hot-deals"><img src="<?php echo base_url(); ?>assets/imgs/theme/icons/icon-hot.svg" alt="hot deals" /><a href="#">Deals</a></li> -->

                                <li>
                                    <a class="active" href="<?php echo base_url('website/') ?>">Home</a>
                                </li>
                                <li class="position-static">
                                    <a href="<?php echo base_url('website/visitingcard'); ?>">Visiting Cards <i class="fi-rs-angle-down"></i></a>
                                    <!-- <i class="fi-rs-angle-down"></i> -->
                                    <ul class="mega-menu">
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Visiting Cards</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Standard Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Classic Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Rounded Corner Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Square Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Leaf Visiting Cards <span class="new">NEW</span></a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Oval Visiting Cards <span class="new">NEW</span></a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Circle Visiting Cards <span class="new">NEW</span></a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top: 30px;">Digital Visiting Cards</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">QR Code Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">NFC Visiting Cards</a></li>
                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Brilliant Finishes</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Spot UV Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Raised Foil Visiting Cards</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top: 30px;">Standard Papers</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Glossy Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Matte Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Bulk Visiting Cards <span class="new">NEW</span></a></li>
                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Specialty Cards</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Magnetic Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Transparent Visiting Cards</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top: 30px;">Premium Papers</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Premium Plus Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Non-Tearable Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Velvet Touch Visiting Cards</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Pearl Visiting Cards <span class="new">NEW</span></a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Kraft Visiting Cards <span class="new">NEW</span></a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Diamond Visiting Cards <span class="new">NEW</span></a></li>
                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Design and Logo <span class="new">NEW</span></a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Design Services</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Logo Maker</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top: 30px;">Visiting Cards Holder</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Engraved Metal Visiting Card Holders</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Metal Visiting Card Holder</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Leatherite Visiting Cards Holder</a></li>
                                                <li><a href="<?php echo base_url('website/visitingcard'); ?>">Premium Metal Card Holders <span class="new">NEW</span></a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>

                                <!-- <li>
                                    <a href="<?php echo base_url('website/about') ?>">About</a>
                                </li> -->
                                <!-- <li>
                                    <a href="<?php echo base_url('website/shop'); ?>">Vendor</a>
                                </li> -->
                                <li class="position-static">
                                    <a href="<?php echo base_url('website/vendors'); ?>">Vendors <i class="fi-rs-angle-down"></i></a>
                                    <ul class="mega-menu">
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Photographers</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Photographers</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Makeup</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Bridal Makeup</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Family Makeup <span class="new">WMG SERVICE</span></a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Planning & Decor</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Wedding Planners</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Decorators</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Virtual Planning</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Virtual planning <span class="new">WMG SERVICE</span></a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Mehndi</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Mehendi Artist</a></li>
                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Music & Dance</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">DJs</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Sangeet Choreographer</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Wedding Entertainment</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Invites & Gifts</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Invitations</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Favors</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Trousseau Packers</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Invitation Gifts</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Mehndi Favors</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">View All Invites & Gifts</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Food</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Catering Services</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Cake</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Chaat & Food Stalls</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Bartenders</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">View All Food</a></li>
                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Pre Wedding Shoot</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Pre Wedding Shoot Locations</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Pre Wedding Photographers</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Bridal Wear</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Bridal Lehengas</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Kanjeevaram / Silk Sarees</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Cocktail Gowns</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Trousseau Sarees</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Bridal Lehenga on Rent</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">View All Bridal Wear</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Groom Wear</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Sherwani</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Wedding Suits / Tuxes</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Sherwani On Rent</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">View All Groom Wear</a></li>
                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Jewellery & Accessories</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Jewellery</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Flower Jewellery</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Bridal Jewellery on Rent</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Accessories</a></li>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">View All Jewellery & Accessories</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Pandits</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Wedding Pandits</a></li>
                                            </ul>
                                            <a class="menu-title" href="#" style="margin-top:30px;">Bridal Grooming</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/vendors'); ?>">Beauty and Wellness</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>

                                <li class="position-static">
                                    <a href="<?php echo base_url('website/shop'); ?>">Wedding Cards <i class="fi-rs-angle-down"></i></a>
                                    <!-- <i class="fi-rs-angle-down"></i> -->
                                    <ul class="mega-menu">
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Cards by Religion</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Hindu</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Muslim</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Sikh</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Christian</a></li>

                                            </ul>

                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Cards by Range</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Under Rs. 10</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Rs. 25 - Rs. 40</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Rs. 40 - Rs. 60</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Rs. 60 - Rs. 85</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Rs. 85 - Rs. 110</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Rs. 110 - Rs. 150</a></li>

                                            </ul>
                                        </li>

                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Luxury Invitation</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Luxury / Exclusive Wedding Cards</a></li>
                                            </ul>
                                        </li>
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Wedding Stationary Section</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Wedding Stationary Items</a></li>
                                            </ul>
                                        </li>

                                    </ul>
                                </li>

                                <li class="position-static">
                                    <a href="#">All Categories <i class="fi-rs-angle-down"></i></a>
                                    <ul class="mega-menu">
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Cards</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Invitation cards</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Shagun Envelope & Gaddi Box</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Wedding Printed Stationary</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Wedding Card Addons</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">E- Invite</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">More</a></li>
                                            </ul>
                                        </li>
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Card By Religion</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Hinduism</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Islam</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Christianity</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Sikhism</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Buddhism</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Jainism</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">More</a></li>
                                            </ul>
                                        </li>
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">Card By Theme</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Floral / Flower Theme</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Dulah-Dulhan Theme</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Mandala Art Theme</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">South Indian Theme</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Royal / Mahal Theme</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Geometrical Theme</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">More</a></li>
                                            </ul>
                                        </li>
                                        <li class="sub-mega-menu sub-mega-menu-width-22">
                                            <a class="menu-title" href="#">All Categories</a>
                                            <ul>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Venue</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Photographer</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">caterer</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Event Planner</a></li>
                                                <li><a href="<?php echo base_url('website/shop'); ?>">Band</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>





                                <!-- <li>
                                    <a href="<?php echo base_url('website/contact'); ?>">Contact</a>
                                </li> -->
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="hotline d-none d-lg-flex">
                    <img src="<?php echo base_url('assets/imgs/theme/icons/icon-headphone.svg'); ?>" alt="hotline" />
                    <p>+91-9999999999<span>24/7 Support Center</span></p>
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
                            <a href="<?php echo base_url('website/login'); ?>">
                                <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-compare.svg'); ?>" />
                                <span class="pro-count blue">0</span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a href="<?php echo base_url('website/login'); ?>">
                                <img alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-heart.svg'); ?>" />
                                <span class="pro-count white">4</span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="<?php echo base_url('website/shopcart'); ?>">
                                <img alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-cart.svg'); ?>" />
                                <span class="pro-count white">2</span>
                            </a>
                            <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                <ul>
                                    <li>
                                        <div class="shopping-cart-img">
                                            <a href="<?php echo base_url('website/shop'); ?>"><img alt="Nest" src="<?php echo base_url('assets\imgs\page\about-2.png'); ?>" /></a>
                                        </div>
                                        <div class="shopping-cart-title">
                                            <h4><a href="<?php echo base_url('website/shop'); ?>">Mugs</a></h4>
                                            <h4><span>1 × </span>₹800.00</h4>
                                        </div>
                                        <div class="shopping-cart-delete">
                                            <a href="#"><i class="fi-rs-cross-small"></i></a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="shopping-cart-img">
                                            <a href="<?php echo base_url('website/shop'); ?>"><img alt="Nest" src="<?php echo base_url('assets\imgs\page\about-3.png'); ?>" /></a>
                                        </div>
                                        <div class="shopping-cart-title">
                                            <h4><a href="<?php echo base_url('website/shop'); ?>">T-Shirt</a></h4>
                                            <h4><span>1 × </span>₹3200.00</h4>
                                        </div>
                                        <div class="shopping-cart-delete">
                                            <a href="#"><i class="fi-rs-cross-small"></i></a>
                                        </div>
                                    </li>
                                </ul>
                                <div class="shopping-cart-footer">
                                    <div class="shopping-cart-total">
                                        <h4>Total <span>₹383.00</span></h4>
                                    </div>
                                    <div class="shopping-cart-button">
                                        <a href="<?php echo base_url('website/shopcart'); ?>">View cart</a>
                                        <a href="shop-checkout.php">Checkout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="header-action-icon-2">
                            <a href="<?php echo base_url('website/login'); ?>">
                                <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-user.svg'); ?>" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="header-bottom header-bottom-bg-color second">
        <div class="container">
            <div class="header-wrap header-space-between position-relative">
                <div class="logo logo-width-1 d-block d-lg-none">
                    <a href="index.php"><img src="<?php echo base_url('assets/imgs/theme/logo.jpg'); ?>" alt="logo" /></a>
                </div>
                <div class="header-nav d-none d-lg-flex">

                    <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading">
                        <nav>
                            <ul>



                                <li class="position-static dropdown">
                                    <a href="<?php echo base_url('website/shop'); ?>" class="dropdown-toggle" data-bs-toggle="dropdown">Cards by Religion</a>
                                    <ul class="dropdown-menu p-3">
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Hindu</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Muslim</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Sikh</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Christian</a></li>

                                    </ul>
                                </li>
                                <li class="position-static dropdown">
                                    <a href="<?php echo base_url('website/shop'); ?>" class="dropdown-toggle" data-bs-toggle="dropdown">Cards by Range</a>
                                    <ul class="dropdown-menu p-3">
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Under Rs. 10</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 10 - Rs. 25</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 25 - Rs. 40</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 40 - Rs. 60</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 60 - Rs. 85</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 85 - Rs. 110</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 110 - Rs. 150</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 150 - Rs. 250</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 250 - Rs. 400</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Rs. 400 - Rs. 600</a></li>
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Above 600</a></li>


                                    </ul>
                                </li>

                                <li class="position-static dropdown">
                                    <a href="<?php echo base_url('website/shop'); ?>" class="dropdown-toggle" data-bs-toggle="dropdown">Luxury Invitation </a>
                                    <ul class="dropdown-menu p-3">
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Under Rs. 10</a></li>



                                    </ul>
                                </li>

                                <li class="position-static dropdown">
                                    <a href="<?php echo base_url('website/shop'); ?>" class="dropdown-toggle" data-bs-toggle="dropdown">Wedding Stationary Section</a>
                                    <ul class="dropdown-menu p-3">
                                        <li><a class="dropdown-item" href="<?php echo base_url('website/shop'); ?>">Under Rs. 10</a></li>



                                    </ul>
                                </li>









                           
                            </ul>
                        </nav>
                    </div>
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
                            <a href="<?php echo base_url('website/login'); ?>">
                                <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-compare.svg'); ?>" />
                                <span class="pro-count blue">0</span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a href="<?php echo base_url('website/login'); ?>">
                                <img alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-heart.svg'); ?>" />
                                <span class="pro-count white">4</span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="<?php echo base_url('website/shopcart'); ?>">
                                <img alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-cart.svg'); ?>" />
                                <span class="pro-count white">2</span>
                            </a>
                            <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                <ul>
                                    <li>
                                        <div class="shopping-cart-img">
                                            <a href="<?php echo base_url('website/shop'); ?>"><img alt="Nest" src="<?php echo base_url('assets\imgs\page\about-2.png'); ?>" /></a>
                                        </div>
                                        <div class="shopping-cart-title">
                                            <h4><a href="<?php echo base_url('website/shop'); ?>">Mugs</a></h4>
                                            <h4><span>1 × </span>₹800.00</h4>
                                        </div>
                                        <div class="shopping-cart-delete">
                                            <a href="#"><i class="fi-rs-cross-small"></i></a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="shopping-cart-img">
                                            <a href="<?php echo base_url('website/shop'); ?>"><img alt="Nest" src="<?php echo base_url('assets\imgs\page\about-3.png'); ?>" /></a>
                                        </div>
                                        <div class="shopping-cart-title">
                                            <h4><a href="<?php echo base_url('website/shop'); ?>">T-Shirt</a></h4>
                                            <h4><span>1 × </span>₹3200.00</h4>
                                        </div>
                                        <div class="shopping-cart-delete">
                                            <a href="#"><i class="fi-rs-cross-small"></i></a>
                                        </div>
                                    </li>
                                </ul>
                                <div class="shopping-cart-footer">
                                    <div class="shopping-cart-total">
                                        <h4>Total <span>₹383.00</span></h4>
                                    </div>
                                    <div class="shopping-cart-button">
                                        <a href="<?php echo base_url('website/shopcart'); ?>">View cart</a>
                                        <a href="shop-checkout.php">Checkout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="header-action-icon-2">
                            <a href="<?php echo base_url('website/login'); ?>">
                                <img class="svgInject" alt="Nest" src="<?php echo base_url('assets/imgs/theme/icons/icon-user.svg'); ?>" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
</header>
<div class="mobile-header-active mobile-header-wrapper-style">
    <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-top">
            <div class="mobile-header-logo">
                <a href="index.php"><img src="<?php echo base_url('assets/imgs/theme/logo.jpg'); ?>" alt="logo" /></a>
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
                        <li>
                            <a class="active" href="index.php">Home</a>
                        </li>
                        <li>
                            <a href="page-about.php">About</a>
                        </li>
                        <li>
                            <a href="shop-fullwidth.php">Shop</a>
                        </li>
                        <!-- <li>
                            <a href="vendor-guide.php">Apply Vendor</a>
                        </li> -->
                        <!-- <li>
                            <a href="blog-category-grid.php">Blogs</a>
                        </li> -->
                        <li>
                            <a href="page-contact.php">Contact</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/login'); ?>">Demo Cart</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/shopcart'); ?>">Cart</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/login'); ?>">Wishlist</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/login'); ?>">Profile</a>
                        </li>

                    </ul>
                </nav>
                <!-- mobile menu end -->
            </div>
            <div class="mobile-header-info-wrap">
                <div class="single-mobile-header-info">
                    <a href="page-contact.php"><i class="fi-rs-marker"></i>Address : Ranchi, Jharkhand </a>
                </div>
                <div class="single-mobile-header-info">
                    <a h<?php echo base_url('website/login'); ?>"><i class="fi-rs-user"></i>Log In / Sign Up </a>
                </div>
                <div class="single-mobile-header-info">
                    <a href="#"><i class="fi-rs-headphones"></i> +91-9876543210 </a>
                </div>
            </div>
            <div class="mobile-social-icon mb-50">
                <h6 class="mb-15">Follow Us</h6>
                <a href="#"><img src="<?php echo base_url('assets/imgs/theme/icons/icon-facebook-white.svg'); ?>" alt="" /></a>
                <a href="#"><img src="<?php echo base_url('assets/imgs/theme/icons/icon-twitter-white.svg'); ?>" alt="" /></a>
                <a href="#"><img src="<?php echo base_url('assets/imgs/theme/icons/icon-instagram-white.svg'); ?>" alt="" /></a>
                <a href="#"><img src="<?php echo base_url('assets/imgs/theme/icons/icon-pinterest-white.svg'); ?>" alt="" /></a>
                <a href="#"><img src="<?php echo base_url('assets/imgs/theme/icons/icon-youtube-white.svg'); ?>" alt="" /></a>
            </div>
            <div class="site-copyright">Copyright 2023 © Advertise Plus. All rights reserved. Powered by Brightcode.</div>
        </div>
    </div>
</div>
<!-- Quick view -->
<div class="modal fade custom-modal" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                        <div class="detail-gallery">
                            <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                            <!-- MAIN SLIDES -->
                            <div class="product-image-slider">
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-2.jpg'); ?>" alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-1.jpg'); ?>" alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-3.jpg'); ?>" alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-4.jpg'); ?>" alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-5.jpg'); ?>" alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-6.jpg'); ?>" alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="<?php echo base_url('assets/imgs/shop/product-16-7.jpg'); ?>" alt="product image" />
                                </figure>
                            </div>
                            <!-- THUMBNAILS -->
                            <div class="slider-nav-thumbnails">
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-3.jpg'); ?>" alt="product image" /></div>
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-4.jpg'); ?>" alt="product image" /></div>
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-5.jpg'); ?>" alt="product image" /></div>
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-6.jpg'); ?>" alt="product image" /></div>
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-7.jpg'); ?>" alt="product image" /></div>
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-8.jpg'); ?>" alt="product image" /></div>
                                <div><img src="<?php echo base_url('assets/imgs/shop/thumbnail-9.jpg'); ?>" alt="product image" /></div>
                            </div>
                        </div>
                        <!-- End Gallery -->
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="detail-info pr-30 pl-30">
                            <span class="stock-status out-stock"> Sale Off </span>
                            <h3 class="title-detail"><a href="<?php echo base_url('website/shop'); ?>" class="text-heading">Invitation Card For All Religion - 982</a></h3>
                            <div class="product-detail-rating">
                                <div class="product-rate-cover text-end">
                                    <div class="product-rate d-inline-block">
                                        <div class="product-rating" style="width: 90%"></div>
                                    </div>
                                    <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                </div>
                            </div>
                            <div class="clearfix product-price-cover">
                                <div class="product-price primary-color float-left">
                                    <span class="current-price text-brand">₹38</span>
                                    <span>
                                        <span class="save-price font-md color3 ml-15">26% Off</span>
                                        <span class="old-price font-md ml-15">₹52</span>
                                    </span>
                                </div>
                            </div>
                            <div class="detail-extralink mb-30">
                                <div class="detail-qty border radius">
                                    <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                    <span class="qty-val">1</span>
                                    <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                </div>
                                <div class="product-extra-link2">
                                    <button type="submit" class="button button-add-to-cart"><i class="fi-rs-shopping-cart"></i>Add to cart</button>
                                </div>
                            </div>
                            <div class="font-xs">
                                <ul>
                                    <li class="mb-5">Vendor: <span class="text-brand">Nest</span></li>
                                    <li class="mb-5">MFG:<span class="text-brand"> Jun 4.2022</span></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>