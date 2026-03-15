<style>
    :root {
        --pink: #e91e63;
        --green: #1faa00;
        --text: #222;
        --muted: #6b7280;
        --border: #e5e7eb;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .font-heading,
    .display-1,
    .display-2,
    .heading-sm-1 {
        font-family: fangsong;
        color: #253D4E;
        font-weight: 600;
        line-height: 1.2;
    }

    body {
        font-family: 'fangsong';
        color: var(--text);
        background: #fff;
    }

    /* ================= VENUE TITLE ================= */
    .venue-title {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .location {
        color: #374151;
        font-size: 15px;
    }

    .address {
        color: #6b7280;
        font-size: 14px;
    }

    .rating-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #22c55e;
        color: #fff;
        font-size: 13px;
        padding: 6px 10px;
        border-radius: 6px;
    }

    /* ================= ENQUIRY CARD ================= */
    .enquiry-card {
        border-left: 1px solid var(--border);
        padding-left: 32px;
    }

    .price-label {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
    }

    .price {
        color: #e91e1e;
        font-size: 16px;
        font-weight: 600;
    }

    /* Buttons */
    .btn-pill {

        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-pink {
        background: #e91e1e;
        color: #fff;
    }

    .btn-green {
        background: var(--green);
        color: #fff;
    }

    /* ================= FORM ================= */
    .form-label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 2px;
    }

    .form-control {
        border: none;
        border-bottom: 1px solid #d1d5db;
        border-radius: 0;
        padding: 6px 2px;
        font-size: 14px;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #111;
    }

    /* Radio buttons like image */
    .radio-wrap {
        display: flex;
        gap: 28px;
        margin-top: 6px;
    }

    .radio-wrap label {
        display: flex;
        flex-direction: column;
        align-items: center;
        font-size: 13px;
        color: #374151;
    }

    .radio-wrap input {
        appearance: none;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1.8px solid #9ca3af;
        position: relative;
    }

    .radio-wrap input:checked {
        border-color: #2563eb;
    }

    .radio-wrap input:checked::after {
        content: '';
        width: 22px;
        height: 22px;
        background: #2563eb;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* ================= TABS ================= */
    .tabs {
        display: flex;
        gap: 30px;
        margin-top: 28px;
        border-bottom: 1px solid var(--border);
    }

    .tabs span {
        padding-bottom: 10px;
        font-size: 15px;
        color: #6b7280;
    }

    .tabs .active {
        color: #e91e1e;
        border-bottom: 2px solid #e91e1e;
        font-weight: 600;
    }

    /* ================= AREAS ================= */
    .area-card {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 16px;
        font-size: 14px;
    }

    /* ================= PORTFOLIO ================= */
    .portfolio img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 8px;
    }

    /* Layout */
    .function-row {
        display: flex;
        gap: 60px;
        margin-top: 18px;
    }

    .function-col {

        align-items: center;
        gap: 18px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-right: 10px;
    }

    /* RADIO STYLE */
    .radio-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #374151;
        cursor: pointer;
    }

    .radio-pill input {
        display: none;
    }

    .radio-pill span {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid #9ca3af;
        position: relative;
    }

    /* Checked */
    .radio-pill input:checked+span {
        border-color: #e91e1eff;
    }

    .radio-pill input:checked+span::after {
        content: "";
        width: 8px;
        height: 8px;
        background: #e91e1eff;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* WHATSAPP TOGGLE */
    .whatsapp-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }

    /* Switch */
    .switch {
        position: relative;
        width: 44px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: #d1d5db;
        border-radius: 999px;
        transition: 0.3s;
    }

    .slider::before {
        content: "";
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background: white;
        border-radius: 50%;
        transition: 0.3s;
    }

    /* Checked */
    .switch input:checked+.slider {
        background: #7bdc65;
    }

    .switch input:checked+.slider::before {
        transform: translateX(20px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .function-row {
            flex-direction: column;
            gap: 14px;
        }
    }

    /* Responsive */
    @media(max-width:992px) {
        .enquiry-card {
            border-left: none;
            padding-left: 0;
            margin-top: 30px;
        }
    }
</style>
<div class="container py-4">

    <div class="row">
        <!-- LEFT CONTENT -->
        <div class="col-lg-8">

            <img src="<?php echo base_url('assets/imgs/resort.jpg'); ?>" alt="Artstylens">

            <h1 class="venue-title">Hilton Goa Resort</h1>

            <p class="location">📍 North Goa, Goa <span class="text-primary">(View on Map)</span></p>
            <p class="address">Pilerne – Candolim Road, Saipem, Candolim, Goa, India</p>

            <div class="rating-pill mt-2">⭐ 5.0 <span>2 reviews</span></div>


            <!-- TABS -->
            <div class="tabs">
                <span class="active">Banquets</span>
                <span><a href="#portfolio">Projects</a></span>
                <span>About</span>
                <span>Reviews</span>
            </div>

            <style>
                .card {
                    border-radius: 0px;
                    padding: 5px 10px 15px 10px;
                    margin-top: 10px;
                    height: auto;
                }
            </style>
            <!-- AREAS -->
            <div class="card">
                <h3 class="mt-4">Areas Available (3)</h3>
                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <div class="area-card">🏢 300 Seating | 400 Floating<br>Hall</div>
                    </div>
                    <div class="col-md-4">
                        <div class="area-card">🌿 100 Seating | 150 Floating<br>Lawn Area</div>
                    </div>
                    <div class="col-md-4">
                        <div class="area-card">🏊 150 Seating | 200 Floating<br>Poolside</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <!-- PORTFOLIO -->
                <h3 style="margin: 25px 0px 11px 0px;">Portfolio (23)</h3>
                <div class="row g-3 portfolio">
                    <div class="col-6 col-md-3"><img src="https://picsum.photos/300/200?1"></div>
                    <div class="col-6 col-md-3"><img src="https://picsum.photos/300/200?2"></div>
                    <div class="col-6 col-md-3"><img src="https://picsum.photos/300/200?3"></div>
                    <div class="col-6 col-md-3"><img src="https://picsum.photos/300/200?4"></div>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-outline-danger btn-pill mt-3">View 11 more</button>
                </div>

            </div>
        </div>

        <!-- RIGHT ENQUIRY -->
        <div class="col-lg-4">
            <div class="enquiry-card">

                <div class="price-label">Starting Price</div>
                <div class="price mb-3">Price on Request Venue Price</div>

                <div class="d-flex gap-2 mb-3">
                    <button class="btn btn-pink btn-pill w-100">✉ Send Message</button>
                    <button class="btn btn-green btn-pill w-100">📞 View Contact</button>
                </div>

                <!--<h6 class="fw-semibold">Hi Hilton Goa Resort,</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <input class="form-control" placeholder="Full name *">
                    </div>
                    <div class="col-6">
                        <input class="form-control" placeholder="Phone">
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-6">
                        <input class="form-control" placeholder="Email address">
                    </div>
                    <div class="col-6">
                        <input type="text" class="form-control" placeholder="DD/MM/YYYY">
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-6">
                        <input class="form-control" placeholder="No of guests">
                    </div>
                    <div class="col-6">
                        <input class="form-control" placeholder="No of rooms">
                    </div>
                </div>

                <div class="function-row">

                    // Function Type 
                    <div class="function-col">
                        <div class="form-label">Function Type</div>
                        <label class="radio-pill">
                            <input type="radio" name="function_type" checked>
                            <span></span> Pre-Wedding
                        </label>

                        <label class="radio-pill">
                            <input type="radio" name="function_type">
                            <span></span> Wedding
                        </label>
                    </div>

                    //Function Time 
                    <div class="function-col">
                        <div class="form-label">Function Time</div>
                        <label class="radio-pill">
                            <input type="radio" name="function_time" checked>
                            <span></span> Evening
                        </label>

                        <label class="radio-pill">
                            <input type="radio" name="function_time">
                            <span></span> Day
                        </label>
                    </div>

                </div>-->

                <!-- WhatsApp Toggle -->
                <!-- <div class="whatsapp-row">
                    <span class="form-label">Notify me on Whatsapp</span>

                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider"></span>
                    </label>
                </div>


                <button class="btn btn-pink btn-pill w-100 mt-3">
                    Check Availability & Prices
                </button>-->
             <form action="<?php echo base_url('website/check_availability'); ?>" method="post">
    <input type="hidden" name="vendor_id" value="<?= $vendor->id; ?>">

    <h6 class="fw-semibold">Hi <?= $vendor->business_name; ?>,</h6>

    <div class="row g-2">
        <div class="col-6">s
            <input class="form-control" name="name" placeholder="Full name *" required>
        </div>
        <div class="col-6">
            <input class="form-control" name="phone" placeholder="Phone" required>
        </div>
    </div>

    <div class="row g-2 mt-2">
        <div class="col-6">
            <input type="email" class="form-control" name="email" placeholder="Email address">
        </div>
        <div class="col-6">
            <input type="date" name="function_date" class="form-control" required>
        </div>
    </div>

    <div class="row g-2 mt-2">
        <div class="col-6">
            <input type="number" class="form-control" name="guests" placeholder="No of guests">
        </div>
        <div class="col-6">
            <input type="number" class="form-control" name="rooms" placeholder="No of rooms">
        </div>
    </div>

    <div class="function-row mt-3">
        <div class="function-col">
            <div class="form-label">Function Type</div>
            <label class="radio-pill">
                <input type="radio" name="function_type" value="Pre-Wedding" checked> Pre-Wedding
            </label>
            <label class="radio-pill">
                <input type="radio" name="function_type" value="Wedding"> Wedding
            </label>
        </div>

        <div class="function-col">
            <div class="form-label">Function Time</div>
            <label class="radio-pill">
                <input type="radio" name="function_time" value="Evening" checked> Evening
            </label>
            <label class="radio-pill">
                <input type="radio" name="function_time" value="Day"> Day
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-pink btn-pill w-100 mt-3">
        Check Availability & Prices
    </button>
</form>
                <small class="d-block mt-2 text-muted">🔥 In High Demand · 7 enquiries last week</small>

            </div>


        </div>
        <style>
            .about-card {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 6px;
            }

            .about-title {
                font-size: 18px;
                font-weight: 600;
                border-bottom: 1px solid #e5e7eb;
                padding: 12px 16px;
            }

            .about-body {
                padding: 16px;
                font-size: 14px;
                color: #374151;
                line-height: 1.7;
            }

            .about-body strong {
                display: block;
                margin-top: 14px;
                margin-bottom: 4px;
                font-weight: 600;
            }

            .about-body ul {
                padding-left: 18px;
                margin-top: 6px;
            }

            .about-body ul li {
                margin-bottom: 4px;
            }

            .info-grid {
                border-top: 1px solid #e5e7eb;
                margin-top: 20px;
                padding-top: 16px;
                font-size: 13px;
            }

            .info-label {
                font-weight: 600;
                color: #111827;
            }

            .info-value {
                color: #6b7280;
            }
        </style>

        <div class="col-lg-12">
            <div class="container my-4">
                <div class="about-card">

                    <!-- TITLE -->
                    <div class="about-title">
                        About Hilton Goa Resort - Wedding Venues, North Goa, Goa
                    </div>

                    <!-- CONTENT -->
                    <div class="about-body">

                        <p>
                            The city of Goa is home to the Hilton Goa Resort, a ideal location for weddings.
                            This magnificent wedding location is a wonderful choice for you to host all of your wonderful nuptial festivities.
                        </p>

                        <p>
                            It is fully furnished with all the most modern amenities needed to organise different types of marriage functions,
                            from pre-wedding to post-wedding. The Hilton Goa Resort is the finest option if you're seeking for a wedding venue
                            that will meet all of your needs and realise your vision.
                        </p>

                        <strong>Space Available at Hilton Goa Resort</strong>
                        <p>
                            The exquisite venue got started in 2015 and it seamlessly combines elegance, versatility, and natural beauty.
                            Whether you envision a grand indoor banquet hall or an enchanting outdoor affair, the distinguished establishment
                            provides the perfect setting for your special event.
                        </p>

                        <p>
                            Step into the spacious indoor banquet hall, where luxury meets comfort.
                            With a capacity to accommodate 300 to 400 guests, this opulent space is meticulously designed to create a sophisticated atmosphere.
                            The lawn has a seating capacity of 100 guests and 150 guests floating capacity.
                        </p>

                        <p>
                            Additionally, they offer lovely decoration to make the lawn appear perfect for hosting all of your events.
                            They provide you with a variety of amenities, including furniture, power, and amazing support staff.
                        </p>

                        <strong>Cuisine</strong>
                        <p>
                            They have a vast selection of items on their menu that are prepared with complete hygiene and love.
                            In addition to providing in-house cooking, their staff attends to all of the visitors' needs.
                        </p>

                        <strong>Location</strong>
                        <p>
                            Hilton Goa Resort is situated at Goa. For upscale leisure travellers, corporate events, social gatherings,
                            and residential weddings, this opulent banqueting is regarded as the best wedding venue in Goa.
                        </p>

                        <strong>Facilities available at Hilton Goa Resort</strong>
                        <p>
                            Experience a dynamic and customizable event at this venue with their in-house DJ and option for outside DJs,
                            in-house catering and decor flexibility.
                        </p>

                        <ul>
                            <li>Guest accommodation</li>
                            <li>Bridal dressing room</li>
                            <li>Parking area</li>
                            <li>In-house restaurant</li>
                            <li>Flexible Catering Policy</li>
                            <li>Ample Parking Space</li>
                        </ul>

                        <strong>Latest pricing and photos of weddings at Hilton Goa Resort</strong>
                        <p>
                            Checkout the Hilton Goa resort price, photos album and the reviews section on the venue's WMG profile
                            and reach out to the vendor to get the best wedding packages.
                        </p>

                        <!-- INFO GRID -->
                        <div class="row info-grid">
                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Been on WedMeGood Since</div>
                                <div class="info-value">5 years 5 months</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Room Count</div>
                                <div class="info-value">104 Rooms</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Catering policy</div>
                                <div class="info-value">Inhouse catering only</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Decor Policy</div>
                                <div class="info-value">Outside decorators permitted</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Space</div>
                                <div class="info-value">Indoor, Outdoor, Poolside space</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Small Party Venue</div>
                                <div class="info-value">Less than 50 Pax allowed</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Start of Venue</div>
                                <div class="info-value">Started in 2015</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Parking</div>
                                <div class="info-value">There is sufficient parking available</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">Outside Alcohol</div>
                                <div class="info-value">In house alcohol available, Outside alcohol permitted</div>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <div class="info-label">DJ Policy</div>
                                <div class="info-value">In house DJ available, Outside DJ permitted</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <style>
                .review-card {
                    background: #fff;
                    border: 1px solid #e5e7eb;
                    border-radius: 6px;
                }

                .review-header {
                    padding: 12px 16px;
                    font-weight: 600;
                    border-bottom: 1px solid #e5e7eb;
                }

                .rating-box {
                    font-size: 14px;
                }

                .rating-pill {
                    background: #22c55e;
                    color: #fff;
                    font-size: 13px;
                    padding: 4px 8px;
                    border-radius: 6px;
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                }

                .rating-row {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    margin-bottom: 8px;
                }

                .rating-bar {
                    flex: 1;
                    height: 8px;
                    background: #eee;
                    border-radius: 4px;
                    overflow: hidden;
                }

                .rating-bar span {
                    display: block;
                    height: 100%;
                    background: #ff7a00;
                }

                .review-form textarea,
                .review-form input {
                    border-radius: 2px;
                }

                .star-box span {
                    display: inline-block;
                    width: 18px;
                    height: 18px;
                    border: 1px solid #d1d5db;
                    margin-right: 4px;
                    border-radius: 2px;
                }

                .review-item {
                    border-top: 1px solid #e5e7eb;
                    padding: 16px;
                }

                .avatar {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    background: #e5e7eb;
                }

                .review-name {
                    font-weight: 600;
                    font-size: 14px;
                }

                .verified {
                    color: #e91e63;
                    font-size: 13px;
                }

                .review-text {
                    font-size: 14px;
                    color: #374151;
                    margin-top: 8px;
                }

                .review-images img {
                    width: 80px;
                    height: 80px;
                    object-fit: cover;
                    border-radius: 4px;
                    margin-right: 6px;
                }

                .view-all-btn {
                    border-top: 1px solid #e5e7eb;
                    padding: 12px;
                    text-align: center;
                }
            </style>
            <div class="col-lg-12">
                <div class="container my-4">
                    <div class="review-card">

                        <!-- HEADER -->
                        <div class="review-header">
                            Reviews for Hilton Goa Resort (2)
                        </div>

                        <!-- TOP SECTION -->
                        <div class="row g-0">
                            <!-- LEFT : DISTRIBUTION -->
                            <div class="col-md-4 border-end p-3 rating-box">

                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <strong>Rating Distribution</strong>
                                    <span class="rating-pill">⭐ 5.0</span>
                                </div>

                                <div class="rating-row">
                                    <span>5 ★</span>
                                    <div class="rating-bar"><span style="width:100%"></span></div>
                                    <small>2 reviews</small>
                                </div>

                                <div class="rating-row">
                                    <span>4 ★</span>
                                    <div class="rating-bar"><span style="width:0%"></span></div>
                                    <small>0 reviews</small>
                                </div>

                                <div class="rating-row">
                                    <span>3 ★</span>
                                    <div class="rating-bar"><span style="width:0%"></span></div>
                                    <small>0 reviews</small>
                                </div>

                                <div class="rating-row">
                                    <span>2 ★</span>
                                    <div class="rating-bar"><span style="width:0%"></span></div>
                                    <small>0 reviews</small>
                                </div>

                                <div class="rating-row">
                                    <span>1 ★</span>
                                    <div class="rating-bar"><span style="width:0%"></span></div>
                                    <small>0 reviews</small>
                                </div>

                                <small class="text-muted d-block mt-2">
                                    Last Review Updated on 24 Apr 2025
                                </small>

                            </div>

                            <!-- RIGHT : FORM -->
                            <div class="col-md-8 p-3 review-form">
                                <strong>Review Hilton Goa Resort</strong>

                                <div class="mt-2">
                                    <small class="fw-semibold">Rate Vendor*</small><br>
                                    <div class="star-box mt-1">
                                        <span></span><span></span><span></span><span></span><span></span>
                                    </div>
                                </div>

                                <textarea class="form-control mt-3" rows="4"
                                    placeholder="Tell us about your experience*"></textarea>

                                <input class="form-control mt-3"
                                    placeholder="How much did you spend on this vendor?">

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button class="btn btn-outline-secondary btn-sm">Add Photos</button>
                                    <button class="btn btn-danger btn-sm">Submit Review</button>
                                </div>
                            </div>
                        </div>

                        <!-- REVIEWS LIST -->
                        <div class="review-item">
                            <div class="d-flex gap-3">
                                <div class="avatar"></div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="review-name">Asmita Patil</span>
                                        <span class="rating-pill">⭐ 5.0</span>
                                    </div>
                                    <small class="text-muted">
                                        Reviewed 8 months ago | <span class="verified">Certified Review</span>
                                    </small>

                                    <div class="review-text">
                                        Our wedding venue, the Hilton Goa has amazing food, and is a great
                                        option for an intimate wedding.
                                        <span class="text-danger">Source</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="review-item">
                            <div class="d-flex gap-3">
                                <div class="avatar"></div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="review-name">Tanisha</span>
                                        <span class="rating-pill">⭐ 5.0</span>
                                    </div>
                                    <small class="text-muted">
                                        Reviewed 1 year 6 months ago | <span class="verified">Certified Review</span>
                                    </small>

                                    <div class="review-text">
                                        Our venue, The Hilton Goa Resort, offered an enchanting hillside location,
                                        nestled within a forest, offering breathtaking views and traditional Goan vibes.
                                        <span class="text-danger">Source</span>
                                    </div>

                                    <div class="review-images mt-2">
                                        <img src="https://picsum.photos/100?1">
                                        <img src="https://picsum.photos/100?2">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- VIEW ALL -->
                        <div class="view-all-btn">
                            <button class="btn btn-outline-danger btn-sm rounded-pill">
                                View All
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>