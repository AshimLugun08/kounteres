<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Deligo</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
</head>
<body>
    <?php include 'navbar.php' ?>
    <!-------------------------------------------------------------- SLIDER BANNER START ------------------------------------------------------------------------------->
    <main class="main">
        <section class="home-slider position-relative mb-30">
            <div class="container">
                <div class="home-slide-cover mt-30">
                    <div class="hero-slider-1 style-4 dot-style-1 dot-style-1-position-1">
                        <div class="single-hero-slider single-animation-wrap" style="background-image: url(<?php echo file_url('assets/imgs/slider/01.jpg') ?>)">
                            <div class="slider-content">
                                <h1 class="display-2 mb-40">
                                    Don’t miss amazing<br />
                                    Food deals
                                </h1>
                                <p class="mb-65">Sign up for the daily newsletter</p>
                                <form class="form-subcriber d-flex">
                                    <input type="email" placeholder="Your emaill address" />
                                    <button class="btn" type="submit">Subscribe</button>
                                </form>
                            </div>
                        </div>
                        <div class="single-hero-slider single-animation-wrap" style="background-image: url(<?php echo file_url('assets/imgs/slider/02.jpg') ?>)">
                            <div class="slider-content">
                                <h1 class="display-2 mb-40">
                                    Fresh Food<br />
                                    Big discount
                                </h1>
                                <p class="mb-65">Save up to 50% off on your first order</p>
                                <form class="form-subcriber d-flex">
                                    <input type="email" placeholder="Your emaill address" />
                                    <button class="btn" type="submit">Subscribe</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="slider-arrow hero-slider-1-arrow"></div>
                </div>
            </div>
        </section>
        <!-------------------------------------------------------------- SLIDER BANNER  END ----------------------------------------------------------------------->
        <!------------------------------------------------------------------------ FOOD CATEGORY--------------------------------------------------------------->
        <section class="popular-categories section-padding">
            <div class="container wow animate__animated animate__fadeIn">
                <div class="section-title">
                    <div class="title">
                        <h3>Food Categories</h3>

                    </div>
                    <div class="slider-arrow slider-arrow-2 flex-right carausel-10-columns-arrow" id="carausel-10-columns-arrows"></div>
                </div>
                <div class="carausel-10-columns-cover position-relative">
                    <div class="carausel-10-columns" id="carausel-10-columns" id="myTab" style="width:100%;">
                        <?php if (!empty($productcategory)) {
                            $i = 0;
                            foreach ($productcategory as $value) {
                                $i++; ?>

                                <div class="card-2 bg-9 wow animate__animated animate__fadeInUp " data-wow-delay=".1s">
                                    <figure class="img-hover-scale overflow-hidden">
                                        <a href="<?php echo base_url('website/food?categoryName=' . $value['categoryName']) ?>"><img src="<?php echo 'https://admin.deligo.in'  . $value['image']; ?>" alt="" /></a>
                                    </figure>
                                    <h6><a href="<?php echo base_url('website/food?categoryName=' . $value['categoryName']) ?>"><?php echo $value['categoryName']; ?></a></h6>
                                </div>
                        <?php }
                        } ?>
                    </div>
                </div>
            </div>
        </section>

        <!------------------------------------------------------------------------ FOOD CATEGORY--------------------------------------------------------------->
        <!----------------------------------------------------------------------- FOOD IMAGE CARD ---------------------------------------------------------------->
        <!-- <section class="banners mb-25">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow animate__animated animate__fadeInUp" data-wow-delay="0">
                            <img src="<?php echo file_url('assets/imgs/foodbanner/foodbanner1.jpg') ?>" alt="" />
                            <div class="banner-text">
                                <h4>
                                    Everyday Fresh & <br />Clean with Our<br />
                                    Foods
                                </h4>
                                <a href="<?php echo base_url('website/shopgridright') ?>" class="btn btn-xs">Order Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                            <img src="<?php echo file_url('assets/imgs/foodbanner/foodbanner2.jpg') ?>" alt="" />
                            <div class="banner-text">
                                <h4>
                                    Make your Breakfast<br />
                                    Healthy and Easy
                                </h4>
                                <a href="<?php echo base_url('website/shopgridright') ?>" class="btn btn-xs">Order Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-md-none d-lg-flex">
                        <div class="banner-img mb-sm-0 wow animate__animated animate__fadeInUp" data-wow-delay=".4s">
                            <img src="<?php echo file_url('assets/imgs/foodbanner/foodbanner3.jpg') ?>" alt="" />
                            <div class="banner-text">
                                <h4>The best Organic <br />Products Online</h4>
                                <a href="<?php echo base_url('website/shopgridright') ?>" class="btn btn-xs">Order Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!----------------------------------------------------------------------- FOOD IMAGE CARD ---------------------------------------------------------------->
        <section class="product-tabs section-padding position-relative">
            <div class="container">
                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                    <h3>Restaurants</h3>
                </div>
                <!--End nav-tabs-->
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            <?php if (!empty($productsubcategory)) { ?>
                                <?php if (!empty($productsubcategory)) {
                                    $i = 0;
                                    foreach ($productsubcategory as $value) {
                                        $i++; ?>
                                        <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                            
                                            <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".1s">
                                                <div class="product-img-action-wrap">
                                                    <div class="product-img product-img-zoom">
                                                    <br><a href="<?php echo base_url('website/orderfooddetails?restaurantid=' . $value['restaurantId']['_id'] . '&resturentname=' . $value['restaurantId']['restaurantName']) ?>">
                                                            <img class="default-img" src="<?php echo file_url('assets/imgs/shop/biryani.png') ?>" alt="" />
                                                        </a>
                                                    </div>
                                                    <div class="product-badges product-badges-position product-badges-mrg">
                                                        <span class="hot" style="background-color:#14d114;">Bestseller</span>
                                                    </div>
                                                </div>
                                                <div class="product-content-wrap">
                                                    <div class="product-category">
                                                        <a href="<?php echo base_url('website/orderfooddetails?restaurantid=' . $value['restaurantId']['_id'] . '&resturentname=' . $value['restaurantId']['restaurantName']) ?>"><?php echo $value['category'] ?></a>
                                                    </div>
                                                    <h2 ><a href="<?php echo base_url('website/orderfooddetails?restaurantid=' . $value['restaurantId']['_id'] . '&resturentname=' . $value['restaurantId']['restaurantName']) ?>" style="color:#5858d6;"><?php echo $value['restaurantId']['restaurantName'] ?></a></h2>
                                                    <div class="product-rate-cover">
                                                        <div class="product-rate d-inline-block">
                                                            <div class="product-rating" style="width: 90%"></div>
                                                        </div>
                                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                                    </div>

                                                    <div class="product-card-bottom">
                                                        <div class="product-price">
                                                            <span>₹ <?php echo $value['quantitiesAndThePrices'][0] ;?></span>
                                                            <span class="old-price">₹ 110</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                            <?php } else { ?>
                                <!------------------------------------------------------------- PRODUCT 1 ------------------------------------------------------------------------------->
                                <!-- <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".1s">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="<?php echo base_url('website/shopproductfood') ?>">
                                                    <img class="default-img" src="<?php echo file_url('assets/imgs/shop/veg-removebg-preview.png') ?>" alt="" />
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Add To Wishlist" class="action-btn" href="<?php echo base_url('website/shopwishlist') ?>"><i class="fi-rs-heart"></i></a>

                                                <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-eye"></i></a>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                <span class="hot">Hot</span>
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="<?php echo base_url('website/shopproductfood') ?>">food</a>
                                            </div>
                                            <h2><a href="<?php echo base_url('website/shopproductfood') ?>">Veg Thali</a></h2>
                                            <div class="product-rate-cover">
                                                <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width: 90%"></div>
                                                </div>
                                                <span class="font-small ml-5 text-muted"> (4.0)</span>
                                            </div>
                                            <div class="product-card-bottom">
                                                <div class="product-price">
                                                    <span>₹ 28.85</span>
                                                    <span class="old-price">₹ 32.8</span>
                                                </div>
                                            
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <!------------------------------------------------------------- PRODUCT 2 ------------------------------------------------------------------------------->
                                <!-- <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".2s">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="<?php echo base_url('website/shopproductfood') ?>">
                                                    <img class="default-img" src="<?php echo file_url('assets/imgs/shop/fried_rice.png') ?>" alt="" />
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Add To Wishlist" class="action-btn" href="<?php echo base_url('website/shopwishlist') ?>"><i class="fi-rs-heart"></i></a>
                                                <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-eye"></i></a>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                <span class="sale">Sale</span>
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="<?php echo base_url('website/shopgridright') ?>">food</a>
                                            </div>
                                            <h2><a href="<?php echo base_url('website/shopproductfood') ?>">Fried Rice</a></h2>
                                            <div class="product-rate-cover">
                                                <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width: 80%"></div>
                                                </div>
                                                <span class="font-small ml-5 text-muted"> (3.5)</span>
                                            </div>

                                            <div class="product-card-bottom">
                                                <div class="product-price">
                                                    <span>₹ 52.85</span>
                                                    <span class="old-price">₹ 55.8</span>
                                                </div>
                                                <div class="add-cart">
                                                    <a class="add" href="<?php echo base_url('website/shopcart') ?>"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <!------------------------------------------------------------- PRODUCT 3 ------------------------------------------------------------------------------->
                                <!-- <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".3s">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="<?php echo base_url('website/shopproductfood') ?>">
                                                    <img class="default-img" src="<?php echo file_url('assets/imgs/shop/pizza.jpg') ?>" alt="" />
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Add To Wishlist" class="action-btn" href="<?php echo base_url('website/shopwishlist') ?>"><i class="fi-rs-heart"></i></a>

                                                <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-eye"></i></a>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                <span class="new">New</span>
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="<?php echo base_url('website/shopgridright') ?>">Food</a>
                                            </div>
                                            <h2><a href="<?php echo base_url('website/shopproductfood') ?>">Pizza</a></h2>
                                            <div class="product-rate-cover">
                                                <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width: 85%"></div>
                                                </div>
                                                <span class="font-small ml-5 text-muted"> (4.0)</span>
                                            </div>

                                            <div class="product-card-bottom">
                                                <div class="product-price">
                                                    <span>₹ 48.85</span>
                                                    <span class="old-price">₹ 52.8</span>
                                                </div>
                                                <div class="add-cart">
                                                    <a class="add" href="<?php echo base_url('website/shopcart') ?>"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <!------------------------------------------------------------- PRODUCT 4 ------------------------------------------------------------------------------->
                                <!-- <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".4s">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="<?php echo base_url('website/shopproductfood') ?>">
                                                    <img class="default-img" src="<?php echo file_url('assets/imgs/shop/burger.png') ?>" alt="" />
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Add To Wishlist" class="action-btn" href="<?php echo base_url('website/shopwishlist') ?>"><i class="fi-rs-heart"></i></a>

                                                <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-eye"></i></a>
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="<?php echo base_url('website/shopgridright') ?>">Food</a>
                                            </div>
                                            <h2><a href="<?php echo base_url('website/shopproductfood') ?>">Burger</a></h2>
                                            <div class="product-rate-cover">
                                                <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width: 90%"></div>
                                                </div>
                                                <span class="font-small ml-5 text-muted"> (4.0)</span>
                                            </div>

                                            <div class="product-card-bottom">
                                                <div class="product-price">
                                                    <span>₹ 17.85</span>
                                                    <span class="old-price">₹ 19.8</span>
                                                </div>
                                                <div class="add-cart">
                                                    <a class="add" href="<?php echo base_url('website/shopcart') ?>"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <!------------------------------------------------------------- PRODUCT 5 ------------------------------------------------------------------------------->
                                <!-- <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".5s">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="<?php echo base_url('website/shopproductfood') ?>">
                                                    <img class="default-img" src="<?php echo file_url('assets/imgs/shop/paneer.png') ?>" alt="" />
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Add To Wishlist" class="action-btn" href="<?php echo base_url('website/shopwishlist') ?>"><i class="fi-rs-heart"></i></a>

                                                <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-eye"></i></a>
                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                                <span class="best">-14%</span>
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a href="<?php echo base_url('website/shopgridright') ?>">Foods</a>
                                            </div>
                                            <h2><a href="<?php echo base_url('website/shopproductfood') ?>">Paneer</a></h2>
                                            <div class="product-rate-cover">
                                                <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width: 90%"></div>
                                                </div>
                                                <span class="font-small ml-5 text-muted"> (4.0)</span>
                                            </div>

                                            <div class="product-card-bottom">
                                                <div class="product-price">
                                                    <span>₹ 23.85</span>
                                                    <span class="old-price">₹ 25.8</span>
                                                </div>
                                                <div class="add-cart">
                                                    <a class="add" href="<?php echo base_url('website/shopcart') ?>"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="product-tabs section-padding position-relative">
            <div class="container">
                <div class="section-title style-2 wow animate__animated animate__fadeIn">
                    <h3>Popular Products</h3>
                </div>
                <!--End nav-tabs-->
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            <?php if (!empty($foodproductlist)) { ?>
                                <?php if (!empty($foodproductlist)) {
                                    $i = 0;
                                    foreach ($foodproductlist as $value) {
                                        $i++; ?>
                                        <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                                            <div class="product-cart-wrap mb-30 wow animate__animated animate__fadeIn" data-wow-delay=".1s">
                                                <div class="product-img-action-wrap">
                                                    <div class="product-img product-img-zoom">
                                                    <br><a href="<?php echo base_url('website/orderfooddetails?restaurantid=' . $value['restaurantId']['_id'] . '&resturentname=' . $value['restaurantId']['restaurantName']) ?>">
                                                            <img class="default-img" src="<?php echo file_url('assets/imgs/shop/pizza.jpg') ?>" alt="" />
                                                        </a>
                                                    </div>
                                                    <div class="product-badges product-badges-position product-badges-mrg">
                                                        <span class="hot" style="background-color:#14d114;">Bestseller</span>
                                                    </div>
                                                </div>
                                                <div class="product-content-wrap">
                                                    <div class="product-category">
                                                        <a href="<?php echo base_url('website/orderfooddetails?restaurantid=' . $value['restaurantId']['_id'] . '&resturentname=' . $value['restaurantId']['restaurantName']) ?>"><?php echo $value['category'] ?></a>
                                                    </div>
                                                    <h2><a href="<?php echo base_url('website/orderfooddetails?restaurantid=' . $value['restaurantId']['_id'] . '&resturentname=' . $value['restaurantId']['restaurantName']) ?>">Harshit Dhaba</a></h2>
                                                    <div class="product-rate-cover">
                                                        <div class="product-rate d-inline-block">
                                                            <div class="product-rating" style="width: 90%"></div>
                                                        </div>
                                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                                    </div>

                                                    <div class="product-card-bottom">
                                                        <div class="product-price">
                                                            <span>₹ 40</span>
                                                            <span class="old-price">₹ 32.8</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                            <?php } else { ?>
                                
                             
                               
                             
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-------------------------------------------------------------------------TOP SELLING---------------------------------------------------------------------->
        <!-- <section class="section-padding mb-30">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 wow animate__animated animate__fadeInUp" data-wow-delay="0">
                        <h4 class="section-title style-1 mb-30 animated animated">Top Selling</h4>
                        <div class="product-list-small animated animated">
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/biryani.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Biryani</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/cheken.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>

                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Cheken</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/fish_carry.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Fish Carry</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    ---------------------------------------------------------TRENDING PRODUCTS----------------------------------------------------------------------
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-md-0 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">
                        <h4 class="section-title style-1 mb-30 animated animated">Trending Products</h4>
                        <div class="product-list-small animated animated">
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/burger.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Burger</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/pizza.jpg') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Pizza</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/rolls.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Rolls</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    ---------------------------------------------------------RECENT ADDED----------------------------------------------------------------------
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 d-none d-lg-block wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                        <h4 class="section-title style-1 mb-30 animated animated">Recently added</h4>
                        <div class="product-list-small animated animated">
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/nonvegthali.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Non - Veg Thali</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/veg-removebg-preview.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Veg Thali</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/paneer.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Paneer</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    ---------------------------------------------------------TOP RATED----------------------------------------------------------------------
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 d-none d-xl-block wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                        <h4 class="section-title style-1 mb-30 animated animated">Top Rated</h4>
                        <div class="product-list-small animated animated">
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/biryani.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Biryani</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/cheken.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>

                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Cheken</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center hover-up">
                                <figure class="col-md-4 mb-0">
                                    <a href="<?php echo base_url('website/shopproductfood') ?>"><img src="<?php echo file_url('assets/imgs/shop/fish_carry.png') ?>" alt="" style="background-color:#f7f7f7; padding:10px; border-radius:10px;" /></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h6>
                                        <a href="<?php echo base_url('website/shopproductfood') ?>">Fish Carry</a>
                                    </h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                    <div class="product-price">
                                        <span>₹ 32.85</span>
                                        <span class="old-price">₹ 33.8</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!--End 4 columns-->
    </main>
    <?php include 'footer.php'; ?>
    <?php include 'footerlink.php' ?>
</body>

</html>