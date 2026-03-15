<style>
    .mobile_footer {
        display: none;
    }

    .cartdetails {
        display: none;
    }

    @media(max-width:430px) {
        #body-overlay {
            display: block;
        }

        body {
            padding-bottom: 80px !important;
        }

        /* .footer-area {
            display: none;
        } */

        .mobile_footer {
            display: flex;
            justify-content: space-between;
        }

        .cartdetails {
            display: block;
            margin: 10px 0px;
            padding: 0px 10px;
            background: none;
        }

        .cartmargin {
            background: black;
            color: white;
            border-radius: 7px;
        }
    }
</style>

<style>
    .footer-item .item_text {
        color: grey;
        /* Default color */
        transition: color 0.3s ease;
    }

    .footer-item.active .item_text {
        color: red;
        /* Active color */
    }
</style>

<style>
    .search i {
        color: grey;
        /* Default color */
        transition: color 0.3s ease;
    }

    .search.active svg {
        color: red !important;
        /* Active color when search is open */
    }
</style>

<div class="body-overlay" id="body-overlay"></div>

<div class="td-search-popup" id="td-search-popup">
    <form action="<?= base_url('shop'); ?>" class="search-form">
        <div class="form-group">
            <input type="text" name="search" class="form-control" placeholder="Search.....">
        </div>
        <button type="submit" class="submit-btn"><i class="fa fa-search"></i></button>
    </form>
</div>

<div style="position: sticky; bottom: 0px; z-index: 10000; background: white;">
    <div class="mobile_footer" style="padding: 10px 16px 17px 20px; position: fixed; bottom: 0px; width: -webkit-fill-available; background: white; box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px, rgb(209, 213, 219) 0px 0px 0px 1px inset;">
        <!-- <div class="footer-item" data-page="home" style=" display: flex; flex-direction: column; align-items: center;" onclick="window.location.href='<?php echo base_url(); ?>'">
                <div><i class="fas fa-smile icon" style="font-size: medium;"></i></div>
                <div class="item_text" style="font-size: small; font-weight: bolder;">
                    ZestyBasket
                </div>
            </div> -->

        <div class="footer-item" data-page="home" style=" display: flex; flex-direction: column; align-items: center;" onclick="window.location.href='<?php echo base_url(); ?>'">
            <div><img class="svg-icon" id="licking_logo" src="<?php echo base_url("assets/images/black_licking.png"); ?>" style="height: 18px; width:47px"></div>
            <div class="item_text" style="font-size: small; font-weight: bolder;">
                ZestyBasket
            </div>
        </div>



        <div class="footer-item" data-page="category" style="display: flex; flex-direction: column; align-items: center;">
            <form method="post" action="<?php echo base_url("website/allCategorySubCat") ?>">
                <button style="background: none; border: none; font-weight: 400; color: #5f5f5f;">
                    <div><i class="fas fa-layer-group icon"></i></div>
                    <div class="item_text" style="font-size: small; font-weight: bolder;">
                        Category
                    </div>
                </button>
            </form>
        </div>

        <div class="footer-item" data-page="search" style="display: flex; flex-direction: column; align-items: center;">
            <!-- <div><i class="fas fa-search"></i></div>
            <div style="font-size: small; font-weight: bolder;">
                Search
            </div> -->
            <!-- <a class="search" href="#"><i class="fas fa-search"></i></a> -->
            <div>
                <a class="search" href="#"><i class="fas fa-search icon"></i></a>
            </div>
            <div class="item_text search_text" style="font-size: small; font-weight: bolder;">
                Search
            </div>
        </div>

        <div class="footer-item" data-page="account" style="display: flex; flex-direction: column; align-items: center;">

            <?php if (isset($_SESSION['userdetails'])) { ?>
                <button type="button" class="USERBTN" style="color: #5f5f5f !important;" onclick="window.location.href='<?php echo base_url('website/profile'); ?>'">
                    <div><i class="far fa-user icon"></i></div>
                    <div class="item_text" style="font-size: small; font-weight: bolder;">
                        Account
                    </div>
                </button>
                <!--    <button type="button" class="profile_button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                  <img src="<?= base_url('assets/website/images/08.png'); ?>">
                                </button> -->
            <?php } else { ?>
                <div><i class="far fa-user icon" onclick="window.location.href='<?php echo base_url('webuserlogin'); ?>'"></i>
                </div>
                <div class="item_text" style="font-size: small; font-weight: bolder;">
                    Account
                </div>
            <?php } ?>

        </div>



        <!-- <div>
    <div>
      <div><span style="background-color: #fc913a; padding: 5px 7px; border-radius: 50%; font-size: x-small; color: white;"><i class="fas fa-bolt"></i></span> <span style="font-weight: 700;">Delivery</span></div>
      <div style="font-size: smaller; float: inline-end;line-height: 7px;">in 90 min</div>
    </div>
  </div> -->
    </div>
</div>

<style>
    @media (max-width:430px) {
        .contact_info_list {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .footer-inner {
            text-align: center
        }

        .copyright-area {
            font-size: smaller;
        }

        .copyright-company {
            font-size: x-small;
            text-align: center;
        }

    }

    .social-area a:hover i {
        color: red !important;
    }
</style>


<!-- footer area start -->
<footer class="footer-area pd-top-100">
    <div class="footer-inner padding-top-100 padding-bottom-65">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="logo">
                        <a class="main-logo" href="<?= base_url('index'); ?>">
                            <center><img src="<?= base_url('assets/images/logogo.jpg'); ?>" alt="img" width="25%" class="mb-3"></center>
                        </a>

                    </div>
                </div>
                <div class="col-lg-9 col-sm-9">
                    <div class="footer-widget widget">

                        <ul class="contact_info_list">
                            <li class="single-info-item">
                                <!--<img src="<?= base_url('web_assets/img/icon/location.png'); ?>" alt="icon">-->
                                <i class="fas fa-map-marker" style="font-size: 24px; color: #ed4158; line-height: 18px; margin-top: 3px; margin-right: 13px;"></i>
                                <div class="details" style="white-space: nowrap;">
                                    Bariyatu Ranchi, Jharkhand.
                                </div>
                            </li>
                            <li class="single-info-item">
                                <i class="fas fa-envelope-open" style="font-size: 24px; color: #ed4158; line-height: 18px; margin-top: 3px; margin-right: 13px;"></i>
                                <div class="details" style="white-space: nowrap;">
                                    <!-- info@zestybasket.in -->
                                    info.zestybasket@gmail.com
                                </div>
                            </li>
                            <li class="single-info-item">
                                <i class="fas fa-phone-volume" style="font-size: 24px; color: #ed4158; line-height: 18px; margin-top: 3px; margin-right: 13px;"></i>
                                <div class="details" style="white-space: nowrap;">
                                    +91-8207843569
                                </div>
                            </li>
                        </ul>
                        <ul class="social-area mt-md-0 mt-2">
                            <li><a href="https://www.facebook.com/ZestyBasket"><i style="color: #000; font-size:24px" class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/zestybasket/"><i style="color: #000; font-size:24px" class="fab fa-instagram-square"></i></a></li>
                            <li><a href="https://www.pinterest.com/Zestybasket/"><i style="color: #000; font-size:24px" class="fab fa-pinterest"></i></a></li>
                            <li><a href="https://x.com/ZestyBasket25"><i style="color: #000; font-size:24px" class="fab fa-twitter"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/zestybasket/?viewAsMember=true"><i style="color: #000; font-size:24px" class="fab fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-sm-3">
                    <div class="footer-widget widget widget_link">
                        <h4 class="widget-title" style="margin-bottom: auto;">Quick Links</h4>
                        <ul>
                            <a class="main-logo" href="<?= base_url('index'); ?>">
                                <li>Home</li>
                            </a>
                            <a class="main-logo" href="<?= base_url('aboutus'); ?>">
                                <li>About</li>
                            </a>
                            <!--<a class="main-logo" href="<?= base_url('shop'); ?>">-->
                            <!--    <li>Shop</li>-->
                            <!--</a>-->
                            <a class="main-logo" href="<?= base_url('privacy-policy'); ?>">
                                <li>Privacy Policy</li>
                            </a>
                            <a class="main-logo" href="<?= base_url('contact'); ?>">
                                <li>Contact Us</li>
                            </a>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start text-center">
                    <div class="copyright-area">
                        <p>© 2025 ZestyBasket. All Rights Reserved.</p>
                    </div>
                </div>
                <div class="col-md-6 copyright-company">
                    <p>Designed By Brightcode Software Services Pvt Ltd</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer area end -->

<!-- back-to-top end -->
<div class="back-to-top">
    <span class="back-top"><i class="fas fa-angle-double-up"></i></span>
</div>

<?php
if ($this->session->userdata('userdetails')) {
    $userdata = $this->session->userdata('userdetails');
    $userid = $userdata['id'];
    $total_in_cart = $this->db->get_where('cart', array('cust_id' => $userid, 'status' => 1))->num_rows();
    // $cartdata =  $this->db->get_where('cart',array('cust_id'=>$userid,'status'=> 1))->result_array();
    // print_r($userid);die;
    if ($total_in_cart > 0) {
?>
        <style>
            @media(max-width:430px) {
                /* body {
                                                    padding-bottom: 135px !important;
                                                } */
            }
        </style>
        <?php
        $this->db->select('t2.*,t1.qty');
        $this->db->from('cart as t1');
        $this->db->join('product as t2', 't1.pid=t2.id', 'left');
        $this->db->where(array('t1.cust_id' => $userid, 't1.status' => 1, 't2.publish_status' => 1,));
        $qry = $this->db->get();
        // echo $this->db->last_query();die;
        $cartdata = $qry->result_array();
        $totalprice = 0;
        foreach ($cartdata as $cart) { //   code...
            $oneprd_price = $cart['price'] * $cart['qty'];
            $totalprice = $totalprice + $oneprd_price;
        }
    }

    if ($total_in_cart > 0) { ?>

        <div class="container-fluid cartdetails" id="database_cart">
            <a href="<?= base_url('website/Cart'); ?>">
                <div class="row cartmargin">
                    <div class="col-md-6 col-6">
                        <span style="float:left;" class="m-2">
                            <?php echo $total_in_cart; ?> ITEM | ₹ <?php echo $totalprice; ?>
                        </span>
                    </div>
                    <div class="col-md-6 col-6">
                        <span style="float:right;" class="m-2"><i class="fa fa-shopping-cart"></i>View Cart</span>
                    </div>
                </div>
            </a>
        </div>
    <?php
    }
} else {
    $cartdata = $this->session->userdata('mycart');
    $total_in_cart = 0;
    if (!empty($cartdata) && $cartdata != array()) {
        $total_in_cart = count($cartdata);
        $totalprice = 0;
        foreach ($cartdata as $cart) {
            $pid = $cart['id'];
            $prod_detail = $this->db->get_where('product', array('id' => $pid))->row_array();
            $oneprd_price = $prod_detail['price'] * $cart['qty'];
            $totalprice = $totalprice + $oneprd_price;
        }
    }
    if ($total_in_cart > 0) {
    ?>

        <div class="container-fluid cartdetails" id="session_cart">
            <a href="<?= base_url('website/Cart'); ?>">
                <div class="row cartmargin">
                    <div class="col-md-6 col-6">
                        <span style="float:left;" class="m-2">
                            <?php echo $total_in_cart; ?> ITEM | ₹ <?php echo $totalprice; ?>
                        </span>
                    </div>
                    <div class="col-md-6 col-6">
                        <span style="float:right;" class="m-2"><i class="fa fa-shopping-cart"></i>View Cart</span>
                    </div>
                </div>
            </a>
        </div>
<?php }
} ?>


<script>
    // Function to highlight the current page's icon
    function highlightActivePage() {
        let pageMappings = {
            "/": "home",
            "/website/index": "home",
            "/website/allCategorySubCat": "category",
            "/search": "search",
            "/webuserlogin": "account",
            "/website/profile": "account"
            
        };
        // let pageMappings = {
        //     "/office2024/zestyybasket/": "home",
        //     "/office2024/zestyybasket/website/index": "home",
        //     "/office2024/zestyybasket/website/allCategorySubCat": "category",
        //     "/search": "search",
        //     "/webuserlogin": "account"
        // };
        // console.log(pageMappings);

        let currentPath = window.location.pathname;
        // console.log(currentPath)
        // let page = $(this).attr('data-page');
        // document.querySelectorAll('.footer-item').forEach(item => {
        //     let page = item.getAttribute('data-page');
        //     console.log(page);
        //     if (pageMappings[currentPath] === page) {
        //         item.querySelector('.icon').style.color = 'red';
        //         item.querySelector('.item_text').style.color = 'red';
        //     } else {
        //         item.querySelector('.icon').style.color = '#5f5f5f';
        //         item.querySelector('.item_text').style.color = '#5f5f5f';

        //     }
        // });
        document.querySelectorAll('.footer-item').forEach(item => {
            let page = item.getAttribute('data-page');

            if (pageMappings[currentPath] === page) {
                if (page == 'home') {
                    document.getElementById('licking_logo').src = "<?php echo base_url("assets/images/red_licking.png"); ?>";
                } else {
                    let icon = item.querySelector('.icon');
                    if (icon) { // Ensure .icon exists before applying styles
                        icon.style.color = 'red';
                    }
                }
                item.querySelector('.item_text').style.color = 'red';
            } else {
                item.querySelector('.item_text').style.color = '#5f5f5f';

                let icon = item.querySelector('.icon');
                if (icon) {
                    icon.style.color = '#5f5f5f';
                }
            }
        });
    }

    // function highlightActivePage() {
    //     let pageMappings = {
    //         "/": "home",
    //         "/website/index": "home",
    //         "/website/allCategorySubCat": "category",
    //         "/search": "search",
    //         "/webuserlogin": "account"
    //     };
    //     // console.log(pageMappings);

    //     let currentPath = window.location.pathname;
    //     // console.log(currentPath)
    //     document.querySelectorAll('.footer-item').forEach(item => {
    //         let page = item.getAttribute('data-page');
    //         // console.log(item);
    //         if (pageMappings[currentPath] === page) {
    //             // document.querySelectorAll('.licking_logo').forEach(img => {
    //             //     img.src = "<?php echo base_url('assets/images/red_licking.png'); ?>";
    //             // });

    //             item.querySelector('.icon').style.color = 'red';
    //             item.querySelector('.item_text').style.color = 'red';
    //         } else {
    //             document.querySelectorAll('.licking_logo').forEach(img => {
    //                 img.src = "<?php echo base_url('assets/images/black_licking.png'); ?>";
    //             });
    //             item.querySelector('.icon').style.color = '#5f5f5f';
    //             item.querySelector('.item_text').style.color = '#5f5f5f';

    //         }
    //     });
    // }

    // Change Account icon color when modal is open
    document.addEventListener('DOMContentLoaded', function() {
        highlightActivePage(); // Highlight the active page on load

        let modal = document.getElementById('exampleModal');
        if (modal) {
            modal.addEventListener('shown.bs.modal', function() {
                document.querySelectorAll('.footer-item').forEach(item => {
                    let icon = item.querySelector('.icon');
                    let text = item.querySelector('.item_text');

                    if (icon) icon.style.color = '#5f5f5f'; // Reset icon color
                    if (text) text.style.color = '#5f5f5f'; // Reset text color
                });

                let accountItem = document.querySelector('[data-page="account"]');
                if (accountItem) {
                    let accountIcon = accountItem.querySelector('.icon');
                    let accountText = accountItem.querySelector('.item_text');

                    if (accountIcon) accountIcon.style.color = 'red'; // Highlight 'account' icon
                    if (accountText) accountText.style.color = 'red'; // Highlight 'account' text
                }

                $('.search').removeClass('active');
                $('.body-overlay').removeClass('active');
                $('.td-search-popup').removeClass('active').css('display', 'none');
            });

            modal.addEventListener('hidden.bs.modal', function() {
                highlightActivePage(); // Recheck the current page after closing modal
            });
        }
    });
</script>

<script>
    $(document).ready(function() {
        $('.search').click(function() {
            if (!$('.body-overlay').hasClass('active')) {
                $('.search').addClass('active');

                document.querySelectorAll('.footer-item').forEach(item => {
                    let page = item.getAttribute('data-page');

                    let icon = item.querySelector('.icon'); // Ensure .icon exists
                    if (icon) {
                        icon.style.color = '#5f5f5f';
                    }

                    let text = item.querySelector('.item_text'); // Ensure .item_text exists
                    if (text) {
                        text.style.color = '#5f5f5f';
                    }
                });

                $('.search_text').css('color', 'red'); // Highlight search text
            }
        });


        $('.body-overlay').click(function() {
            highlightActivePage();
            $('.search').removeClass('active');
            $('.search_text').css('color', 'rgb(95, 95, 95)');
        })
    });
</script>