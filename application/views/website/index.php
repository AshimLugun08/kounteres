<?php
// echo PRE;
// print_r($deals);die;
?>

<main class="main">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo base_url('assets/imgs/slider/banner1.jpg'); ?>" class="d-block w-100" alt="assets/imgs/slider/banner1.jpg">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('assets/imgs/slider/banner4.jpg'); ?>" class="d-block w-100" alt="assets/imgs/slider/banner1.jpg">
            </div>
            <div class="carousel-item">
                <img src="<?php echo base_url('assets/imgs/slider/banner3.jpg'); ?>" class="d-block w-100" alt="assets/imgs/slider/banner1.jpg">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- <section class="home-slider position-relative mb-30">
            <div class="home-slide-cover">
                <div class="hero-slider-1 style-4 dot-style-1 dot-style-1-position-1">
                    <div class="single-hero-slider rectangle single-animation-wrap" style="background-image: url(assets/imgs/slider/slider-5.png)">
                        <div class="slider-content">
                            <h1 class="display-2 mb-40">
                                Don’t miss<br />
                                amazing deals
                            </h1>
                            <p class="mb-65">Sign up for the daily newsletter</p>
                            <form class="form-subcriber d-flex">
                                <input type="email" placeholder="Your emaill address" />
                                <button class="btn" type="submit">Subscribe</button>
                            </form>
                        </div>
                    </div>
                    <div class="single-hero-slider rectangle single-animation-wrap" style="background-image: url(assets/imgs/slider/slider-6.png)">
                        <div class="slider-content">
                            <h1 class="display-2 mb-40">
                                Fresh Vegetables<br />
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
        </section> -->
    <!--End hero-->
    <!-- <section class="popular-categories section-padding">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h3>Vendors</h3>
                    
                </div>
                <div class="slider-arrow slider-arrow-2 flex-right carausel-8-columns-arrow" id="vendors-8-columns-arrows"></div>
            </div>
            <div class="carausel-8-columns-cover position-relative">
                <div class="carausel-8-columns" id="vendors-8-columns">
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/hindu1.jpeg'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Venues</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/acrylic2.avif'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Photographers</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/unique3.webp'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Caterer</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/vintage4.jpg'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Event Planner</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url(); ?>assets/imgs/category/loverstory5.webp" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Band</a>
                        </h6>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <style>
        .rel {
            height: 500px;
            border-radius: 37px;
            /* box-shadow: 4px 4px 4px 4px #b1000085; */
            box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
        }

        @media (max-width: 768px) {
            .rel {
                height: 300px;
                border-radius: 37px;
            }
        }

        .fancy-card {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            border-radius: 35px;
            background: #222;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* container */
        .img-wrap {
            position: relative;
            width: 100%;
            height: 100%;
        }

        /* front image - normal */
        .front-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: relative;
            z-index: 2;
            border-radius: 20px;
            transition: 0.5s;
        }

        /* back image - hidden at start */
        .back-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;

            opacity: 0;
            transform: scale(1.2);
            transition: 0.6s ease;
        }

        /* glowing animated frame */
        .fancy-card::before {
            content: "";
            position: absolute;
            inset: 40px;
            box-shadow: 0 0 0 10px #fff,
                0 0 0 20px #222,
                0 0 0 22px #fff;
            opacity: 0;
            transform: scale(0.8) rotate(45deg);
            transition: 0.6s;
            pointer-events: none;
            border-radius: 20px;
        }

        /* hover effects */
        .fancy-card:hover::before {
            opacity: 1;
            transform: scale(1) rotate(0deg);
        }

        .fancy-card:hover .back-img {
            opacity: 1;
            transform: scale(1);
            filter: brightness(1.1);
        }

        .fancy-card:hover .front-img {
            opacity: 0;
            transform: scale(0.85);
        }
    </style>



    <section>
        <div class="container my-5">
            <div class="row">
                <div class="title mb-4">
                    <h3>Cards by Religion</h3>
                </div>
                <!-- hindu -->
                <div class="col-md-3">
                    <a href="<?= base_url('website/religion/hindu'); ?>" style="text-decoration: none;">
                        <div class="card rel fancy-card">
                            <div class="img-wrap">
                                <img class="front-img" src="<?php echo base_url('assets/imgs/1.png'); ?>" alt="Hindu Front">
                                <img class="back-img" src="<?php echo base_url('assets/imgs/gfs.jpg'); ?>" alt="Hindu Back">
                            </div>
                        </div>
                    </a>
                </div>
                <!-- muslim -->
                <div class="col-md-3">
                    <div class="card rel fancy-card">
                        <div class="img-wrap">
                            <img class="front-img" src="<?php echo base_url('assets/imgs/2.png'); ?>" alt="Image 1">
                            <img class="back-img" src="<?php echo base_url('assets/imgs/wed1.png'); ?>" alt="Image 2">
                        </div>
                    </div>
                </div>
                <!-- sikh -->
                <div class="col-md-3">
                    <div class="card rel fancy-card">
                        <div class="img-wrap">
                            <img class="front-img" src="<?php echo base_url('assets/imgs/3.png'); ?>" alt="Image 1">
                            <img class="back-img" src="<?php echo base_url('assets/imgs/wed2.png'); ?>" alt="Image 2">
                        </div>
                    </div>
                </div>
                <!-- christian -->
                <div class="col-md-3">
                    <div class="card rel fancy-card">
                        <div class="img-wrap">
                            <img class="front-img" src="<?php echo base_url('assets/imgs/4.png'); ?>" alt="Image 1">
                            <img class="back-img" src="<?php echo base_url('assets/imgs/wed3.png'); ?>" alt="Image 2">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>






    <section>
        <div class="container my-5">
            <div class="row">
                <div class="title mb-4">
                    <h3>Vendors</h3>
                </div>
            </div>

            <!-- Owl Carousel -->
            <div class="owl-carousel vendor-carousel">
                <div class="item">
                    <div class="card">
                        <div class="background">
                            <img src="<?php echo base_url('assets/imgs/shop/V1.jpg'); ?>" class="card-img-top img-fluid rounded" alt="Venues">
                        </div>
                        <div class="logo1">
                            <p>Venues</p>
                        </div>
                        <a href="<?php echo base_url('website/vendors#venues'); ?>">
                            <div class="box box1"><span class="icon"><i class="fas fa-medal med"></i></span></div>
                        </a>
                        <a href="<?php echo base_url('website/vendors#venues'); ?>">
                            <div class="box box2"><span class="icon"><i class="fa fa-check-circle cir"></i></span></div>
                        </a>
                        <a href="tel:+919999999999">
                            <div class="box box3"><span class="icon"><i class="fa fa-phone ph"></i></span></div>
                        </a>
                    </div>
                </div>

                <div class="item">
                    <div class="card">
                        <div class="background">
                            <img src="<?php echo base_url('assets/imgs/shop/V2.jpg'); ?>" class="card-img-top img-fluid rounded" alt="Photographers">
                        </div>
                        <div class="logo2">
                            <p>Photographers</p>
                        </div>
                        <a href="<?php echo base_url('website/vendors#choreo'); ?>">
                            <div class="box box1"><span class="icon"><i class="fas fa-medal med"></i></span></div>
                        </a>
                        <a href="<?php echo base_url('website/vendors#choreo'); ?>">
                            <div class="box box2"><span class="icon"><i class="fa fa-check-circle cir"></i></span></div>
                        </a>
                        <a href="tel:+919999999999">
                            <div class="box box3"><span class="icon"><i class="fa fa-phone ph"></i></span></div>
                        </a>
                    </div>
                </div>
                <div class="item">
                    <div class="card">
                        <div class="background">
                            <img src="<?php echo base_url('assets/imgs/shop/V3.jpg'); ?>" class="card-img-top img-fluid rounded" alt="Caterer">
                        </div>
                        <div class="logo1">
                            <p>Caterer</p>
                        </div>
                        <a href="<?php echo base_url('website/vendors#partenerrr'); ?>">
                            <div class="box box1"><span class="icon"><i class="fas fa-medal med"></i></span></div>
                        </a>
                        <a href="<?php echo base_url('website/vendors#partenerrr'); ?>">
                            <div class="box box2"><span class="icon"><i class="fa fa-check-circle cir"></i></span></div>
                        </a>
                        <a href="tel:+919999999999">
                            <div class="box box3"><span class="icon"><i class="fa fa-phone ph"></i></span></div>
                        </a>
                    </div>
                </div>

                <div class="item">
                    <div class="card">
                        <div class="background">
                            <img src="<?php echo base_url('assets/imgs/shop/V4.jpg'); ?>" class="card-img-top img-fluid rounded" alt="Event Planner">
                        </div>
                        <div class="logo1">
                            <p>Event Planner</p>
                        </div>
                        <a href="<?php echo base_url('website/vendors#event'); ?>">
                            <div class="box box1"><span class="icon"><i class="fas fa-medal med"></i></span></div>
                        </a>
                        <a href="<?php echo base_url('website/vendors#event'); ?>">
                            <div class="box box2"><span class="icon"><i class="fa fa-check-circle cir"></i></span></div>
                        </a>
                        <a href="tel:+919999999999">
                            <div class="box box3"><span class="icon"><i class="fa fa-phone ph"></i></span></div>
                        </a>
                    </div>
                </div>

                <div class="item">
                    <div class="card">
                        <div class="background">
                            <img src="<?php echo base_url('assets/imgs/shop/V5.jpg'); ?>" class="card-img-top img-fluid rounded" alt="Band">
                        </div>
                        <div class="logo1">
                            <p>Band</p>
                        </div>
                        <a href="<?php echo base_url('website/vendors#bands'); ?>">
                            <div class="box box1"><span class="icon"><i class="fas fa-medal med"></i></span></div>
                        </a>
                        <a href="<?php echo base_url('website/vendors#bands'); ?>">
                            <div class="box box2"><span class="icon"><i class="fa fa-check-circle cir"></i></span></div>
                        </a>
                        <a href="tel:+919999999999">
                            <div class="box box3"><span class="icon"><i class="fa fa-phone ph"></i></span></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="popular-categories section-padding">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h3>Shop by Categories</h3>
                    <!-- <a class="show-all" href="<?php echo base_url('website/shop'); ?>">
                            All Categories
                            <i class="fi-rs-angle-right"></i>
                        </a> -->
                </div>
                <div class="carausel-8-columns-arrow"></div>
            </div>
            <div class="carausel-8-columns-cover position-relative">
                <!-- <div class="carausel-8-columns" id="carausel-8-columns">
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/hindu1.jpeg'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Hindu Wedding Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/acrylic2.avif'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Acrylic Invitation Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/unique3.webp'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Unique Colour Invitation Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/vintage4.jpg'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Vintage Theme Based Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url(); ?>assets/imgs/category/loverstory5.webp" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Love - Story Based Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/annerversory6.webp'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Anniversary Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/engagement7.webp'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Engagement Invitation Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/widding8.jpg'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Wedding Invitation Cards</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/dawatewallima9.jpg'); ?>" alt="" /></a>
                        </figure>
                        <h6>
                            <a href="<?php echo base_url('website/shop'); ?>">Dawat-E-Walima</a>
                        </h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/purse10.jpeg'); ?>" alt="" /></a>
                        </figure>
                        <h6><a href="<?php echo base_url('website/shop'); ?>">Purse Style</a></h6>
                    </div>
                    <div class="card-1">
                        <figure class="img-hover-scale overflow-hidden">
                            <a href="<?php echo base_url('website/shop'); ?>"><img src="<?php echo base_url('assets/imgs/category/doubledoor11.jpg'); ?>" alt="" /></a>
                        </figure>
                        <h6><a href="<?php echo base_url('website/shop'); ?>">Double Door Opening Style</a></h6>
                    </div>
                </div> -->
                <div class="carausel-8-columns" id="carausel-8-columns">
                    <?php if (!empty($categories)) {
                        foreach ($categories as $cat) { ?>

                            <div class="card-1">
                                <figure class="img-hover-scale overflow-hidden">
                                    <a href="<?php echo base_url('website/shop/' . $cat->id); ?>">
                                        <img src="<?php echo base_url($cat->image); ?>" alt="<?php echo $cat->name; ?>" />
                                    </a>
                                </figure>
                                <h6>
                                    <a href="<?php echo base_url('website/shop/' . $cat->id); ?>">
                                        <?php echo $cat->name; ?>
                                    </a>
                                </h6>
                            </div>

                    <?php }
                    } ?>
                </div>

            </div>
        </div>
    </section>





    <!--End category slider-->
    <div class="container mb-30">
        <div class="row">
            <div class="col-lg-4-5">
                <section class="product-tabs section-padding position-relative">
                    <div class="section-title style-2">
                        <h3>Popular Products</h3>
                        <ul class="nav nav-tabs links" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="nav-tab-all" data-bs-toggle="tab" data-bs-target="#tab-all" type="button" role="tab" aria-controls="tab-all" aria-selected="true">All</button>
                            </li>

                            <?php
                            if (!empty($categories)) {
                                $count = 1;
                                foreach ($categories as $cat) {
                                    $tabId = 'tab-' . $cat->id;
                                    $btnId = 'nav-tab-' . $count;
                            ?>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="<?php echo $btnId; ?>" data-bs-toggle="tab" data-bs-target="#<?php echo $tabId; ?>" type="button" role="tab" aria-controls="<?php echo $tabId; ?>" aria-selected="false">
                                            <?php echo $cat->name; ?>
                                        </button>
                                    </li>
                            <?php
                                    $count++;
                                }
                            }
                            ?>


                        </ul>
                    </div>
                    <!--End nav-tabs-->
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                            <div class="row product-grid-4">
                                <?php
                                if (!empty($products)) {
                                    $count = 0;
                                    foreach ($products as $p) {

                                        if ($count >= 12) break; // show only 12 products
                                        $count++;

                                        // fallback images if gallery not available
                                        $thumb = !empty($p->thumb) ? base_url($p->thumb) : base_url('assets/imgs/shop/product-1-1.jpg');
                                        $hover = !empty($p->gallery1) ? base_url($p->gallery1) : base_url('assets/imgs/shop/product-1-2.jpg');

                                ?>
                                        <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                            <div class="product-cart-wrap mb-30">
                                                <div class="product-img-action-wrap">
                                                    <div class="product-img product-img-zoom">
                                                        <a href="<?php echo base_url('website/shopproductright/' . $p->id); ?>">
                                                            <img class="default-img" src="<?php echo $thumb; ?>" alt="<?php echo $p->name; ?>" />
                                                            <img class="hover-img" src="<?php echo $hover; ?>" alt="<?php echo $p->name; ?>" />
                                                        </a>
                                                    </div>

                                                    <div class="product-action-1">
                                                        <a aria-label="Add To Wishlist" class="action-btn" href="<?php echo base_url('website/login'); ?>">
                                                            <i class="fi-rs-heart"></i>
                                                        </a>
                                                        <a aria-label="Quick view" class="action-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal">
                                                            <i class="fi-rs-eye"></i>
                                                        </a>
                                                    </div>

                                                    <div class="product-badges product-badges-position product-badges-mrg">
                                                        <span class="hot">Popular</span>
                                                    </div>
                                                </div>

                                                <div class="product-content-wrap">
                                                    <div class="product-category">
                                                        <a href="<?php echo base_url('website/shop/' . $p->category); ?>">
                                                            <?php echo $p->category_name ?? 'Category'; ?>
                                                        </a>
                                                    </div>

                                                    <h2>
                                                        <a href="<?php echo base_url('website/product/' . $p->id); ?>">
                                                            <?php echo $p->name; ?>
                                                        </a>
                                                    </h2>

                                                    <div class="product-rate-cover">
                                                        <div class="product-rate d-inline-block">
                                                            <div class="product-rating" style="width: 90%"></div>
                                                        </div>
                                                        <span class="font-small ml-5 text-muted">(4.0)</span>
                                                    </div>

                                                    <div>
                                                        <span class="font-small text-muted">By <a href="#"><?php echo $p->brand ?? 'Kaunters'; ?></a></span>
                                                    </div>

                                                    <div class="product-card-bottom">
                                                        <div class="product-price">
                                                            <span style="color: #000;">₹<?php echo $p->sale_price; ?></span>
                                                            <span class="old-price">₹<?php echo $p->cost_price; ?></span>
                                                        </div>
                                                    </div>

                                                    <div class="product-card-bottom">
                                                        <div class="add-cart">
                                                            <div class="row gx-2">
                                                                <!-- <div class="col-6">
                                                                    <a class="btn btn-outline-primary w-100 btn-sm d-flex align-items-center justify-content-center" href="<?php echo base_url('website/democart/' . $p->id); ?>">
                                                                        <i class="fi-rs-shopping-cart me-1"></i> Demo
                                                                    </a>
                                                                </div>-->
                                                                <div class="col-6">
                                                                    <a class="btn btn-outline-primary w-100 btn-sm d-flex align-items-center justify-content-center"
                                                                        href="<?php echo base_url('website/add_demo_cart/' . $p->id); ?>">
                                                                        <i class="fi-rs-shopping-cart me-1"></i> Demo
                                                                    </a>
                                                                </div>

                                                                <div class="col-6">
                                                                    <a class="btn btn-primary w-100 btn-sm d-flex align-items-center justify-content-center" href="<?php echo base_url('website/addtocart/' . $p->id); ?>">
                                                                        <i class="fi-rs-shopping-cart me-1"></i> Add
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                <?php
                                    }
                                }
                                ?>



                            </div>
                            <!--End product-grid-4-->
                        </div>


                    </div>
                    <!--End tab-content-->
                </section>
                <!--Products Tabs-->
                <section class="section-padding pb-5">
                    <div class="section-title">
                        <h3 class="">Deals Of The Day</h3>
                        <a class="show-all" href="<?php echo base_url('website/shop'); ?>">
                            All Deals
                            <i class="fi-rs-angle-right"></i>
                        </a>
                    </div>
                    <div class="row">
                        <?php foreach ($deals as $d) { ?>
                            <div class="col-lg-4">
                                <div class="product-cart-wrap style-2">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img">
                                            <a href="#">
                                                <img src="<?= base_url($d->image); ?>" alt="">
                                            </a>
                                        </div>
                                    </div>

                                    <div class="product-content-wrap">
                                        <div class="deals-countdown-wrap">
                                            <div class="deals-countdown" data-countdown="<?= $d->countdown ?>"></div>
                                        </div>

                                        <div class="deals-content">
                                            <h2><a href="#"><?= $d->title ?></a></h2>
                                            <div><span class="font-small text-muted">By <a href="#"><?= $d->brand ?></a></span></div>

                                            <div class="product-card-bottom">
                                                <div class="product-price">
                                                    <span style="color:#000;">₹<?= $d->price ?></span>
                                                    <span class="old-price">₹<?= $d->old_price ?></span>
                                                </div>

                                                <div class="add-cart">
                                                    <a class="add"><i class="fi-rs-shopping-cart mr-5"></i>Add</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- <div class="col-lg-4">
                            <div class="product-cart-wrap style-2">
                                <div class="product-img-action-wrap">
                                    <div class="product-img">
                                        <a href="<?php echo base_url('website/shopproductright'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/banner/banner-6.png'); ?>" alt="" />
                                        </a>
                                    </div>
                                </div>
                                <div class="product-content-wrap">
                                    <div class="deals-countdown-wrap">
                                        <div class="deals-countdown" data-countdown="2026/04/25 00:00:00"></div>
                                    </div>
                                    <div class="deals-content">
                                        <h2><a href="<?php echo base_url('website/shopproductright'); ?>">Band</a></h2>
                                       
                                        <div>
                                            <span class="font-small text-muted">By <a href="#">Kaunters</a></span>
                                        </div>
                                        <div class="product-card-bottom">
                                            <div class="product-price">
                                                <span style="color: #000;">₹24.85</span>
                                                <span class="old-price">₹26.8</span>
                                            </div>
                                            <div class="add-cart">
                                                <a class="add" href="<?php echo base_url('website/shopcart'); ?>"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 d-none d-lg-block">
                            <div class="product-cart-wrap style-2">
                                <div class="product-img-action-wrap">
                                    <div class="product-img">
                                        <a href="<?php echo base_url('website/shopproductright'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/banner/banner-7.png'); ?>" alt="" />
                                        </a>
                                    </div>
                                </div>
                                <div class="product-content-wrap">
                                    <div class="deals-countdown-wrap">
                                        <div class="deals-countdown" data-countdown="2027/03/25 00:00:00"></div>
                                    </div>
                                    <div class="deals-content">
                                        <h2><a href="<?php echo base_url('website/shopproductright'); ?>">Customize Photos</a></h2>
                                    
                                        <div>
                                            <span class="font-small text-muted">By <a href="#">Kaunters</a></span>
                                        </div>
                                        <div class="product-card-bottom">
                                            <div class="product-price">
                                                <span style="color: #000;">₹12.85</span>
                                                <span class="old-price">₹13.8</span>
                                            </div>
                                            <div class="add-cart">
                                                <a class="add" href="<?php echo base_url('website/shopcart'); ?>"><i class="fi-rs-shopping-cart mr-5"></i>Add </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                    </div>
                </section>
                <style>
                    .banner-img {
                        position: relative;
                        height: 350px;
                        /* Set the desired height */
                        overflow: hidden;
                        border-radius: 10px;
                        /* optional for rounded edges */
                    }

                    .banner-img img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        /* Prevents image from squishing */
                        object-position: center;
                        /* Keeps focus centered */
                    }

                    .banner-text {
                        position: absolute;
                        top: 50%;
                        left: 5%;
                        transform: translate(-50%, -50%);
                        text-align: center;
                        color: white;
                    }
                </style>
                <!--End Deals-->
                <section class="banners">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="banner-img">
                                <img src="<?php echo base_url('assets/imgs/banner/banner-1.png'); ?>" alt="" />
                                <div class="banner-text">
                                    <h4 style="color:white;">

                                        Everyday Elegant & <br />Memorable With Our Beautiful Venue<br />

                                    </h4>
                                    <a href="<?php echo base_url('website/shop'); ?>" class="btn btn-xs">Book Now <i class="fi-rs-arrow-small-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="banner-img">
                                <img src="<?php echo base_url('assets/imgs/banner/banner-2.png'); ?>" alt="" />
                                <div class="banner-text">
                                    <h4 style="color:black;">
                                        Two Souls, One <br />
                                        Journey
                                    </h4>
                                    <a href="<?php echo base_url('website/shop'); ?>" class="btn btn-xs">Book Now <i class="fi-rs-arrow-small-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 d-md-none d-lg-flex">
                            <div class="banner-img mb-sm-0">
                                <img src="<?php echo base_url('assets/imgs/banner/banner-3.png'); ?>" alt="" />
                                <div class="banner-text">
                                    <h4> <br /></h4>
                                    <a href="<?php echo base_url('website/shop'); ?>" class="btn btn-xs">Buy Now <i class="fi-rs-arrow-small-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!--End banners-->
            </div>
            <div class="col-lg-1-5 primary-sidebar sticky-sidebar pt-30">
                <div class="sidebar-widget widget-category-2 mb-30">
                    <h5 class="section-title style-1 mb-30">Category</h5>
                    <ul>
                        <li>
                            <a href="<?php echo base_url('website/shop'); ?>"> <img src="<?php echo base_url('assets/imgs/category/1.png'); ?>" alt="" />Invitation Card</a><span class="count">30</span>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/shop'); ?>"> <img src="<?php echo base_url('assets/imgs/category/2.png'); ?>" alt="" />Shagun Envelope</a><span class="count">35</span>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/shop'); ?>"> <img src="<?php echo base_url('assets/imgs/category/3.png'); ?>" alt="" />Shagun Envelope </a><span class="count">42</span>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/shop'); ?>"> <img src="<?php echo base_url('assets/imgs/category/4.png'); ?>" alt="" />Weeding Card Addons</a><span class="count">68</span>
                        </li>
                        <li>
                            <a href="<?php echo base_url('website/shop'); ?>"> <img src="<?php echo base_url('assets/imgs/category/5.png'); ?>" alt="" />E- Invite</a><span class="count">87</span>
                        </li>
                    </ul>
                </div>
                <!-- Fillter By Price -->
                <div class="sidebar-widget price_range range mb-30">
                    <h5 class="section-title style-1 mb-30">Filter</h5>
                    <!-- <div class="price-filter">
                            <div class="price-filter-inner">
                                <div id="slider-range" class="mb-20"></div>
                                <div class="d-flex justify-content-between">
                                    <div class="caption">From: <strong id="slider-range-value1" class="text-brand"></strong></div>
                                    <div class="caption">To: <strong id="slider-range-value2" class="text-brand"></strong></div>
                                </div>
                            </div>
                        </div> -->
                    <div class="list-group">
                        <div class="list-group-item mb-10 mt-10">
                            <label class="fw-600">Cards by Category</label>
                            <div class="custome-checkbox">
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="" />
                                <label class="form-check-label" for="exampleCheckbox1"><span>Welcome Board</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox2" value="" />
                                <label class="form-check-label" for="exampleCheckbox2"><span>Customized Printed petal paper cons</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox3" value="" />
                                <label class="form-check-label" for="exampleCheckbox3"><span>Badges for Bride & Groom</span></label>

                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="" />
                                <label class="form-check-label" for="exampleCheckbox11"><span> Return Gift Hamper Tags</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox21" value="" />
                                <label class="form-check-label" for="exampleCheckbox21"><span>Wedding Itinerary Card / Tent Card</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31" value="" />
                                <label class="form-check-label" for="exampleCheckbox31"><span>Customized Carry Bag</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="" />
                                <label class="form-check-label" for="exampleCheckbox11"><span> Fancy Money Envelope</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox21" value="" />
                                <label class="form-check-label" for="exampleCheckbox21"><span>MGI Envelope</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31" value="" />
                                <label class="form-check-label" for="exampleCheckbox31"><span>Gaddi Box</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox32" value="" />
                                <label class="form-check-label" for="exampleCheckbox32"><span>Customized Sticker</span></label>



                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox12" value="" />
                                <label class="form-check-label" for="exampleCheckbox12"><span>Gift Wrapping Paper & Ribbon</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox22" value="" />
                                <label class="form-check-label" for="exampleCheckbox22"><span>Add Vallum Paper</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox322" value="" />
                                <label class="form-check-label" for="exampleCheckbox322"><span>Sweet Boxes Duplex & MDF</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox3122" value="" />
                                <label class="form-check-label" for="exampleCheckbox3122"><span>Wedding Invitation Cards</span></label>
                            </div>
                            <label class="fw-600 mt-15">Cards by Religion</label>
                            <div class="custome-checkbox">
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox112" value="" />
                                <label class="form-check-label" for="exampleCheckbox112"><span> Hindu</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox212" value="" />
                                <label class="form-check-label" for="exampleCheckbox212"><span>Muslim</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Sikh</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Christian</span></label>
                            </div>
                            <label class="fw-600 mt-15">Cards by Range</label>
                            <div class="custome-checkbox">
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox112" value="" />
                                <label class="form-check-label" for="exampleCheckbox112"><span> Under Rs. 10</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox212" value="" />
                                <label class="form-check-label" for="exampleCheckbox212"><span>Rs 10 - Rs 25</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 25 - Rs 40</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 40 - Rs 60</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 60 - Rs 85</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 85 - Rs 110</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 110 - Rs 150</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 150 - Rs 250</span></label>

                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 250 - Rs 400</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 400 - Rs 600</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31222" value="" />
                                <label class="form-check-label" for="exampleCheckbox31222"><span>Rs 600 - Above</span></label>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url('website/shop'); ?>" class="btn btn-sm btn-default">Categories</a>
                </div>
                <!-- Product sidebar Widget -->


            </div>
        </div>
    </div>


</main>
<section class="newsletter mb-15">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="position-relative newsletter-inner">
                    <div class="newsletter-content">
                        <h2 class="mb-20">
                            Choose cards & make your moments <br />
                            special with us
                        </h2>
                        <p class="mb-45">Celebrate Life’s Moments with <span class="text-brand">Kounters</span></p>
                        <form class="form-subcriber d-flex">
                            <input type="email" placeholder="Your emaill address" />
                            <button class="btn" type="submit">Subscribe</button>
                        </form>
                    </div>
                    <img class="zoom" src="<?php echo base_url('assets/imgs/banner/banner-9.png'); ?>" alt="newsletter" />
                </div>
            </div>
        </div>
    </div>
</section>