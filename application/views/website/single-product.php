<?php
$prod_id = $product_detail['id'];
$allrating = $this->db->order_by('id', 'DESC')->get_where('rating', array('product_id' => $prod_id))->result_array();
$totolrating = count($allrating);

// echo "<pre>";
// print_r($allrating);die;
?>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />


<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<!-- Elevate Zoom -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/elevatezoom/3.0.8/jquery.elevateZoom.min.js"></script>


<style>
    :root {
        --secondary-color: #ff5733;
        /* Your new value */
    }

    body {
        background: none;
    }

    .detail-gallery {
        position: relative;
        margin: 20px 0;
    }

    .zoom-icon {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
        color: #fff;
        font-size: 20px;
    }

    .product-image-slider {
        width: 100%;
        margin-bottom: 15px;
    }

    .product-image-slider .swiper-slide img {
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 10px;
    }

    .slider-nav-thumbnails {
        margin-top: 10px;
    }

    .slider-nav-thumbnails .swiper-slide img {
        width: 100%;
        height: 100px;
        object-fit: cover;
        border-radius: 5px;
        cursor: pointer;
    }

    .swiper-button-next,
    .swiper-button-prev {
        color: #000;
    }

    .prod_details {
        margin-top: 100px;
    }

    @media (max-width:572px) {
        .product-main {
            margin-top: 50px;
        }

    }

    @media (max-width:700px) {
        .prod_details {
            margin-top: 50px !important;
        }
    }

    .swipper2{
            width: 100% !important;
        }

    @media (max-width: 430px) {
        .swipper2{
            width: 100% !important;
        }
        
        .shop-details-area{
            padding-top: 0px !important;
        }
        .detail-gallery {
            margin: 11px 10px !important;
        }

        .product-main {
            margin-top: auto !important;
        }

        .main-image {
            height: 250px !important;
        }

        .swiper-button-next:after,
        .swiper-rtl .swiper-button-prev:after {
            font-size: larger;
            font-weight: bolder;
        }

        .swiper-button-next,
        .swiper-button-prev {
            background: #9e2d50;
            color: white;
            position: absolute;
            top: 35%;
        }

        .swiper-button-prev:after,
        .swiper-rtl .swiper-button-next:after {
            font-size: larger;
            font-weight: bolder;
        }

        .prod_details {
            margin-top: 20px !important;
        }


    }
</style>

<!-- shop-details Area Start-->
<section>
    <div class="shop-details-area">
        <div class="container">
            <div class="row justify-content-center">
                <!-- <div class="col-md-6">
                    <div class="sticy-product">
                        <div class="product-thumbnail-wrapper">
                            <?php $product_image = json_decode($product_detail['product_image']) ?>
                            <img src="<?= base_url($product_image[0]); ?>" alt="Product img">
                        </div>
                    </div>
                </div> -->
                <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 product-main" style="overflow: hidden; margin-top: 100px; padding-right: 0px; padding-left:0px">
                    <div class="detail-gallery">
                        <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                        <!-- MAIN SLIDES -->
                        <div class="swiper-container product-image-slider">
                            <div class="swiper-wrapper">
                                <?php foreach ($product_image as $vl) { ?>
                                    <div class="swiper-slide swipper2">
                                        <figure class="border-radius-10">
                                            <img src="<?php echo base_url($vl); ?>" alt="product image" class="main-image" data-zoom-image="<?php echo base_url($vl); ?>" style="height: 500px;" />
                                        </figure>
                                    </div>
                                <?php } ?>
                            </div>
                            <!-- Add navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>

                        <!-- THUMBNAILS -->
                        <div class="swiper-container slider-nav-thumbnails" style="overflow: auto;">
                            <div class="swiper-wrapper">
                                <?php foreach ($product_image as $vl) { ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo base_url($vl); ?>" alt="product image" class="thumbnail-image" />
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <!-- End Gallery -->
                </div>

                <div class="col-md-6">
                    <div class="shop-item-details prod_details">
                        <nav>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url('website/index'); ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="<?= base_url('website/shop'); ?>">Shop</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Shop Details</li>
                            </ul>
                        </nav>
                        <h2 class="entry-title" style="margin-bottom: 0px; font-size:35px"><?= $product_detail['product_name']; ?></h2>
                        <p style="font-size: 14px;"><?= $product_detail['prod_label']; ?></p>
                        <?php if (!empty($product_detail['video_path']) && $product_detail['video_path'] != null) {
                        ?>
                            <!-- <div>
                                <div class="col-lg-12">
                                    <i class="fas fa-weight-hanging"></i> &nbsp;&nbsp;<?php echo $product_detail['quant_weight']; ?> gram
                                    <a href="<?php echo base_url($product_detail['video_path']); ?>" style="margin-bottom: 10px; color:red; font-weight:bolder;" target="_blank"><i class="fas fa-video"></i> <?php echo $product_detail['video_label']; ?></a>
                                </div>
                            </div> -->
                        <?php
                        } ?>

                        <!-- <div class="row">
                            <div class="col-lg-6 order-lg-last align-self-center">
                                <div class="rating text-lg-end">
                                    <?= $product_detail['rating']; ?>
                                    <span class="rating-inner">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $product_detail['rating']) {
                                                echo "<i class='ri-star-fill'></i>";
                                            } else {
                                                echo "<i class='ri-star-half-line pe-0'></i>";
                                            }
                                        }
                                        ?>
                                    </span>
                                    (<?= $totolrating; ?>)
                                </div>
                            </div>
                            <div class="col-lg-6 align-self-center">
                                <h4 class="price">₹ <?= $product_detail['price']; ?></h4>
                            </div>
                        </div> -->


                        <div style="display: flex;">
                            <?php if (!empty($product_detail['quant_weight'] && $product_detail['quant_weight'] != null)) {
                            ?>
                                <div style="display: flex; width: -webkit-fill-available; align-items:center;font-weight:bolder;justify-content: center; padding: 10px; background: #dfcdd3; font-size: small; border-right: 1px solid white;">
                                    <i class="fas fa-weight-hanging"></i> &nbsp;&nbsp;<?php echo $product_detail['quant_weight']; ?> gram
                                </div>
                            <?php
                            } ?>

                            <?php if (!empty($product_detail['quant_piece'] && $product_detail['quant_piece'] != null)) {
                            ?>

                                <div style="display: flex; width: -webkit-fill-available; align-items:center; font-weight:bolder; justify-content: center; padding: 10px; background: #dfcdd3; font-size: small; border-right: 1px solid white;">
                                    <i class="fas fa-puzzle-piece"></i> &nbsp;&nbsp;<?php echo $product_detail['quant_piece']; ?> piece
                                </div>
                            <?php
                            } ?>

                            <?php if (!empty($product_detail['serve_quant'] && $product_detail['serve_quant'] != null)) {
                            ?>

                                <div style="display: flex; width: -webkit-fill-available; align-items:center; font-weight:bolder; justify-content: center; padding: 10px; background: #dfcdd3; font-size: small; border-right: 1px solid white;">
                                    <i class="fas fa-puzzle-piece"></i> &nbsp;&nbsp;<?php echo $product_detail['serve_quant']; ?> Serves
                                </div>
                            <?php
                            } ?>
                        </div>



                        <!-- <div class="row">
                            <div class="col-lg-6 order-lg-last align-self-center">
                                <div class="rating text-lg-end">
                                    <?= $product_detail['rating']; ?>
                                    <span class="rating-inner">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $product_detail['rating']) {
                                                echo "<i class='ri-star-fill'></i>";
                                            } else {
                                                echo "<i class='ri-star-half-line pe-0'></i>";
                                            }
                                        }
                                        ?>
                                    </span>
                                    (<?= $totolrating; ?>)
                                </div>
                            </div>
                            <div class="col-lg-6 align-self-center">
                                <h4 class="price">₹ <?= $product_detail['price']; ?></h4>
                            </div>
                        </div> -->
                        <?php
                        $description = trim($product_detail['desp']); // CKEditor content (HTML)

                        // Load CKEditor HTML into DOMDocument
                        $dom = new DOMDocument();
                        libxml_use_internal_errors(true); // Suppress parsing errors for CKEditor HTML
                        $dom->loadHTML(mb_convert_encoding($description, 'HTML-ENTITIES', 'UTF-8'));
                        libxml_clear_errors();

                        // Find all <p> tags in CKEditor content
                        $paragraphs = $dom->getElementsByTagName('p');
                        $first_paragraph = ($paragraphs->length > 0) ? $paragraphs->item(0)->nodeValue : '';

                        // Ensure full CKEditor content is correctly encoded for rendering
                        $full_description = $dom->saveHTML($dom->documentElement); // Preserves CKEditor formatting
                        ?>
                        <style>
                            .product_desp p {
                                margin: 0px;
                                line-height: 23px;
                                font-size: small;
                                text-align: justify;
                                word-break: break-word;
                            }
                        </style>
                        <div class="product_desp">

                            <!-- Short Description: Displays Only First Paragraph -->
                            <p class="mt-4" id="shortDesp">
                                <?= htmlspecialchars_decode($first_paragraph); ?>
                                <span id="dots">...</span>
                                <a href="javascript:void(0);" id="readMore" onclick="toggleDescription()" style="font-weight: bolder;">Read More</a>
                            </p>

                            <!-- Full Description: Displays Entire CKEditor Content (Initially Hidden) -->
                            <p class="mt-4" id="fullDesp" style="display: none;">
                                <!-- Full CKEditor content -->
                                <a href="javascript:void(0);" id="readLess" onclick="toggleDescription()" style="font-weight: bolder;">Read Less</a>
                            </p>
                        </div>

                        <script>
                            function toggleDescription() {
                                let shortDesp = document.getElementById("shortDesp");
                                let fullDesp = document.getElementById("fullDesp");
                                let desc = `<?php echo $full_description; ?>`;
                                // console.log(desc);
                                if (shortDesp.style.display === "none") {
                                    shortDesp.style.display = "block";
                                    fullDesp.innerHTML = '';
                                    fullDesp.style.display = "none";
                                } else {
                                    shortDesp.style.display = "none";
                                    fullDesp.innerHTML = desc + '<a href="javascript:void(0);" id="readLess" onclick="toggleDescription()" style="font-weight: bolder;">Read Less</a>';
                                    fullDesp.style.display = "block";
                                }
                            }
                        </script>
                        <br>
                        <div style="display: flex; justify-content:space-between; align-items: center;">
                            <div>
                                <h5><?php echo "₹ " . $product_detail['price'];  ?></h5>
                                <h6>MRP: <strike style="color: red;"><?php echo "₹ " . $product_detail['rate'];  ?></strike> <span style="color:green; font-size:13px; padding:0px 12px"><?php echo intval((($product_detail['rate'] - $product_detail['price']) / $product_detail['rate']) * 100); ?>% Off</span></h6>
                            </div>

                            <div style="display: flex; height: fit-content;">
                                <button type="button" class="qty-btn minus" onclick="changeQty(-1)" style="border-top-left-radius: 5px; border-bottom-left-radius:5px;">−</button>
                                <?php if (isset($_SESSION['userdetails'])) { 
                                    // print_r($_SESSION['userdetails']['id']); die;
                                    $avail_prod2 =1;
                                    $avail_prod = $this->db->get_where('cart',array('cust_id'=>$_SESSION['userdetails']['id'], 'status'=>1, 'pid'=>$product_detail['id']));
                                    // if($avail_prod->)
                                    if($avail_prod->num_rows()>0){
                                        $avail_prod2 = $avail_prod->result_array();
                                        // print_r($avail_prod2);
                                        $avail_prod2 = $avail_prod2[0]['qty'];
                                    }
                                    ?>
                                    <input type="number" class="qty-input" step="1" min="1" name="qty" max="10000" value="<?php echo $avail_prod2; ?>" id="quantity2">
                                    <!-- <input type="number" class="qty-input" step="1" min="1" max="10000" name="qty" value="1" id="quantity2"> -->
                                    <?php } else{
                                        ?> 
                                         <input type="number" class="qty-input" step="1" min="1" max="10000" name="qty" value="1" id="quantity2">
                                        <?php
                                    } ?>
                               
                                <button type="button" class="qty-btn plus" onclick="changeQty(1)" style="border-top-right-radius: 5px; border-bottom-right-radius:5px;">+</button>
                            </div>
                        </div>

                        <!-- <form method="post" action="<?= base_url('website/AddToCart'); ?>">
                            <div class="row">
                                <?php if (isset($addonprods) && is_array($addonprods) && !empty($addonprods)) { ?>
                                    <?php foreach ($addonprods as $addonprod) { ?>
                                        <div class="row mt-2">
                                            <div class="col-md-3 col-3">
                                                <img src="<?= base_url($addonprod['path']); ?>" style="max-height: 45px; max-width: 45px;">
                                            </div>
                                            <div class="col-md-5 col-5">
                                                <?php echo $addonprod['product_name']; ?>
                                            </div>
                                            <div class="col-md-2 col-2">
                                                <?php echo $addonprod['price']; ?>
                                            </div>
                                            <div class="col-md-2 col-2">
                                                <input type="checkbox" name="addoncheck[]" value="<?php echo $addonprod['id']; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } else { ?>
                                    <p>No addon products available.</p>
                                <?php } ?>
                                <div class="quantity buttons_added">
                                    <input type="hidden" name="id" value="<?= $product_detail['id']; ?>">
                                    <input type="hidden" name="id" value="<?= $product_detail['id']; ?>">
                                    <input type="button" value="-" class="minus">
                                    <input type="number" class="input-text qty text" step="1" min="1" max="10000" name="qty" value="1">
                                    <input type="button" value="+" class="plus">
                                </div>

                                <button type="submit" class="btn btn-secondary">ADD TO CART</button>
                        </form> -->
                        <ul class="cat" style="margin:auto; display:flex; justify-content:space-between">
                            <!-- <li>Food Type : <?= $product_detail['food_type']; ?></li> -->
                            <li><span style="font-weight: bolder;">Delivery Charge :</span> <?= $product_detail['delivery_charge']; ?></li>
                            <li><span style="font-weight: bolder;"> Code : </span> <?= $product_detail['pcode']; ?></li>

                        </ul>
                        <hr>

                        <div style="display: flex; justify-content:space-between; align-items:center;">
                            <div>
                                <?php if (!empty($product_detail['video_path']) && $product_detail['video_path'] != null) {
                                ?>
                                    <div>
                                        <div class="col-lg-12">
                                            <a href="<?php echo base_url($product_detail['video_path']); ?>" style="margin-bottom: 10px; font-size:15px; color:red; font-weight:bolder;" target="_blank"><i class="fas fa-video"></i> <?php echo $product_detail['video_label']; ?></a>
                                        </div>
                                    </div>
                                <?php
                                } ?>
                            </div>
                            <div>
                                <span style="background-color: #fc913a; padding: 5px 9px; border-radius: 50%; font-size: x-small; color: white;"><i class="fas fa-bolt"></i></span> <span style="font-weight: 300; font-size:14px">Today in <?php echo $product_detail['preparation_time'] ?> min</span>
                            </div>
                        </div>
                        <style>
                            /* Form Styling */
                            .add-to-cart-form {
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                padding: 10px;
                            }

                            /* Flex Container for Single Line Layout */
                            .cart-container {
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                background: #f8f8f8;
                                padding: 8px;
                                border-radius: 8px;
                                width: 100%;
                            }

                            /* Quantity Buttons */
                            .qty-btn {
                                background: #ef3f57;
                                color: white;
                                border: none;
                                font-size: 16px;
                                padding: 5px 12px;
                                cursor: pointer;
                                /* border-radius: 5px; */
                                transition: 0.3s;
                            }

                            .qty-btn:hover {
                                background: #c53040;
                            }

                            /* Quantity Input */
                            .qty-input {
                                width: 50px;
                                text-align: center;
                                font-size: 16px;
                                border: none;
                                outline: none;
                                background: #9f3555;
                                color: white;
                                font-weight: bolder;
                            }

                            /* Add to Cart Button */
                            .add-to-cart-btn {
                                border-radius: 10px;
                                background: #ef3f57;
                                color: white;
                                padding: 10px;
                                font-size: 16px;
                                font-weight: bold;
                                border: none;
                                cursor: pointer;
                                transition: 0.3s;
                            }

                            .add-to-cart-btn:hover {
                                background: #c53040;
                            }
                        </style>

                        <div class="col-md-12">
                            <form method="post" action="<?= base_url('website/AddToCart'); ?>" class="add-to-cart-form">
                                <input type="hidden" name="id" value="<?= $product_detail['id']; ?>">

                                <div class="cart-container">
                                    <!-- Quantity Selector -->
                                    <div style="display: flex;">
                                        <!-- <button type="button" class="qty-btn minus" onclick="changeQty(-1)" style="border-top-left-radius: 5px; border-bottom-left-radius:5px;">−</button> -->
                                        <input type="hidden" class="qty-input" step="1" min="1" max="10000" name="qty" value="1" id="quantity">
                                        <!-- <button type="button" class="qty-btn plus" onclick="changeQty(1)" style="border-top-right-radius: 5px; border-bottom-right-radius:5px;">+</button> -->
                                    </div>

                                    <!-- Add to Cart Button -->
                                    <button type="submit" class="add-to-cart-btn" style="width: -webkit-fill-available;">ADD TO CART</button>
                                </div>
                            </form>

                            <script>
                                // $('#quantity').change(function(){
                                //     let quant = $(this).val();
                                //     console.log(quant);
                                // })
                            </script>

                            <script>
                                function changeQty(change) {
                                    // console.log(change);
                                    let qtyInput = document.getElementById("quantity2");
                                    let newValue = parseInt(qtyInput.value) + change;
                                    console.log
                                    if (newValue >= 1 && newValue <= 10000) {
                                        qtyInput.value = newValue;
                                        document.getElementById('quantity').value = qtyInput.value;
                                    }
                                }
                            </script>


                        </div>
                        <div class="shop-tabs">
                            <!-- <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Description</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Reviews (1) </button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                    <p class="mb-4"> <?= $product_detail['desp']; ?> </p>
                                </div>


                                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">

                                    <div class="comment-area">
                                        <?php $i = 0;
                                        foreach ($allrating as $rating) {
                                            if ($i < 2) {
                                        ?>
                                                <div class="media">
                                                    <div class="media-left">
                                                        <img src="<?= base_url($product_detail['path']); ?>" alt="img" style="height: 100px;width: 100px;">
                                                    </div>
                                                    <div class="media-body">
                                                        <h6> <?= $rating['name']; ?> </h6>
                                                        <span><?= date("l jS \of F Y h:i A", strtotime($rating['created_at']));  ?></span>
                                                        <p> <?= $rating['comment']; ?> </p>

                                                        <?= $rating['rate']; ?>
                                                        <span class="rating-inner">
                                                            <?php
                                                            for ($j = 1; $j <= 5; $j++) {
                                                                if ($j <= $rating['rate']) {
                                                                    echo "<i class='ri-star-fill'></i>";
                                                                } else {
                                                                    echo "<i class='ri-star-half-line pe-0'></i>";
                                                                }
                                                            }
                                                            ?>
                                                        </span>
                                                    </div>
                                                </div>
                                        <?php  }
                                            $i++;
                                        }  ?>
                                        <div class="ratingall">
                                            <button type="button" class="" style="border: transparent;" data-bs-toggle="modal" data-bs-target="#exampleModal12s"> View all </button>
                                        </div>
                                    </div>

                                    > -->

                            <!--  <form class="default-form-wrap style-2">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="single-input-wrap"> 
                                                    <input type="hidden" name="product_id" value="<?= $product_detail['id']; ?>">
                                                    <input type="hidden" name="cuserid" value="1" >
                                                    <input type="hidden" name="status" value="1" >
                                                    <input type="text" name="name" class="form-control" placeholder="Your Name" >
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="single-input-wrap">
                                                

                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="single-textarea-wrap">
                                                    <textarea rows="4" name="comment" placeholder="Review..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-base">Submit</button>
                                    </form> -->




                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    <!-- shop-details Area End -->
</section>

<style>
    .tab {
        overflow: hidden;
        border: 1px solid #ccc;
        background-color: #f1f1f1;
    }

    /* Style the buttons that are used to open the tab content */
    .tab button {
        background-color: inherit;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
    }

    /* Change background color of buttons on hover */
    .tab button:hover {
        background-color: #ddd;
    }

    /* Create an active/current tablink class */
    .tab button.active {
        background-color: #ccc;
    }

    /* Style the tab content */
    .tabcontent {
        display: none;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-top: none;
    }

    @media (max-width:430px) {
        .moredes {
            display: block !important;
        }

        .moredes div {
            width: 100% !important;
        }

        .moredes img {
            width: 100%;
        }
    }
</style>

<?php if (!empty($product_detail['moretitle'])) {
?>
    <section class="container">
        <?php $moreTitle = json_decode($product_detail['moretitle']);
        $moreimage = json_decode(json_decode($product_detail['moreimage']));
        $moredescription = json_decode($product_detail['moredescription']);
        // echo PRE;
        // print_r($moreimage);
        ?>
        <div class="tab" style="display: flex; justify-content: center;">
            <!-- <button class="tablinks" onclick="openCity(event, 'London')">London</button>
  <button class="tablinks" onclick="openCity(event, 'Paris')">Paris</button>
  <button class="tablinks" onclick="openCity(event, 'Tokyo')">Tokyo</button> -->
            <?php foreach ($moreTitle as $key => $title) {
            ?>
                <button class="tablinks <?php if ($key == 0) {
                                            echo "active";
                                        } ?>" onclick="openCity(event, '<?php echo $key ?>')"><?php echo $title ?></button>
            <?php
            } ?>
        </div>

        <?php
        foreach ($moredescription as $key => $desc) {
        ?>
            <div id="<?php echo $key; ?>" class="tabcontent" <?php if ($key == 0) {
                                                                    echo "style='display:block'";
                                                                } ?>>
                <div class="moredes" style="display: flex;">
                    <div style="width: 50%;"><img src="<?php echo base_url($moreimage[$key]); ?>" style="width:90%; height:100%"></div>
                    <div style="padding: 10px 20px; width:50%">
                        <p><?php echo $desc; ?></p>
                    </div>
                </div>

            </div>
        <?php } ?>

        <!-- Tab content -->
        <!-- <div id="London" class="tabcontent">
  <h3>London</h3>
  <p>London is the capital city of England.</p>
</div>

<div id="Paris" class="tabcontent">
  <h3>Paris</h3>
  <p>Paris is the capital of France.</p>
</div>

<div id="Tokyo" class="tabcontent">
  <h3>Tokyo</h3>
  <p>Tokyo is the capital of Japan.</p>
</div> -->
    </section>
<?php
} ?>

<script>
    function openCity(evt, cityName) {
        // Declare all variables
        var i, tabcontent, tablinks;

        // Get all elements with class="tabcontent" and hide them
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }

        // Get all elements with class="tablinks" and remove the class "active"
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }

        // Show the current tab, and add an "active" class to the button that opened the tab
        document.getElementById(cityName).style.display = "block";
        evt.currentTarget.className += " active";
    }
</script>


<style>
    .product-card {
        border: 1px solid #f1f1f1;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        background-color: #fff;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        height: 200px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
    }

    .fav-btn {
        background: rgba(255, 255, 255, 0.9);
        padding: 5px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .fav-btn:hover {
        background: #e74c3c;
        color: #fff;
    }

    .product-name {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .rating .ri-star-fill {
        color: #ffc107;
    }

    .rating .far {
        color: #ddd;
    }

    .price {
        font-size: 1.2rem;
        font-weight: 700;
    }

    .section-header h2 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .section-header p {
        font-size: 1rem;
        color: #777;
    }
</style>
<style>
    .row-contant::-webkit-scrollbar {
        height: 4px;
        /* Customize scrollbar height */
    }

    .row-contant::-webkit-scrollbar-thumb {
        background-color: #f33d5a;
        /* Customize scrollbar color */
        border-radius: 4px;
    }

    .row-contant::-webkit-scrollbar-track {
        background-color: #f1f1f1;
    }
</style>
<section>
    <div class="shop-details-area">
        <?php $products = $this->db->get_where('product', array('lowcat_id' => $product_detail['lowcat_id'], 'id<>' => $product_detail['id'], 'status' => 1))->result_array(); ?>
        <?php if (!empty($products)) { ?>
            <div class="container">
                <div class="section-header mb-2">
                    <h2 class="font-weight-bold">Similar Products</h2>
                    <p class="text-muted">Explore products related to your interest</p>
                </div>
                <div class="row-contant" id="food_list" style="display: flex; gap: 20px; overflow: auto; margin-bottom: 30px;
">
                    <?php
                    foreach ($products as $product) {
                        $prod_id = $product['id'];
                        $allrating = $this->db->get_where('rating', array('product_id' => $prod_id))->result_array();
                        $totolrating = count($allrating);
                        $product_img = json_decode($product['product_image']);
                    ?>
                        <div class="col-md-4 col-sm-6 mb-4" style="width: fit-content; box-shadow: none !important;">
                            <div class="card product-card h-100" style="width: 250px;" onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'">
                                <?php if ($product['publish_status'] == 0) {
                                ?>
                                    <div style="width:250px;height:100%; position:absolute; z-index:90; background:#3f3e3ead; display: flex; justify-content: center; align-items: center; padding-top: 0px; color: #fff; font-size: x-large; font-weight: 900; letter-spacing: 5px;"><span>Out Of Stock</span></div>
                                <?php
                                } ?>

                                <div class="card-img-top position-relative">
                                    <img src="<?= base_url($product_img[0]); ?>" class="product-image img-fluid border-radius-10" alt="Product Image" style="width:100%">
                                    <!-- <a class="fav-btn position-absolute top-0 end-0 m-2 text-danger">
                                        <i class="ri-heart-line"></i>
                                    </a> -->
                                </div>
                                <div class="card-body">
                                <h5 style="margin-bottom: 0px; line-height: 20px;"><a href="<?= base_url('website/singleProduct/' . $product['id']); ?>" style="font-size: 17px;">
                                                <?= $product['product_name']; ?> </a></h5>
                                        <p style="font-size: 13px;margin-bottom: -5px;"><?php echo $product['prod_label'] ?></p>
                                        <p style="font-size: 13px;"><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>
                                        <h6 class="price" style="font-size:15px">₹ <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo round((($product['rate'] - $product['price']) / $product['rate']) * 100); ?>% )</span>                                        </h6>

                                        <div style="display: flex; justify-content:space-between; align-items:center; margin-bottom:20px">
                                            <div style="display: flex; align-items:center">
                                                <span style="background: #ffc107; display: flex; width: 21px; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px;">Today in 90 min</span>
                                            </div>
                                            <div>
                                                <button type="button" class="btn-sm btn-danger" style="width: 89px;">Add +</button>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>
        <?php } ?>
    </div>
</section>


<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal fade" id="exampleModal12s" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="comment-area m-3">
                <?php $i = 0;
                foreach ($allrating as $rating) {
                ?>
                    <div class="media">
                        <div class="media-left">
                            <img src="<?= base_url($product_detail['path']); ?>" alt="img" style="height: 100px;width: 100px;">
                        </div>
                        <div class="media-body">
                            <h6> <?= $rating['name']; ?> </h6>
                            <span><?= date("l jS \of F Y h:i A", strtotime($rating['created_at']));  ?></span>
                            <p> <?= $rating['comment']; ?> </p>

                            <?= $rating['rate']; ?>
                            <span class="rating-inner">
                                <?php
                                for ($j = 1; $j <= 5; $j++) {
                                    if ($j <= $rating['rate']) {
                                        echo "<i class='ri-star-fill'></i>";
                                    } else {
                                        echo "<i class='ri-star-half-line pe-0'></i>";
                                    }
                                }
                                ?>
                            </span>

                        </div>
                    </div>
                <?php   }   ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize Swiper for main images
        var mainSwiper = new Swiper('.product-image-slider', {
            loop: true,
            spaceBetween: 10,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            thumbs: {
                swiper: {
                    el: '.slider-nav-thumbnails',
                    slidesPerView: 4,
                    spaceBetween: 10,
                    freeMode: true,
                    watchSlidesVisibility: true,
                    watchSlidesProgress: true,
                },
            },
        });

        // Initialize Elevate Zoom for magnification
        $('.main-image').elevateZoom({
            zoomType: "lens",
            lensShape: "round",
            lensSize: 200,
            scrollZoom: true
        });
    });
</script>