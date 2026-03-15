<style>
    .category-card {
        position: relative;
        display: flex;
        align-items: center;
        border-radius: 0.5rem;
        overflow: hidden;
        text-decoration: none;
        color: #000;
    }

    .category-card h5 {
        margin: 0px 0px 5px 0px;
        font-weight: 600;
    }

    .category-card p {
        margin: 0;
        font-size: 15px;
        color: #555;
    }


    /* half-circle image on right side */
    .category-img {

        width: 30%;
        border-radius: 90px 0px 0px 90px;
        margin-bottom: -8px;

    }

    .category-img img {

        border-radius: 90px 0px 0px 90px;


    }

    .con {
        padding-left: 45px;

    }

    body {
        font-family: Arial, sans-serif;
        background: url('https://via.placeholder.com/1500x600') no-repeat center center/cover;
        margin: 0;
        padding: 0;
    }

    .search-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 0px;
    }

    select,
    button {
        padding: 12px;
        margin: 0 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 16px;
    }

    select {
        width: 200px;
    }

    button {
        background-color: #ff3377;
        color: white;
        border: none;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #e62e6b;
    }

    /* position & style the arrow buttons */
    #partenerrr .owl-nav button.owl-prev,
    #partenerrr .owl-nav button.owl-next {
        position: absolute;
        top: 25%;
        background: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        font-size: 24px;
        line-height: 36px;
        color: #000;
        transition: all .3s ease;
    }

    #partenerrr .owl-nav button.owl-prev:hover,
    #partenerrr .owl-nav button.owl-next:hover {
        background: #0041ce;
        color: #fff;
    }

    #partenerrr .owl-nav button.owl-prev {
        left: -20px;
    }

    #partenerrr .owl-nav button.owl-next {
        right: -20px;
    }


    #choreo .owl-nav button.owl-prev,
    #choreo .owl-nav button.owl-next {
        position: absolute;
        top: 25%;
        background: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        font-size: 24px;
        line-height: 36px;
        color: #000;
        transition: all .3s ease;
    }

    #choreo .owl-nav button.owl-prev:hover,
    #choreo .owl-nav button.owl-next:hover {
        background: #0041ce;
        color: #fff;
    }

    #choreo .owl-nav button.owl-prev {
        left: -20px;
    }

    #choreo .owl-nav button.owl-next {
        right: -20px;
    }

    .owl-theme .owl-dots .owl-dot {
        display: none;
        zoom: 1;
    }


    #event .owl-nav button.owl-prev,
    #event .owl-nav button.owl-next {
        position: absolute;
        top: 25%;
        background: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        font-size: 24px;
        line-height: 36px;
        color: #000;
        transition: all .3s ease;
    }

    #event .owl-nav button.owl-prev:hover,
    #event .owl-nav button.owl-next:hover {
        background: #0041ce;
        color: #fff;
    }

    #event .owl-nav button.owl-prev {
        left: -20px;
    }

    #event .owl-nav button.owl-next {
        right: -20px;
    }


    #bands .owl-nav button.owl-prev,
    #bands .owl-nav button.owl-next {
        position: absolute;
        top: 25%;
        background: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        font-size: 24px;
        line-height: 36px;
        color: #000;
        transition: all .3s ease;
    }

    #bands .owl-nav button.owl-prev:hover,
    #bands .owl-nav button.owl-next:hover {
        background: #0041ce;
        color: #fff;
    }

    #bands .owl-nav button.owl-prev {
        left: -20px;
    }

    #bands .owl-nav button.owl-next {
        right: -20px;
    }


    #venues .owl-nav button.owl-prev,
    #venues .owl-nav button.owl-next {
        position: absolute;
        top: 25%;
        background: #fff;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        font-size: 24px;
        line-height: 36px;
        color: #000;
        transition: all .3s ease;
    }

    #venues .owl-nav button.owl-prev:hover,
    #venues .owl-nav button.owl-next:hover {
        background: #0041ce;
        color: #fff;
    }

    #venues .owl-nav button.owl-prev {
        left: -20px;
    }

    #venues .owl-nav button.owl-next {
        right: -20px;
    }

    h1 {
        font-size: 40px !important;
    }

    .item:hover {
        z-index: 10;
        /* brings hovered card above others */
    }

    .venue-overlay {
        position: absolute;
        right: 14px;
        bottom: 80px;
        /* stays inside card */
        background: rgba(0, 0, 0, 0.85);
        color: #fff;
        padding: 14px;
        border-radius: 12px;
        width: 190px;
        z-index: 5;
        /* ONLY above card content */
    }


    .venue-card {
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        transition: transform .2s ease;
        position: relative;
        z-index: 1;
    }

    .venue-card:hover {
        transform: translateY(-4px);
    }

    .venue-img {
        position: relative;
    }

    .venue-img img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    .rating-badge {
        position: absolute;
        right: 10px;
        top: 10px;
        background: #28a745;
        color: #fff;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 13px;
    }

    .rating-badge small {
        opacity: .9;
    }

    .venue-body {
        padding: 14px 16px;
    }

    .venue-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .venue-meta {
        font-size: 13px;
        color: #6c757d;
        display: flex;
        gap: 14px;
        margin-bottom: 10px;
    }

    .venue-meta i {
        color: #ff7a18;
    }

    .venue-food {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .venue-food .label {
        display: block;
        font-size: 12px;
        color: #28a745;
    }

    .venue-food .label1 {
        display: block;
        font-size: 12px;
        color: #ff0000ff;
    }

    .venue-food strong {
        font-size: 15px;
    }

    .venue-food small {
        font-size: 12px;
        color: #6c757d;
    }

    .venue-footer {
        display: flex;
        gap: 12px;
        font-size: 12px;
        color: #555;
    }

    .venue-footer .more {
        color: #0041ce;
        text-decoration: none;
        font-weight: 500;
    }

    .more-wrapper {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .more-text {
        color: #6a1b9a;
        font-weight: 600;
        font-size: 14px;
    }

    .more-tooltip {
        position: absolute;

        top: -10px;
        transform: translateY(-100%);
        background: rgba(0, 0, 0, 0.85);
        color: #fff;
        width: 260px;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 13px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        opacity: 0;
        visibility: hidden;
        transition: all 0.25s ease;
        z-index: 99;
    }

    .more-tooltip::after {
        content: "";
        position: absolute;
        bottom: -6px;
        left: 20px;
        border-width: 6px;
        border-style: solid;
        border-color: rgba(0, 0, 0, 0.85) transparent transparent transparent;
    }

    .more-wrapper:hover .more-tooltip {
        opacity: 1;
        visibility: visible;
    }

    .more-tooltip ul {
        padding-left: 16px;
        margin: 0;
    }

    .more-tooltip li {
        margin-bottom: 6px;
        line-height: 1.4;
    }

    .more-tooltip .highlight {
        margin-top: 8px;
        color: #ffcc80;
        font-weight: 600;
    }

    @media (max-width:2560px) {
        .more-tooltip {
            left: -143px;
        }
    }

    @media (max-width:1440px) {
        .more-tooltip {
            left: -160px;
        }
    }

    @media (max-width:1024px) {
        .more-tooltip {
            left: -144px;
        }
    }

    @media (max-width:768px) {
        .more-tooltip {
            left: -126px;
        }
    }

    @media (max-width:425px) {
        .more-tooltip {
            left: -98px;
        }
    }

    /* Overlay (if needed later) */
    .photographer-overlay {
        position: absolute;
        right: 14px;
        bottom: 80px;
        background: rgba(0, 0, 0, 0.85);
        color: #fff;
        padding: 14px;
        border-radius: 12px;
        width: 190px;
        z-index: 5;
    }

    /* Card */
    .photographer-card {
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        transition: transform .2s ease;
        position: relative;
        z-index: 1;
    }

    .photographer-card:hover {
        transform: translateY(-4px);
    }

    /* Image */
    .photographer-img {
        position: relative;
    }

    .photographer-img img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }

    /* Rating badge */
    .rating-badge {
        position: absolute;
        right: 10px;
        top: 10px;
        background: #28a745;
        color: #fff;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 13px;
    }

    .rating-badge small {
        opacity: .9;
    }

    /* Body */
    .photographer-body {
        padding: 14px 16px;
    }

    /* Title */
    .photographer-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .verified {
        color: #1a73e8;
        font-size: 14px;
    }

    /* Meta */
    .photographer-meta {
        font-size: 13px;
        color: #6c757d;
        display: flex;
        gap: 14px;
        margin-bottom: 6px;
    }

    .photographer-meta i {
        color: #ff7a18;
    }

    /* Category */
    .photographer-category {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 8px;
    }

    /* Price */
    .photographer-price {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .photographer-price small {
        font-size: 13px;
        color: #6c757d;
        font-weight: 500;
    }

    /* Footer */
    .photographer-footer {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 12px;
        color: #555;
    }

    /* Tags */
    .tag {
        background: #f1f3f6;
        color: #333;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
    }

    /* Tooltip */
    .more-wrapper {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .more-text {
        color: #6a1b9a;
        font-weight: 600;
        font-size: 14px;
    }

    /* Tooltip box */
    .more-tooltip {
        position: absolute;
        top: -10px;
        transform: translateY(-100%);
        background: rgba(0, 0, 0, 0.85);
        color: #fff;
        width: 260px;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 13px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        opacity: 0;
        visibility: hidden;
        transition: all 0.25s ease;
        z-index: 99;
    }

    /* Tooltip arrow */
    .more-tooltip::after {
        content: "";
        position: absolute;
        bottom: -6px;
        left: 20px;
        border-width: 6px;
        border-style: solid;
        border-color: rgba(0, 0, 0, 0.85) transparent transparent transparent;
    }

    /* Hover */
    .more-wrapper:hover .more-tooltip {
        opacity: 1;
        visibility: visible;
    }

    /* Tooltip list */
    .more-tooltip ul {
        padding-left: 16px;
        margin: 0;
    }

    .more-tooltip li {
        margin-bottom: 6px;
        line-height: 1.4;
    }

    .more-tooltip .highlight {
        margin-top: 8px;
        color: #ffcc80;
        font-weight: 600;
    }

    /* Responsive tooltip positioning */
    @media (max-width:2560px) {
        .more-tooltip {
            left: -143px;
        }
    }

    @media (max-width:1440px) {
        .more-tooltip {
            left: -160px;
        }
    }

    @media (max-width:1024px) {
        .more-tooltip {
            left: -144px;
        }
    }

    @media (max-width:768px) {
        .more-tooltip {
            left: -126px;
        }
    }

    @media (max-width:425px) {
        .more-tooltip {
            left: -98px;
        }
    }
</style>

<main class="main">
    <div class="page-header mt-30 mb-50">
        <div class="container">
            <div class="archive-header">
                <div class="row align-items-center">
                    <div class="col-xl-3">
                        <h1 class="mb-15">Vendors</h1>
                        <div class="breadcrumb">
                            <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                            <span></span> Vendors
                        </div>
                    </div>
                    <div class="col-xl-9 text-end d-none d-xl-block">
                        <ul class="tags-list">
                            <li class="hover-up">
                                <a href="<?php echo base_url('website/visitingcard'); ?>"><i class="fi-rs-cross mr-10"></i>Venues</a>
                            </li>
                            <li class="hover-up active">
                                <a href="<?php echo base_url('website/visitingcard'); ?>"><i class="fi-rs-cross mr-10"></i>Photographers</a>
                            </li>
                            <li class="hover-up">
                                <a href="<?php echo base_url('website/visitingcard'); ?>"><i class="fi-rs-cross mr-10"></i>Food</a>
                            </li>
                            <li class="hover-up">
                                <a href="<?php echo base_url('website/visitingcard'); ?>"><i class="fi-rs-cross mr-10"></i>Planning</a>
                            </li>
                            <li class="hover-up mr-0">
                                <a href="<?php echo base_url('website/visitingcard'); ?>"><i class="fi-rs-cross mr-10"></i>DJs</a>
                            </li>
                        </ul>

                    </div>
                    <div class="search-container">
                        <form action="#" method="get">
                            <select name="vendor_type" required style="background-color: #ffffffff;">
                                <option value="">Select vendor type</option>
                                <option value="photographer">Photographer</option>
                                <option value="caterer">Caterer</option>
                                <option value="makeup">Makeup Artist</option>
                                <option value="decorator">Decorator</option>
                            </select>

                            <select name="city" required style="background-color: #ffffffff;">
                                <option value="">Select city</option>
                                <option value="delhi">Delhi</option>
                                <option value="mumbai">Mumbai</option>
                                <option value="bangalore">Bangalore</option>
                                <option value="chennai">Chennai</option>
                            </select>

                            <button type="submit">Search</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-30">
        <div class="row">
            <div class="col-12">

                <div class="shop-product-fillter">
                    <div class="totall-product">
                        <p>We found <strong class="text-brand">29</strong> options for you!</p>
                    </div>
                    <div class="sort-by-product-area">
                        <div class="sort-by-cover mr-10">
                            <div class="sort-by-product-wrap">
                                <div class="sort-by">
                                    <span><i class="fi-rs-apps"></i>Show:</span>
                                </div>
                                <div class="sort-by-dropdown-wrap">
                                    <span> 50 <i class="fi-rs-angle-small-down"></i></span>
                                </div>
                            </div>
                            <div class="sort-by-dropdown">
                                <ul>
                                    <li><a class="active" href="#">50</a></li>
                                    <li><a href="#">100</a></li>
                                    <li><a href="#">150</a></li>
                                    <li><a href="#">200</a></li>
                                    <li><a href="#">All</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="sort-by-cover">
                            <div class="sort-by-product-wrap">
                                <div class="sort-by">
                                    <span><i class="fi-rs-apps-sort"></i>Sort by:</span>
                                </div>
                                <div class="sort-by-dropdown-wrap">
                                    <span> Featured <i class="fi-rs-angle-small-down"></i></span>
                                </div>
                            </div>
                            <div class="sort-by-dropdown">
                                <ul>
                                    <li><a class="active" href="#">Featured</a></li>
                                    <li><a href="#">Price: Low to High</a></li>
                                    <li><a href="#">Price: High to Low</a></li>
                                    <li><a href="#">Release Date</a></li>
                                    <li><a href="#">Avg. Rating</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row product-grid">
                    <!-- product card starts-->
                    <div class="container my-4">
                        <div class="row g-3">

                            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                <a href="#" class="category-card" style="background:#dfe7ff;">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 con">
                                            <h5>Venues</h5>
                                            <p>Banquet Halls, Marriage Garden / Lawn…</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 text-end category-img">
                                            <img src="<?php echo base_url('assets/imgs/shop/venues.jpg'); ?>" alt="Venues" class="img-fluid">
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                <a href="#" class="category-card" style="background:#f5d2b8;">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 con">
                                            <h5>Photographers</h5>
                                            <p>Photographers</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 category-img">
                                            <img src="<?php echo base_url('assets/imgs/shop/photograph.jpg'); ?>" alt="Photographers">
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                <a href="#" class="category-card" style="background:#e8c0bb;">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 con">
                                            <h5>Food</h5>
                                            <p>Catering Services, Cake, Chaat & Food Stalls</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 category-img">
                                            <img src="<?php echo base_url('assets/imgs/shop/plan.jpg'); ?>" alt="Makeup">
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                <a href="#" class="category-card" style="background:#f9c5a7;">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 con">
                                            <h5>Planning &amp; Decor</h5>
                                            <p>Wedding Planners, Decorators</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 category-img">
                                            <img src="<?php echo base_url('assets/imgs/shop/decoration.jpg'); ?>" alt="Planning & Decor">
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                <a href="#" class="category-card" style="background:#f5dbc5;">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 con">
                                            <h5>Music & Dance</h5>
                                            <p>DJs, Sangeet Choreographer, Wedding Entertainment</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 category-img">
                                            <img src="<?php echo base_url('assets/imgs/shop/dj.jpg'); ?>" alt="Virtual Planning">
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                                <a href="#" class="category-card" style="background:#e5d4a7;">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 con">
                                            <h5>Pre Wedding Shoot</h5>
                                            <p>Pre Wedding Shoot Locations, Pre Wedding Photographers</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-6 category-img">
                                            <img src="<?php echo base_url('assets/imgs/shop/shoot.jpg'); ?>" alt="Mehndi">
                                        </div>
                                    </div>
                                </a>
                            </div>

                        </div>
                    </div>

                </div>


                <h1 id="book" style="color: #004b84" class="text-center">Top Venues</h1>
                <hr style="border: 1px solid white">
                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme" id="venues">

                            <div class="item">
                                <div class="venue-card shadow-sm">

                                    <!-- Image -->
                                    <div class="venue-img">
                                        <a href="<?php echo base_url('website/singlevendors/'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/shop/venue1.jpg'); ?>" alt="Venue">
                                        </a>

                                        <!-- Rating -->
                                        <span class="rating-badge">
                                            <i class="fa fa-star"></i> 5.0 <small>(2 reviews)</small>
                                        </span>
                                    </div>

                                    <!-- Content -->
                                    <div class="venue-body">
                                        <h5 class="venue-title">Hilton Goa Resort</h5>

                                        <div class="venue-meta">
                                            <span><i class="fa fa-map-marker"></i> North Goa, Goa</span>
                                            <span><i class="fa fa-building"></i> 5 Star Hotel</span>
                                        </div>

                                        <div class="venue-food">
                                            <div>
                                                <span class="label">Veg</span>
                                                <strong>₹ 2,400</strong> <small>per plate</small>
                                            </div>
                                            <div>
                                                <span class="label1">Non-Veg</span>
                                                <strong>₹ 2,700</strong> <small>per plate</small>
                                            </div>
                                        </div>

                                        <div class="venue-footer">
                                            <span>100-400 pax</span>
                                            <span>104 Rooms</span>
                                            <div class="more-wrapper">
                                                <span class="more-text">+4 more</span>

                                                <div class="more-tooltip">
                                                    <ul>
                                                        <li>100–400 pax</li>
                                                        <li>104 Rooms</li>
                                                        <li>Indoor/Outdoor Poolside</li>
                                                        <li>Inhouse catering only</li>
                                                        <li>Outside decorators permitted</li>
                                                        <li class="highlight">In High Demand · 10 enquiries last week</li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <h2 id="book" style="color:#004b84; margin-top: 23px;" class="text-center">Top Photographers</h2>
                <hr style="border: 1px solid white">

                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme" id="choreo">

                            <div class="item">
                                <div class="photographer-card shadow-sm">
                                    <div class="photographer-img">
                                        <a href="<?php echo base_url('website/singlevendors/'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/shop/photo1.jpg'); ?>" alt="Artstylens">
                                        </a>
                                        <span class="rating-badge">
                                            <i class="fa fa-star"></i> 4.9 <small>(303 reviews)</small>
                                        </span>
                                    </div>
                                    <div class="photographer-body">
                                        <h5 class="photographer-title">
                                            Artstylens <i class="fa fa-check-circle verified"></i>
                                        </h5>
                                        <div class="photographer-meta">
                                            <span><i class="fa fa-map-marker"></i> Goa</span>
                                        </div>
                                        <div class="photographer-category">
                                            Photo + Video
                                        </div>
                                        <div class="photographer-price">
                                            ₹ 60,000 <small>per day</small>
                                        </div>
                                        <div class="photographer-footer">
                                            <span class="tag">Users’ Choice Awards</span>
                                            <span class="tag">Small Function</span>
                                            <div class="more-wrapper">
                                                <span class="more-text">+3 more</span>

                                                <div class="more-tooltip">
                                                    <ul>
                                                        <li>Users’ Choice Awards Winner</li>
                                                        <li>Small Function 30000 For 4 hours</li>
                                                        <li>Bridal Portraits : 137 votes</li>
                                                        <li>Professionalism : 241 votes</li>
                                                        <li class="highlight">
                                                            In High Demand · 25 enquiries last week
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <h2 id="book" style="color:#004b84; margin-top: 23px;" class="text-center">Top Caterers</h2>
                <hr style="border: 1px solid white">
                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme" id="partenerrr">

                            <div class="item">
                                <div class="venue-card shadow-sm">

                                    <!-- Image -->
                                    <div class="venue-img">
                                        <a href="<?php echo base_url('website/singlevendors/'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/shop/cat3.jpg'); ?>" alt="Venue">
                                        </a>

                                        <!-- Rating -->
                                        <span class="rating-badge">
                                            <i class="fa fa-star"></i> 5.0 <small>(2 reviews)</small>
                                        </span>
                                    </div>

                                    <!-- Content -->
                                    <div class="venue-body">
                                        <h5 class="venue-title">Hilton Goa Resort</h5>

                                        <div class="venue-meta">
                                            <span><i class="fa fa-map-marker"></i> North Goa, Goa</span>
                                            <!-- <span><i class="fa fa-building"></i> 5 Star Hotel</span> -->
                                        </div>

                                        <div class="venue-food">
                                            <div>
                                                <span class="label">Veg</span>
                                                <strong>₹ 2,400</strong> <small>per plate</small>
                                            </div>
                                            <div>
                                                <span class="label1">Non-Veg</span>
                                                <strong>₹ 2,700</strong> <small>per plate</small>
                                            </div>
                                        </div>

                                        <div class="venue-footer">
                                            <span>Thai Cuisine</span>
                                            <span>Indian Cuisine</span>
                                            <div class="more-wrapper">
                                                <span class="more-text">+4 more</span>

                                                <div class="more-tooltip">
                                                    <ul>
                                                        <li>100–400 pax</li>
                                                        <li>104 Rooms</li>
                                                        <li>Indoor/Outdoor Poolside</li>
                                                        <li>Inhouse catering only</li>
                                                        <li>Outside decorators permitted</li>
                                                        <li class="highlight">In High Demand · 10 enquiries last week</li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <h2 id="book" style="color:#004b84; margin-top: 23px;" class="text-center">Top Event Planners</h2>
                <hr style="border: 1px solid white">
                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme" id="bands">

                            <div class="item">
                                <div class="photographer-card shadow-sm">
                                    <div class="photographer-img">
                                        <a href="<?php echo base_url('website/singlevendors/'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/shop/venue5.jpg'); ?>" alt="Artstylens">
                                        </a>
                                        <span class="rating-badge">
                                            <i class="fa fa-star"></i> 4.9 <small>(303 reviews)</small>
                                        </span>
                                    </div>
                                    <div class="photographer-body">
                                        <h5 class="photographer-title">
                                            ShaadiWaale <i class="fa fa-check-circle verified"></i>
                                        </h5>
                                        <div class="photographer-meta">
                                            <span><i class="fa fa-map-marker"></i> Goa</span>
                                        </div>
                                        <div class="photographer-category">
                                            Planning Fee
                                        </div>
                                        <div class="photographer-price">
                                            ₹ 60,000 <small>onwards</small>
                                        </div>
                                        <div class="photographer-footer">
                                            <span class="tag">Inhouse & Out..</span>
                                            <span class="tag">Small Function</span>
                                            <div class="more-wrapper">
                                                <span class="more-text">+3 more</span>

                                                <div class="more-tooltip">
                                                    <ul>
                                                        <li>Users’ Choice Awards Winner</li>
                                                        <li>Small Function 30000 For 4 hours</li>
                                                        <li>Bridal Portraits : 137 votes</li>
                                                        <li>Professionalism : 241 votes</li>
                                                        <li class="highlight">
                                                            In High Demand · 25 enquiries last week
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                 <h2 id="book" style="color:#004b84; margin-top: 23px;" class="text-center">Top Bands </h2>
                <hr style="border: 1px solid white">
                <div class="row">
                    <div class="col-md-12">
                        <div class="owl-carousel owl-theme" id="event">

                            <div class="item">
                                <div class="photographer-card shadow-sm">
                                    <div class="photographer-img">
                                        <a href="<?php echo base_url('website/singlevendors/1'); ?>">
                                            <img src="<?php echo base_url('assets/imgs/shop/band2.jpg'); ?>" alt="Artstylens">
                                        </a>
                                        <span class="rating-badge">
                                            <i class="fa fa-star"></i> 4.9 <small>(303 reviews)</small>
                                        </span>
                                    </div>
                                    <div class="photographer-body">
                                        <h5 class="photographer-title">
                                            BandsWaale <i class="fa fa-check-circle verified"></i>
                                        </h5>
                                        <div class="photographer-meta">
                                            <span><i class="fa fa-map-marker"></i> Goa</span>
                                        </div>
                                        <div class="photographer-category">
                                            Planning Fee
                                        </div>
                                        <div class="photographer-price">
                                            ₹ 30,000 <small>onwards</small>
                                        </div>
                                        <div class="photographer-footer">
                                            <span class="tag">Live Music</span>
                                            <span class="tag">Wedding Band</span>
                                            <div class="more-wrapper">
                                                <span class="more-text">+3 more</span>

                                                <div class="more-tooltip">
                                                    <ul>
                                                        <li>Users’ Choice Awards Winner</li>
                                                        <li>Small Function 30000 For 4 hours</li>
                                                        <li>Bridal Portraits : 137 votes</li>
                                                        <li>Professionalism : 241 votes</li>
                                                        <li class="highlight">
                                                            In High Demand · 40 enquiries last week
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>



               




                <!-- <div class="container mt-5">



                    <div class="row">

                        <?php if (!empty($vendors)) { ?>

                            <?php foreach ($vendors as $vendor) { ?>

                                <div class="col-md-4 mb-4">

                                    <div class="card p-3">

                                        <h5><?= isset($vendor->name) ? $vendor->name : '' ?></h5>

                                        <p>Owner: <?= isset($vendor->owner) ? $vendor->owner : '' ?></p>

                                        <p>Phone: <?= isset($vendor->phone) ? $vendor->phone : '' ?></p>

                                        <a href="<?= base_url('website/vendor_profile/' . $vendor->id) ?>" class="btn btn-primary">
                                            View Vendor
                                        </a>

                                    </div>

                                </div>

                            <?php } ?>

                        <?php } else { ?>

                            <p>No Vendors Found</p>

                        <?php } ?>
                        <?php foreach ($categories as $cat) { ?>

                            <div class="category-card">

                                <img src="<?= base_url('uploads/category/' . $cat->image) ?>" width="100">

                                <h4><?= $cat->category_name ?></h4>

                            </div>

                        <?php } ?>

                    </div>

                </div> -->
            </div>
        </div>
    </div>
</main>