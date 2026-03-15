<header class="header-area header-style-1 header-height-2">
    <!--<div class="mobile-promotion">-->
    <!--    <span>Grand opening, <strong>up to 15%</strong> off all items. Only <strong>3 days</strong> left</span>-->
    <!--</div>-->
    <!-- <div class="header-top header-top-ptb-1 d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-3 col-lg-4">
                    <div class="header-info">
                        <ul>
                            <li><a href="<?php echo base_url("website/pageabout"); ?>">About Us</a></li>
                            <li><a href="<?php echo base_url("website/pageaccount"); ?>">My Account</a></li>
                            <li><a href="<?php echo base_url("website/shopwishlist"); ?>">Wishlist</a></li>
                            <li><a href="<?php echo base_url("website/shoporder"); ?>">Order Tracking</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-4">
                    <div class="text-center">
                        <div id="news-flash" class="d-inline-block">
                            <ul>
                                <li>100% Secure delivery without contacting the courier</li>
                                <li>Supper Value Deals - Save more with coupons</li>
                                <li>Trendy 25silver jewelry, save up 35% off today</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4">
                    <div class="header-info header-info-right">
                        <ul>
                            <li>Need help? Call Us: <strong class="text-brand"> + 1800 900</strong></li>
                            <li>
                                <a class="language-dropdown-active" href="#">English <i class="fi-rs-angle-small-down"></i></a>
                                <ul class="language-dropdown">
                                    <li>
                                        <a href="#"><img src="assets/imgs/theme/flag-fr.png" alt="" />Français</a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/imgs/theme/flag-dt.png" alt="" />Deutsch</a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/imgs/theme/flag-ru.png" alt="" />Pусский</a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a class="language-dropdown-active" href="#">USD <i class="fi-rs-angle-small-down"></i></a>
                                <ul class="language-dropdown">
                                    <li>
                                        <a href="#"><img src="assets/imgs/theme/flag-fr.png" alt="" />INR</a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/imgs/theme/flag-dt.png" alt="" />MBP</a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="assets/imgs/theme/flag-ru.png" alt="" />EU</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <style>
        .search-style-2 form input {
            background-image: none !important;
        }

        .search-suggestions {
            position: absolute;
            background: #fff;
            border: 1px solid #ccc;
            border-top: none;
            width: 100%;
            z-index: 999;
            max-height: 300px;
            overflow-y: auto;
            display: none;
            /* Hidden initially */
            top: 53px;
            left: 0px;
        }

        .search-suggestions ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .search-suggestions li {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }

        .search-suggestions li:hover {
            background-color: #f2f2f2;
        }

        @media(max-width:430px) {

            /* .search-suggestions {
                position: fixed;
                top: 126px;
            } */
            .search-style-2 form button {
                position: relative;
                top: 25px;
            }

            .search-style-2 form {
                position: static;
            }

            .search-suggestions {
                position: absolute;
                width: 91%;
                top: 86px;
                left: 15px;
            }
        }
    </style>
    <div class="header-middle header-middle-ptb-1 d-lg-block" style="background-color: #fff;">
        <div class="container">
            <div class="header-wrap">
                <div class="logo logo-width-1 d-lg-block d-none">
                    <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url('assets/imgs/banner/logo.png') ?>" alt="logo"></a>
                </div>
                <div class="header-right">
                    <?php $cat = $this->db->get_where('category', array('status' => 1))->result_array(); ?>
                    <div class="search-style-2">
                        <form method="GET" action="<?php echo base_url('website/searchproduct'); ?>" style="border: 2px solid #cda63f;">
                            <select name="category" class="select-active" id="categorySelect">
                                <option value="all">All Categories</option>
                                <?php foreach ($cat as $c) : ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : ''; ?>>
                                        <?php echo $c['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" id="searchInput" name="search" placeholder="Search for items..." />
                            <button type="submit" style="background-color:white !important; font-size:16px">Search</button>
                            <div id="results-container" class="search-suggestions"></div>
                        </form>


                        <script>
                            $('#searchInput, #categorySelect').on('change keyup', function() {
                                var search = $('#searchInput').val();
                                var category = $('#categorySelect').val();

                                if (search.length > 0) {
                                    $.ajax({
                                        url: '<?= base_url("website/search_ajax") ?>',
                                        method: 'GET',
                                        data: {
                                            search: search,
                                            category: category
                                        },
                                        success: function(response) {
                                            // console.log(response);
                                            const res = JSON.parse(response);
                                            const base_url = "<?php echo base_url(); ?>"
                                            let output = '<ul>';
                                            if (res.product.length > 0) {
                                                res.product.forEach(function(item) {
                                                    output += `<a href="${base_url}website/shopproductgrocery?product_id=${item.id}&category=${item.cat_id}&subcategory=${item.subcat_id}"><li>${item.product_name}</li></a>`;
                                                });
                                            } else {
                                                output += '<li>No results found</li>';
                                            }
                                            output += '</ul>';
                                            $('#results-container').html(output).fadeIn();
                                            // console.log(res);
                                            // $('#results-container').html(response);
                                        }
                                    });
                                } else {
                                    $('#results-container').fadeOut();
                                }
                            });
                        </script>
                    </div>

                    <div class="header-action-right">
                        <div class="header-action-2">
                            <!-- <div class="search-location">
                                <form action="#">
                                    <select class="select-active">
                                        <option>Your Location</option>
                                        <option>Alabama</option>
                                        <option>Alaska</option>
                                        <option>Arizona</option>
                                        <option>Delaware</option>
                                        <option>Florida</option>
                                        <option>Georgia</option>
                                        <option>Hawaii</option>
                                        <option>Indiana</option>
                                        <option>Maryland</option>
                                        <option>Nevada</option>
                                        <option>New Jersey</option>
                                        <option>New Mexico</option>
                                        <option>New York</option>
                                    </select>
                                </form>
                            </div> -->
                            <div class="header-action-icon-2">
                                <a href="<?php echo !empty($_SESSION['details']) ? base_url("website/orderfooddetails") : base_url('website/login'); ?>">
                                    <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-compare.svg') ?>" />
                                    <?php
                                    $cust_id = $_SESSION['details']['id'];
                                    $this->db->where('cust_id', $cust_id);
                                    $order_count = $this->db->count_all_results('order');
                                    // echo $order_count;
                                    ?>
                                    <span class="pro-count blue"><?php if (!empty($_SESSION['details'])) {
                                                                        echo $order_count;
                                                                    } else {
                                                                        echo '';
                                                                    }  ?></span>
                                </a>
                                <a href="<?php echo !empty($_SESSION['details']) ? base_url("website/orderfooddetails") : base_url('website/login'); ?>"><span class="lable ml-0">Order</span></a>
                            </div>
                            <div class="header-action-icon-2">
                                <?php
                                if (!empty($_SESSION['details'])) {
                                    $cust_id = $_SESSION['details']['id'];
                                    $this->db->where(array('cust_id' => $cust_id, 'status' => 1, 'wishlist_status' => 1));
                                    $wishlist_count = $this->db->count_all_results('cart');
                                    // print_r($this->db->last_query()); die;
                                } else {
                                    $wishlist_count = '';
                                }
                                ?>
                                <a href="<?php echo base_url("website/wishlist"); ?>">
                                    <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-heart.svg') ?>" />
                                    <span class="pro-count blue"><?php echo $wishlist_count; ?></span>
                                </a>
                                <a href="<?php echo base_url("website/wishlist"); ?>"><span class="lable">Wishlist</span></a>
                            </div>
                            <div class="header-action-icon-2">
                                <?php
                                if (!empty($_SESSION['details'])) {
                                    $cust_id = $_SESSION['details']['id'];
                                    $this->db->where(array('cust_id' => $cust_id, 'status' => 1, 'wishlist_status' => 0));
                                    $cart_count = $this->db->count_all_results('cart');
                                    // print_r($this->db->last_query()); die;
                                } else {
                                    $cart_count = '';
                                }
                                ?>

                                <a class="mini-cart-icon" href="<?php echo base_url("website/cart"); ?>">
                                    <img alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-cart.svg') ?>" />
                                    <span class="pro-count blue"><?php echo $cart_count; ?></span>
                                </a>
                                <a href="<?php echo base_url("website/cart"); ?>"><span class="lable">Cart</span></a>

                            </div>
                            <?php if (!empty($_SESSION['details'])) { ?>
                                <div class="header-action-icon-2">
                                    <a href="<?php echo base_url("website/pageaccount"); ?>">
                                        <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-user.svg') ?>" />
                                    </a>
                                    <a href="#"><span class="lable ml-0">Account</span></a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2 account-dropdown">
                                        <ul>
                                            <li>
                                                <a href="<?php echo base_url("website/pageaccount"); ?>"><i class="fi fi-rs-user mr-10"></i>My Account</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo base_url("website/venderlogout"); ?>"><i class="fi fi-rs-sign-out mr-10"></i>Sign out</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="header-action-icon-2">
                                <!-- <a href="<?php echo base_url("website/pageaccount"); ?>">
                                    <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-user.svg') ?>" />
                                </a>
                                <a href="<?php echo base_url("website/pageaccount"); ?>"><span class="lable ml-0">Account</span></a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2 account-dropdown">
                                    <ul>
                                        <li>
                                            <a href="<?php echo base_url("website/pageaccount"); ?>"><i class="fi fi-rs-user mr-10"></i>My Account</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url("website/pageaccount"); ?>"><i class="fi fi-rs-location-alt mr-10"></i>Order Tracking</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url("website/pageaccount"); ?>"><i class="fi fi-rs-label mr-10"></i>My Voucher</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url("website/shopwishlist"); ?>"><i class="fi fi-rs-heart mr-10"></i>My Wishlist</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url("website/pageaccount"); ?>"><i class="fi fi-rs-settings-sliders mr-10"></i>Setting</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url("website/pagelogin"); ?>"><i class="fi fi-rs-sign-out mr-10"></i>Sign out</a>
                                        </li>
                                    </ul>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .sasu:hover {
            background-color: green !important;
        }

        @media only screen and (max-width: 768px) {
            .logo.logo-width-1 {
                left: 32% !important;
            }
        }
    </style>
    <!------------------------------------------------------------- NAVBAR -------------------------------------------------------------------------->
    <div class="header-bottom header-bottom-bg-color sticky-bar">
        <div class="container">
            <div class="header-wrap header-space-between position-relative">
                <div class="logo logo-width-1 d-block d-lg-none">
                    <a href="<?php echo base_url("website/index"); ?>"><img src="<?php echo file_url('assets/imgs/banner/logo.png') ?>" alt="logo" style="padding-top:10px;" /></a>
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


                                <li>
                                    <a href="<?php echo base_url("website/contact"); ?>">Contact</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url("website/wishlist"); ?>">Wishlist</a>
                                </li>
                                <li>
                                    <!-- <li>
                                    <a href="<php echo base_url("website/shopcart"); ?>">Shop</a>
                                </li> -->


                                    <a href="<?php echo base_url("website/cart"); ?>">Cart</a>
                                </li>

                                <?php
                                if (!empty($_SESSION['details'])) { // print_r($_SESSION['details']); die;

                                    // print_r($customer_details); die;
                                ?>
                                    <!-- <li><a href="<?php //echo base_url("website/venderlogout"); 
                                                        ?>" style="color: red;"><?php echo $customer_details['name']; ?> </a><i class="far fa-arrow-circle-right"></i></li> -->
                                    <li><a href="<?php echo base_url("website/venderlogout"); ?>">Logout</a></li><?php
                                                                                                                } else {
                                                                                                                    ?>
                                    <!-- <li><a href="#">Login <i class="fi-rs-angle-down"></i></a>
                                        <ul class="sub-menu">
                                            <li><a href="<?php echo base_url("website/login"); ?>">User Login</a></li>
                                            <li><a href="<?php echo api_url("admin"); ?>">Vendor Login</a></li>
                                        </ul>
                                    </li> -->
                                    <?php if (!empty($_SESSION['details'])) {
                                    ?>
                                        <li><a href="<?php echo base_url("website/venderlogout"); ?>"><?php echo $_SESSION['details']['name']; ?></a></li>
                                        <li><a href="<?php echo base_url("website/venderlogout"); ?>">Logout</a></li><?php
                                                                                                                    } else {
                                                                                                                        ?>
                                        <li><a href="#">Login <i class="fi-rs-angle-down"></i></a>
                                            <ul class="sub-menu">
                                                <li><a href="<?php echo base_url("website/login"); ?>">User Login</a></li>
                                                <li><a href="<?php echo api_url("admin"); ?>">Vendor Login</a></li>
                                            </ul>
                                        </li>
                                    <?php
                                                                                                                    } ?>
                                <?php
                                                                                                                } ?>
                                <!-- <li>
                                    <a href="<?php echo base_url("website/food"); ?>" ><span class="sasu"  style="background-color:#cda63f;color:#fff;border-radius:5px; padding:10px">Food</span></a>
                                </li> -->
                                <!-- <li>
                                    <a href="<?php echo base_url("website/index"); ?>" ><span class="sasu"  style="background-color:#cda63f;color:#fff;border-radius:5px; padding:10px">Grocery</span></a>
                                </li> -->

                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="hotline d-none d-lg-flex">
                    <img src="<?php echo file_url('assets/imgs/theme/icons/icon-headphone.svg') ?>" alt="hotline" />
                    <p>79037-38785<span>24/7 Support Center</span></p>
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
                            <a href="<?php echo !empty($_SESSION['details']) ? base_url("website/orderfooddetails") : base_url('website/login'); ?>">
                                <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-compare.svg') ?>" />
                                <?php
                                $cust_id = $_SESSION['details']['id'];
                                $this->db->where('cust_id', $cust_id);
                                $order_count = $this->db->count_all_results('order');
                                // echo $order_count;
                                ?>
                                <span class="pro-count blue"><?php if (!empty($_SESSION['details'])) {
                                                                    echo $order_count;
                                                                } else {
                                                                    echo 0;
                                                                }  ?></span>
                            </a>
                            <a href="<?php echo !empty($_SESSION['details']) ? base_url("website/orderfooddetails") : base_url('website/login'); ?>"><span class="lable ml-0">Order</span></a>
                        </div>
                        <div class="header-action-icon-2">
                            <?php
                            if (!empty($_SESSION['details'])) {
                                $cust_id = $_SESSION['details']['id'];
                                $this->db->where(array('cust_id' => $cust_id, 'status' => 1, 'wishlist_status' => 1));
                                $wishlist_count = $this->db->count_all_results('cart');
                                // print_r($this->db->last_query()); die;
                            } else {
                                $wishlist_count = 0;
                            }
                            ?>
                            <a href="<?php echo base_url("website/wishlist"); ?>">
                                <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-heart.svg') ?>" />
                                <span class="pro-count blue"><?php echo $wishlist_count; ?></span>
                            </a>
                            <a href="<?php echo base_url("website/wishlist"); ?>"><span class="lable">Wishlist</span></a>
                        </div>
                        <div class="header-action-icon-2">
                            <?php
                            if (!empty($_SESSION['details'])) {
                                $cust_id = $_SESSION['details']['id'];
                                $this->db->where(array('cust_id' => $cust_id, 'status' => 1, 'wishlist_status' => 0));
                                $cart_count = $this->db->count_all_results('cart');
                                // print_r($this->db->last_query()); die;
                            } else {
                                $cart_count = 0;
                            }
                            ?>

                            <a class="mini-cart-icon" href="<?php echo base_url("website/cart"); ?>">
                                <img alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-cart.svg') ?>" />
                                <span class="pro-count blue"><?php echo $cart_count; ?></span>
                            </a>
                            <a href="<?php echo base_url("website/cart"); ?>"><span class="lable">Cart</span></a>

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
                    <input type="text" placeholder="Search for items…" />
                    <button type="submit"><i class="fi-rs-search"></i></button>
                </form>
            </div>
            <div class="mobile-menu-wrap mobile-header-border">

                <nav>
                    <ul class="mobile-menu font-heading">
                        <?php if (!empty($_SESSION['details'])) { ?>
                            <!-- <div class="header-action-icon-2"> -->
                            <!-- <a href="<?php echo base_url("website/pageaccount"); ?>">
                                            <img class="svgInject" alt="Nest" src="<?php echo file_url('assets/imgs/theme/icons/icon-user.svg') ?>" />
                                        </a> -->
                            <li><a href="<?php echo base_url("website/pageaccount"); ?>"><span class="lable ml-0">Account</span></a></li>

                            <!-- <div class="cart-dropdown-wrap cart-dropdown-hm2 account-dropdown">
                                            <ul>
                                                <li>
                                                    <a href="<?php echo base_url("website/pageaccount"); ?>"><i class="fi fi-rs-user mr-10"></i>My Account</a>
                                                </li>
                                                <li>
                                                    <a href="<?php echo base_url("website/venderlogout"); ?>"><i class="fi fi-rs-sign-out mr-10"></i>Sign out</a>
                                                </li>
                                            </ul>
                                        </div> -->
                            <!-- </div> -->
                        <?php } ?>
                        <!-- <a href="<?php echo base_url("website/food"); ?>"><span class="sasu" style="background-color:#cda63f;color:#fff;border-radius:5px; padding:10px">Food</span></a>&nbsp;&nbsp;&nbsp; -->
                        <!-- <a href="<?php echo base_url("website/index"); ?>"><span class="sasu" style="background-color:#cda63f;color:#fff;border-radius:5px; padding:10px">Grocery</span></a> -->
                        <li><a href="<?php echo base_url("website/index"); ?>">Home</a></li>
                        <li><a href="<?php echo base_url("website/pageabout"); ?>">About Us</a></li>
                        <!-- <li><a href="#">Login</a>
                            <ul class="sub-menu">
                                <li><a href="<?php echo base_url("website/login"); ?>">User Login</a></li>
                                <li><a href="<?php echo api_url("admin"); ?>">Vendor Login</a></li>
                            </ul>
                        </li> -->
                        <?php if (!empty($_SESSION['details'])) {
                        ?>
                            <li><a href="<?php echo base_url("website/venderlogout"); ?>">Logout</a></li><?php
                                                                                                        } else {
                                                                                                            ?>
                            <li><a href="#">Login </a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo base_url("website/login"); ?>">User Login</a></li>
                                    <li><a href="<?php echo api_url("admin"); ?>">Vendor Login</a></li>
                                </ul>
                            </li>
                        <?php
                                                                                                        } ?>
                        <li><a href="<?php echo base_url("website/cart"); ?>">Cart</a></li>
                        <li><a href="<?php echo base_url("website/contact"); ?>">Contact</a></li>


                    </ul>
                </nav>
                <!-- mobile menu end -->
            </div>
            <div class="mobile-header-info-wrap">
                <div class="single-mobile-header-info">
                    <a href="https://g.co/kgs/vtbWDVT"><i class="fi-rs-marker"></i> Our location </a>
                </div>
                <?php if (empty($_SESSION['details'])) {
                ?>
                    <div class="single-mobile-header-info">
                        <a href="<?php echo base_url("website/login"); ?>"><i class="fi-rs-user"></i>Log In / Sign Up </a>
                    </div>
                <?php } ?>
                <div class="single-mobile-header-info">
                    <a href="#"><i class="fi-rs-headphones"></i>(+91) - 79037 - 38785 </a>
                </div>
            </div>
            <div class="mobile-social-icon mb-50">
                <h6 class="mb-15">Follow Us</h6>
                <a href="https://www.facebook.com/profile.php?id=61575610645358"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-facebook-white.svg') ?>" alt="" /></a>
                <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-twitter-white.svg') ?>" alt="" /></a>
                <a href="https://www.instagram.com/sinfo_kart/"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-instagram-white.svg') ?>" alt="" /></a>
                <a href="#"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-pinterest-white.svg') ?>" alt="" /></a>
                <a href="https://www.youtube.com/channel/UCtWF0qzBfwgeubBDN420QcA"><img src="<?php echo file_url('assets/imgs/theme/icons/icon-youtube-white.svg') ?>" alt="" /></a>
            </div>
            <div class="site-copyright">Copyright 2025 © Sinfokart.com. All rights reserved.</div>
        </div>
    </div>
</div>