<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart | E-commerce</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/slider-range.css') ?>" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($this->session->web_msg)) { ?>
                swal('Sinfokart!', '<?php echo $this->session->web_msg; ?>', 'success');
            <?php } else if (isset($this->session->web_err_msg)) { ?>
                swal('Opps!', '<?php echo $this->session->web_err_msg; ?>', 'error');
            <?php } ?>
        });
    </script>

</head>

<body class="single-product">
    <?php include 'navbar.php' ?>
    <!--End header-->
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url('website/food')?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Food
                </div>
            </div>
        </div>
        <div class="container mb-30">
            <div class="row">
                <div class="col-xl-11 col-lg-12 m-auto">
                    <div class="row">
                        <div class="col-xl-9">
                            <div class="product-detail accordion-detail">
                                <div class="row mb-50 mt-30">
                                    <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                                        <div class="detail-gallery">
                                            <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                            <!-- MAIN SLIDES -->
                                            <div class="product-image-slider">
                                                <figure class="border-radius-10">
                                                    <img src="<?php echo API_URL  . $singleproductdata['populatedData'][0]['displayImages'][0]; ?>" alt="product image" />
                                                </figure>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="detail-info pr-30 pl-30">
                                            <span class="stock-status out-stock"> Sale Off </span>
                                            <h2 class="title-detail"><?php echo $singleproductdata['populatedData'][0]['subCategory']; ?></h2>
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
                                                    <span class="current-price text-brand">₹ <?php echo $singleproductdata['populatedData'][0]['quantitiesAndThePrices'][0]; ?></span>
                                                    <span>
                                                        <span class="save-price font-md color3 ml-15">26% Off</span>
                                                        <span class="old-price font-md ml-15">₹ 520</span>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="short-desc mb-30">
                                                <p class="font-lg"><?php echo $singleproductdata['populatedData'][0]['description']; ?></p>
                                            </div>

                                            <div class="detail-extralink mb-50">

                                                <div class="product-extra-link2">
                                                    <form action="<?php echo base_url('website/productaddtocartfood'); ?>" method="POST">
                                                        <input type="hidden" name="product_id" value="<?php echo $singleproductdata['populatedData'][0]['_id']; ?>">
                                                        <input type="hidden" name="qantity" value="1">
                                                        <input type="hidden" name="resturentid" value="<?php echo $singleproductdata['populatedData'][0]['restaurantId']; ?>">
                                                        <input type="hidden" name="amount" value="<?php echo $singleproductdata['populatedData'][0]['quantitiesAndThePrices'][0]; ?>">
                                                        <input type="hidden" name="vendertype" value="FOOD">
                                                       
                                                        <button type="submit" class="button button-add-to-cart"><i class="fi-rs-shopping-cart"></i>Add to cart</button>
                                                    </form>

                                                </div>
                                            </div>

                                        </div>
                                        <!-- Detail Info -->
                                    </div>
                                </div>
                                <div class="product-info">
                                    <div class="tab-style3">
                                        <ul class="nav nav-tabs text-uppercase">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description">Description</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="Additional-info-tab" data-bs-toggle="tab" href="#Additional-info">Additional info</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="Vendor-info-tab" data-bs-toggle="tab" href="#Vendor-info">Vendor</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="Reviews-tab" data-bs-toggle="tab" href="#Reviews">Reviews (3)</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content shop_info_tab entry-main-content">
                                            <div class="tab-pane fade show active" id="Description">
                                                <div class="">
                                                    <p> Are you looking to add a grocery product review feature to a Sinfokart e-commerce website? If so, could you provide more details about what you want to include in this feature? For example, do you need help with the front-end design, back-end implementation, or both? And are there any specific requirements, like star ratings, user comments, or filtering reviews by different criteria?</p>

                                                   
                                                    
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="Additional-info">
                                                <table class="font-md">
                                                    <tbody>
                                                        <tr class="stand-up">
                                                            <th>Stand Up</th>
                                                            <td>
                                                                <p>35″L x 24″W x 37-45″H(front to back wheel)</p>
                                                            </td>
                                                        </tr>
                                                      
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="tab-pane fade" id="Vendor-info">
                                                <div class="vendor-logo d-flex mb-30">
                                                    <img src="<?php echo file_url("assets/imgs/vendor/vendor-18.svg"); ?>" alt="" />
                                                    <div class="vendor-name ml-15">
                                                        <h6>
                                                            <a href="vendor-details-2.html">Noodles Co.</a>
                                                        </h6>
                                                        <div class="product-rate-cover text-end">
                                                            <div class="product-rate d-inline-block">
                                                                <div class="product-rating" style="width: 90%"></div>
                                                            </div>
                                                            <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <ul class="contact-infor mb-50">
                                                    <li><img src="<?php echo file_url("assets/imgs/theme/icons/icon-location.svg"); ?>" alt="" /><strong>Address: </strong> <span>5171 W Campbell Ave undefined Kent, Utah 53127 United States</span></li>
                                                    <li><img src="<?php echo file_url("assets/imgs/theme/icons/icon-contact.svg"); ?>" alt="" /><strong>Contact Seller:</strong><span>(+91) - 540-025-553</span></li>
                                                </ul>
                                            </div>
                                            <!-- <div class="tab-pane fade" id="Reviews">
                                              
                                                <div class="comments-area">
                                                    <div class="row">
                                                        <div class="col-lg-8">
                                                            <h4 class="mb-30">Customer questions & answers</h4>
                                                            <div class="comment-list">
                                                                <div class="single-comment justify-content-between d-flex mb-30">
                                                                    <div class="user justify-content-between d-flex">
                                                                        <div class="thumb text-center">
                                                                            <img src="<php echo file_url("assets/imgs/blog/author-2.png"); ?>" alt="" />
                                                                            <a href="#" class="font-heading text-brand">Sienna</a>
                                                                        </div>
                                                                        <div class="desc">
                                                                            <div class="d-flex justify-content-between mb-10">
                                                                                <div class="d-flex align-items-center">
                                                                                    <span class="font-xs text-muted">December 4, 2024 at 3:12 pm </span>
                                                                                </div>
                                                                                <div class="product-rate d-inline-block">
                                                                                    <div class="product-rating" style="width: 100%"></div>
                                                                                </div>
                                                                            </div>
                                                                            <p class="mb-10">
                                                                                Are you looking to add a grocery product review feature to a Sinfokart e-commerce website? If so, could you provide more details about what you want to include in this feature? For example, do you need help with the front-end design, back-end implementation, or both? And are there any specific requirements, like star ratings, user comments, or filtering reviews by different criteria? <a href="#" class="reply">Reply</a></p>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <h4 class="mb-30">Customer reviews</h4>
                                                            <div class="d-flex mb-30">
                                                                <div class="product-rate d-inline-block mr-15">
                                                                    <div class="product-rating" style="width: 90%"></div>
                                                                </div>
                                                                <h6>4.8 out of 5</h6>
                                                            </div>
                                                            <div class="progress">
                                                                <span>5 star</span>
                                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%</div>
                                                            </div>
                                                            <div class="progress">
                                                                <span>4 star</span>
                                                                <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                                                            </div>
                                                            <div class="progress">
                                                                <span>3 star</span>
                                                                <div class="progress-bar" role="progressbar" style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45%</div>
                                                            </div>
                                                            <div class="progress">
                                                                <span>2 star</span>
                                                                <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">65%</div>
                                                            </div>
                                                            <div class="progress mb-30">
                                                                <span>1 star</span>
                                                                <div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">85%</div>
                                                            </div>
                                                            <a href="#" class="font-xs text-muted">How are ratings calculated?</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="comment-form">
                                                    <h4 class="mb-15">Add a review</h4>
                                                    <div class="product-rate d-inline-block mb-30"></div>
                                                    <div class="row">
                                                        <div class="col-lg-8 col-md-12">
                                                            <form class="form-contact comment_form" action="#" id="commentForm">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="form-group">
                                                                            <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9" placeholder="Write Comment"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <input class="form-control" name="name" id="name" type="text" placeholder="Name" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <input class="form-control" name="email" id="email" type="email" placeholder="Email" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <div class="form-group">
                                                                            <input class="form-control" name="website" id="website" type="text" placeholder="Website" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <button type="submit" class="button button-contactForm">Submit Review</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-60">
                                    <div class="col-12">
                                        <h2 class="section-title style-1 mb-30">Restaurant Food</h2>
                                    </div>
                                    <div class="col-12">
                                        <div class="row related-products">
                                            <?php if (!empty($resturentlist)) {
                                                $i = 0;
                                                foreach ($resturentlist as $values) {
                                                    $i++; ?>
                                                    <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                                        <div class="product-cart-wrap hover-up">
                                                            <div class="product-img-action-wrap">
                                                                <div class="product-img product-img-zoom">
                                                                    <a href="<?php echo base_url('website/shopproductfood?product_id=' . $values['_id'] . '&vendertype=' . 'FOOD' . '&resturentid=' . $values['restaurantId']) ?>" tabindex="0">
                                                                        <img class="default-img" src="<?php echo API_URL . $values['displayImages'][0]; ?>" alt="" />
                                                                    </a>
                                                                </div>
                                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                                    <span class="hot" style="background-color:#14d114;"><?php echo $values['category'] ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="product-content-wrap">
                                                                <h2><a href="<?php echo base_url('website/shopproductfood?product_id=' . $values['_id'] . '&vendertype=' . 'FOOD' . '&resturentid=' . $values['restaurantId']) ?>" tabindex="0"><?php echo $values['name']?></a></h2>
                                                                <div class="rating-result" title="90%">
                                                                    <span> </span>
                                                                </div>
                                                                <div class="product-price">
                                                                    <span>₹ <?php echo $values['quantitiesAndThePrices'][0] ?> </span>
                                                                    <span class="old-price">₹ 245.8</span>
                                                                </div>
                                                            </div>
                                                        </div><br>
                                                    </div>
                                            <?php }
                                            } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!------------------------------------------------------------ CATEGORY LIST START  ---------------------------------------------------------------------->
                        <div class="col-xl-3 primary-sidebar sticky-sidebar mt-30">
                            <div class="sidebar-widget widget-category-2 mb-30">
                                <h5 class="section-title style-1 mb-30">Food Category</h5>
                                <ul>
                                    <?php if (!empty($foodcategory)) {
                                        $i = 0;
                                        foreach ($foodcategory as $valueee) {
                                            $i++; ?>
                                            <li>
                                            <a href="<?php echo base_url("website/food?categoryName=" . $valueee['categoryName']); ?>"> <img src="<?php echo 'https://Sinfokartapp.brightcodeapp.com/'  . $valueee['image']; ?>" alt="" /><?php echo $valueee['categoryName'] ?></a>
                                            </li>
                                    <?php }
                                    } ?>
                                </ul>
                            </div>
                        </div>
                        <!------------------------------------------------------------ CATEGORY LIST END  ---------------------------------------------------------------------->
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php' ?>
<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Customer Login</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?php echo base_url('website/modallogincustomer'); ?>" method="POST">
                    <div class="form-group">
                        <input type="email" class="form-control" placeholder="Enter Email*" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Enter password *" required>
                        <input type="hidden" name="product_id" value="<?php echo $singleproductdata['populatedData'][0]['_id']; ?>">
                        <input type="hidden" name="vendertype" value="FOOD">
                        <input type="hidden" name="resturentid" value="<?php echo $singleproductdata['populatedData'][0]['restaurantId']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
                    <center>
                    <p class="mb-30" style="margin-top:12px;">Don't have an account? <a href="#" class="switch-to-register">Create here</a></p>
                    </center>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Customer Registration</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?php echo base_url('website/modalregistercustomer'); ?>" method="GET">
                    <div class="form-group">
                        
                        <input type="text" class="form-control" name="username"placeholder="Enter Username*" required>
                    </div>
                    <div class="form-group">
                       
                        <input type="number" class="form-control" name="number" placeholder="Enter Phone Number*" required>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" placeholder="Enter Email*" required>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="password" placeholder="Enter password *" required>
                    </div>
                    <input type="hidden" name="product_id" value="<?php echo $singleproductdata['populatedData'][0]['_id']; ?>">
                        <input type="hidden" name="vendertype" value="FOOD">
                        <input type="hidden" name="resturentid" value="<?php echo $singleproductdata['populatedData'][0]['restaurantId']; ?>">
                    <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
                    <center>
                    <p class="mb-30" style="margin-top:12px;">Already registered? <a href="#" class="switch-to-login">Login here</a></p>
                    </center>
                    
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    $('.switch-to-register').on('click', function() {
        $('#loginModal').modal('hide'); 
        $('#registerModal').modal('show'); 
    });

    $('.switch-to-login').on('click', function() {
        $('#registerModal').modal('hide'); 
        $('#loginModal').modal('show'); 
    });
});
</script>

    <?php include 'footerlink.php' ?>
    <?php if ($this->session->flashdata('show_login_modal')): ?>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#loginModal').modal('show');
            });
        </script>
    <?php endif; ?>
    <script>
        $(document).ready(function() {
            $(".close").on('click', function() {
                $("#loginModal").modal('hide');
            });
        });
        $(document).ready(function() {
            $(".close").on('click', function() {
                $("#registerModal").modal('hide');
            });
        });
   
    </script>
</body>

</html>