    <!DOCTYPE html>
    <html class="no-js" lang="en">

    <head>
        <meta charset="utf-8" />
        <title>SinfoKart E-commerce</title>
        <?php include 'toplink.php' ?>
        <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/slider-range.css') ?>" />
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                <?php if (isset($this->session->web_msg)) { ?>
                    swal('SinfoKart!', '<?php echo $this->session->web_msg; ?>', 'success');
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
                        <a href="<?php echo base_url('website/index') ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                        <span> <?php echo $current_cat['name']; ?></span>
                    </div>
                </div>
            </div>
            <div class="container mb-30">
                <div class="row">
                    <div class="col-xl-11 col-lg-12 m-auto">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="product-detail accordion-detail">
                                    <div class="row mb-50 mt-30">
                                        <div class="col-md-4 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                                            <div class="detail-gallery">
                                                <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                                <!-- MAIN SLIDES -->
                                                <div style="overflow: hidden; border-radius:10px">
                                                    <div>
                                                        <figure class="border-radius-10">
                                                            <img id="main-product-image" class="default-img" src="<?php
                                                                                                                    $image = array();
                                                                                                                    if (!empty($singleproductdata['path'])) {
                                                                                                                        $image = json_decode($singleproductdata['path']);
                                                                                                                    } else {
                                                                                                                        $image[0] = "";
                                                                                                                    }
                                                                                                                    echo api_url($image[0]); ?>" alt="product image" style="width: auto; max-width: 100%; height: auto; cursor: zoom-in; border-radius:10px" />
                                                        </figure>
                                                    </div>
                                                </div>
                                                <div class="product-thumbnails mt-20">
                                                    <div class="row">
                                                        <?php
                                                        if (!empty($singleproductdata['path'])) {
                                                            $images = json_decode($singleproductdata['path']);
                                                            foreach ($images as $img) {
                                                                echo '<div class="col-3">
                                                                        <img class="thumbnail-img border-radius-10" src="' . api_url($img) . '" alt="product thumbnail" style="cursor: pointer; width: 100%;"/>
                                                                      </div>';
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        const thumbnails = document.querySelectorAll('.thumbnail-img');
                                                        const mainImage = document.getElementById('main-product-image');

                                                        thumbnails.forEach(thumbnail => {
                                                            thumbnail.addEventListener('mouseover', function() {
                                                                mainImage.src = this.src;
                                                                mainImage.style.transform = 'scale(1)'; // Reset zoom when switching images
                                                                mainImage.style.transformOrigin = 'center center';
                                                            });
                                                        });

                                                        mainImage.addEventListener('mousemove', function(e) {
                                                            const zoomFactor = 2;
                                                            const rect = this.getBoundingClientRect();
                                                            const x = ((e.clientX - rect.left) / rect.width) * 100;
                                                            const y = ((e.clientY - rect.top) / rect.height) * 100;

                                                            this.style.transformOrigin = `${x}% ${y}%`;
                                                            this.style.transform = `scale(${zoomFactor})`;
                                                        });

                                                        mainImage.addEventListener('mouseleave', function() {
                                                            this.style.transform = 'scale(1)';
                                                            this.style.transformOrigin = 'center center';
                                                        });
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        <div class="col-md-7 col-sm-12 col-xs-12">
                                            <div class="detail-info pr-30 pl-30">
                                                <?php // print_r($singleproductdata); die; 
                                                ?>
                                                <!-- <span class="stock-status out-stock"> Sale Off </span> -->
                                                <h3 class="title-detail"><?php if (!empty($singleproductdata['product_name'])) {
                                                                                echo $singleproductdata['product_name'];
                                                                            } else {
                                                                                echo "Mango";
                                                                            }; ?></h3>
                                                <div class="product-detail-rating">
                                                    <div class="product-rate-cover text-end">
                                                        <div class="product-rate d-inline-block">
                                                            <div class="product-rating" style="width: 90%"></div>
                                                        </div>
                                                        <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                                    </div>
                                                </div>

                                                <div>
                                                    <i class="fas fa-minus-circle"></i>
                                                </div>
                                                <div class="clearfix product-price-cover">
                                                    <div class="product-price primary-color float-left">
                                                        <span class="current-price text-brand">₹ <span id="current-price"><?php echo !empty($singleproductdata['rate']) ? $singleproductdata['rate'] : "0"; ?></span></span>
                                                        <span>
                                                            <span class="save-price font-md color3 ml-15" id="discount"><?php echo !empty($singleproductdata['gst']) ? $singleproductdata['gst'] : "0"; ?>% Off</span>
                                                            <span class="old-price font-md ml-15"> <span id="old-price"><?php echo !empty($singleproductdata['rate']) ? $singleproductdata['rate'] + ($singleproductdata['rate'] * 12 / 100) : "0"; ?></span></span>
                                                        </span>
                                                    </div>
                                                </div>

                                                <?php
                                                $product = $this->db->get_where('product', array('pcode' => $singleproductdata['pcode']))->result_array();
                                                if (is_array($product)) :
                                                ?>
                                                    <div class="d-flex flex-wrap mt-3">
                                                        <?php foreach ($product as $prod) : ?>
                                                            <?php
                                                            if ($prod['id'] != $singleproductdata['id']) :
                                                                $path = json_decode($prod['path'])[0];
                                                                $colorCode = $prod['color_code'];
                                                                $colorTag = $prod['color_tag'];
                                                                $url = base_url('/website/shopproductgrocery?product_id='.$prod['id'].'&category='.$prod['cat_id'].'&subcategory='.$prod['subcat_id']); // replace with your actual product URL
                                                            ?>
                                                                <div class="mr-3 mb-3 text-center" style="width: 80px;">
                                                                    <a href="<?= $url ?>" style="text-decoration: none;">
                                                                        <div class="position-relative" style="width: 70px; height: 70px;">
                                                                            <img src="<?= api_url($path) ?>" alt="<?= htmlspecialchars($colorTag) ?>" class="img-fluid border rounded" style="width: 100%; height: 100%; object-fit: cover;">
                                                                            <div class="rounded-circle border position-absolute" style="width: 16px; height: 16px; background-color: <?= $colorCode ?>; bottom: 5px; right: 5px; border: 1px solid #fff;" title="<?= htmlspecialchars($colorTag) ?>"></div>
                                                                        </div>
                                                                        <?php if (!empty($colorTag)) : ?>
                                                                            <small class="d-block mt-1 text-muted"><?= htmlspecialchars($colorTag) ?></small>
                                                                        <?php endif; ?>
                                                                    </a>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="attr-detail attr-size mb-30">
                                                    <div class="size-buttons" style="display: flex; gap:10px">
                                                        <?php
                                                        if (!empty($singleproductdata['attr_value'])) {
                                                            $sizes = json_decode($singleproductdata['attr_value'], true)[0][0];
                                                            $product_details = $this->db->get_where('product_detail', array('prod_id' => $singleproductdata['id'],))->result_array();
                                                            // print_r($product_details); die;



                                                            if (is_array($sizes) && isset($sizes[0])) {
                                                                foreach ($sizes as $key => $size) {
                                                                    $attr = $this->db->get_where('attributevalue', array('id' => $size, 'status' => 1))->row_array();
                                                                    $rate = !empty($attr['rate']) ? $attr['rate'] : $product_details[$key]['attr_price'];
                                                                    $price = !empty($attr['rate']) ? $attr['rate'] : $product_details[$key]['attr_offerprice'];
                                                                    $attr_id = json_decode($singleproductdata['attr_id'])[0];
                                                                    $isSelected = $key === 0 ? 'background:#5a3d0b; color: white;' : 'background:#9b7323; color: white;';
                                                                    echo '<button type="button" class="btn btn-sm btn-outline-primary size-btn" data-rate="' . htmlspecialchars($rate) . '" attr_value_name="' . htmlspecialchars($attr['name']) . '" attr_value_id="' . htmlspecialchars($attr['id']) . '" attr_id="' . htmlspecialchars($attr_id) . '" shop_id="' . htmlspecialchars($product_details[$key]['shop_id']) . '" data-price="' . htmlspecialchars($price) . '" style="' . $isSelected . '">' . htmlspecialchars($attr['name']) . '</button>';
                                                                }
                                                            }
                                                        }
                                                        if($avail_status == 0){
                                                            ?><p style="color:red;font-weight:900;">Out Of Stock</p><?php
                                                        }
                                                        ?>
                                                    </div>
                                                    
                                                </div>

                                                <div class="short-desc mb-30"></div>


                                                <p class="font-lg"><?php if (!empty($singleproductdata['desp'])) {
                                                                        echo  $singleproductdata['desp'];
                                                                    } else {
                                                                        echo "bursting with tropical flavor, golden-yellow flesh, and a delightful aroma, perfect for a summer treat";
                                                                    } ?></p>
                                            </div>
                                            <!-- <div class="attr-detail attr-size mb-30">
                                                    <strong class="mr-10">Size / Weight: </strong>
                                                    <ul class="list-filter size-filter font-small">
                                                        <li><a href="#">50g</a></li>
                                                        <li class="active"><a href="#">60g</a></li>
                                                        <li><a href="#">80g</a></li>
                                                        <li><a href="#">100g</a></li>
                                                        <li><a href="#">150g</a></li>
                                                    </ul>
                                                </div> -->
                                            <div class="detail-extralink mb-50">
                                                <!-- <div class="detail-qty border radius">
                                                        <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                                        <input type="text" name="quantity" class="qty-val" value="1" min="1">
                                                        <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                                    </div> -->
                                                <div class="product-extra-link2" style="margin-top: 26px;;">
                                                    <form action="<?php echo base_url('website/productaddtocart'); ?>" method="POST">
                                                        <input type="hidden" name="pid" id="pid" value="<?php if (!empty($singleproductdata['id'])) {
                                                                                                            echo $singleproductdata['id'];
                                                                                                        } ?>">
                                                        <input type="hidden" name="qantity" value="1">
                                                        <input type="hidden" name="shop_id" id="shop_id2">
                                                        <input type="hidden" name="amount" id="purchase_amount" value="<?php if (!empty($singleproductdata['rate'])) {
                                                                                                                            echo $singleproductdata['rate'];
                                                                                                                        } ?>">

                                                        <!-- <input type="hidden" name="vendertype" value="GROCERY"> -->
                                                        <input type="hidden" name="category" value="<?php if (!empty($singleproductdata['cat_id'])) {
                                                                                                        echo $singleproductdata['cat_id'];
                                                                                                    } ?>">
                                                        <input type="hidden" name="sub_category" value="<?php if (!empty($singleproductdata['subcat_id'])) {
                                                                                                            echo $singleproductdata['subcat_id'];
                                                                                                        } ?>">

                                                        <input type="hidden" name="attr_value" id="attr_value2">

                                                        <!-- <input type="hidden" name="vendertype" value="GROCERY"> -->
                                                        <input type="hidden" name="attr_id" id="attr_id2">
                                                        <input type="hidden" name="attr_value_name" id="attr_value_name2">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <?php 
                                                                    if($avail_status == 0){
                                                                        ?> <button type="button" class="button button-add-to-cart" style="filter: blur(1px);" disable><i class="fi-rs-shopping-cart"></i>Add to cart</button><?php
                                                                    }else{
                                                                        ?> <button type="submit" class="button button-add-to-cart"><i class="fi-rs-shopping-cart"></i>Add to cart</button><?php
                                                                    }
                                                                ?>
                                                               
                                                            </div>
                                                            <div class="col-6">
                                                                <?php
                                                                      if($avail_status == 0){
                                                                          ?>  <button type="button" class="button w-100 hover-up" style="white-space:nowrap; background: #594d2d; color: white;filter: blur(1px);" disabled="disable"><i class="fi-rs-shopping-cart mr-5"></i>Buy Now</button>
                                                                          
                                                                          <?php
                                                                      }else{
                                                                          ?>
                                                                          <form action="hii">
                                                                                <button type="button" class="button w-100 hover-up button-buynow" style="white-space:nowrap; background: #594d2d; color: white;"><i class="fi-rs-shopping-cart mr-5"></i>Buy Now</button>
                                                                          </form>
                                                                          <?php
                                                                      }
                                                                
                                                                
                                                                ?>
                                                                
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <!-- <a aria-label="Add To Wishlist" class="action-btn hover-up" href="<php echo base_url("website/shopwishlist"); ?>"><i class="fi-rs-heart"></i></a>
                                                        <a aria-label="Compare" class="action-btn hover-up" href="<php echo base_url("website/shopcompare"); ?>"><i class="fi-rs-shuffle"></i></a> -->
                                                </div>
                                            </div>

                                        </div>
                                        <!-- Detail Info -->
                                    </div>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const sizeButtons = document.querySelectorAll('.size-btn');
                                            const currentPriceElement = document.getElementById('current-price');
                                            const oldPriceElement = document.getElementById('old-price');
                                            const discountElement = document.getElementById('discount');

                                            // Function to update price and discount
                                            function updatePrice(button) {
                                                const rate = parseFloat(button.getAttribute('data-rate'));
                                                const price = parseFloat(button.getAttribute('data-price'));
                                                const attr_value = button.getAttribute('attr_value_id');
                                                const attr_id = button.getAttribute('attr_id');
                                                const attr_value_name = button.getAttribute('attr_value_name');
                                                const shop_id = button.getAttribute('shop_id');
                                                oldPriceElement.textContent = rate.toFixed(2);
                                                currentPriceElement.textContent = price.toFixed(2);
                                                const discountAmount = (((rate - price) / rate) * 100).toFixed(2);
                                                // oldPriceElement.textContent = (rate + (rate * gst / 100)).toFixed(2);
                                                discountElement.textContent = `${discountAmount}% Off`;
                                                $('#purchase_amount').val(price.toFixed(2));
                                                $('#attr_value2').val(attr_value);
                                                $('#attr_id2').val(attr_id);
                                                $('#attr_value_name2').val(attr_value_name);
                                                $('#shop_id2').val(shop_id);
                                            }

                                            // Set default selection (first button)
                                            if (sizeButtons.length > 0) {
                                                updatePrice(sizeButtons[0]);
                                            }

                                            sizeButtons.forEach(button => {
                                                button.addEventListener('click', function() {
                                                    // Reset all buttons to default style
                                                    sizeButtons.forEach(btn => btn.style.background = '#9b7323');
                                                    sizeButtons.forEach(btn => btn.style.color = 'white');

                                                    // Highlight the selected button
                                                    this.style.background = '#5a3d0b';
                                                    this.style.color = 'white';

                                                    // Update price and discount
                                                    updatePrice(this);
                                                });
                                            });
                                        });
                                    </script>
                                    <!-- <div class="product-info">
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
                                                    <p> Are you looking to add a grocery product review feature to a SinfoKart e-commerce website? If so, could you provide more details about what you want to include in this feature? For example, do you need help with the front-end design, back-end implementation, or both? And are there any specific requirements, like star ratings, user comments, or filtering reviews by different criteria?</p>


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
                                            </div> -->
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
                                                                                    Are you looking to add a grocery product review feature to a SinfoKart e-commerce website? If so, could you provide more details about what you want to include in this feature? For example, do you need help with the front-end design, back-end implementation, or both? And are there any specific requirements, like star ratings, user comments, or filtering reviews by different criteria? <a href="#" class="reply">Reply</a></p>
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
                                    <!-- </div>
                                    </div>
                                </div> -->
                                    <?php if (!empty($productsubcategory)) { ?>
                                        <div class="row mt-60">
                                            <div class="col-12">
                                                <h2 class="section-title style-1 mb-30">Category</h2>
                                            </div>
                                            <div class="col-12">
                                                <div class="row related-products">

                                                    <?php $i = 0;

                                                    foreach ($productsubcategory as $values) {

                                                        $i++; ?>
                                                        <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                                            <div class="product-cart-wrap hover-up">
                                                                <div class="product-img-action-wrap">
                                                                    <div class="product-img product-img-zoom">
                                                                        <?php
                                                                        $imageSrc = json_decode($values['path']);

                                                                        ?>
                                                                        <a href="<?php echo base_url('website/shopproductgrocery?product_id=' . $values['id'] . '&category=' . $values['cat_id'] . '&subcategory=' . $values['subcat_id']) ?>" tabindex="0">

                                                                            <img class="default-img" src="<?php echo api_url($imageSrc[0]); ?>" alt="" />

                                                                        </a>
                                                                    </div>
                                                                    <div class="product-badges product-badges-position product-badges-mrg">
                                                                        <span class="hot" style="background-color:#14d114;"><?php echo $values['catname'] ?></span>
                                                                    </div>


                                                                </div>
                                                                <div class="product-content-wrap">
                                                                    <h2><a href="<?php echo base_url('website/shopproductgrocery?product_id=' . $values['id'] . '&category=' . $values['cat_id'] . '&subcategory=' . $values['subcat_id']) ?>" tabindex="0"><?php echo $values['category']; ?></a></h2>
                                                                    <p><?php echo $values['brandName']; ?></p>
                                                                    <h2 class="product-title">
                                                                        <a href="<?php echo base_url('website/shopproductgrocery?product_id=' . $values['id'] . '&category=' . $values['cat_id'] . '&subcategory=' . $values['subcat_id']) ?>">
                                                                            <?php echo $values['product_name']; ?>
                                                                        </a>
                                                                    </h2>

                                                                    <div class="rating-result" title="90%">
                                                                        <span> </span>
                                                                    </div>
                                                                    <div class="product-price">
                                                                        <?php $product_details = $this->db->get_where('product_detail', array('prod_id' => $values['id'], 'status' => 1))->row_array();

                                                                        ?>
                                                                        <span>₹ <?php echo $product_details['attr_offerprice'] ?></span>
                                                                        <span class="old-price">

                                                                            ₹ <?php echo $product_details['attr_price'] ?></span>
                                                                    </div>
                                                                </div>
                                                            </div><br>
                                                        </div>
                                                    <?php }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <!------------------------------------------------------------ CATEGORY LIST START  ---------------------------------------------------------------------->
                            <!-- <div class="col-xl-3 primary-sidebar sticky-sidebar mt-30">
                                <div class="sidebar-widget widget-category-2 mb-30">
                                    <h5 class="section-title style-1 mb-30"> Category</h5>
                                    <ul>
                                        <?php if (!empty($productcategory)) {
                                            $i = 0;
                                            foreach ($productcategory as $valueee) {
                                                $i++; ?>
                                                <li>
                                                    <a href="<?php echo base_url("website/index?categoryName=" . $valueee['id']); ?>" style="font-weight: bolder;"> <img src="<?php echo api_url($valueee['image_path']); ?>" alt="" /><?php echo $valueee['name'] ?></a>
                                                </li>
                                        <?php }
                                        } ?>
                                    </ul>
                                </div>
                            </div> -->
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
                        <form action="<?php echo base_url('website/modallogincustomergrocery'); ?>" method="POST">
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Enter Email*" name="email" id="email" required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control" name="password" id="password" placeholder="Enter password *" required>
                                <input type="hidden" name="product_id" value="<?php if (!empty($singleproductdata['id'])) {
                                                                                    echo $singleproductdata['id'];
                                                                                } ?>">
                                <!-- <input type="hidden" name="vendertype" value="GROCERY"> -->
                                <input type="hidden" name="category" value="<?php if (!empty($singleproductdata['cat_id'])) {
                                                                                echo $singleproductdata['cat_id'];
                                                                            } ?>">
                                <input type="hidden" name="sub_category" value="<?php if (!empty($singleproductdata['subcat_id'])) {
                                                                                    echo $singleproductdata['subcat_id'];
                                                                                } ?>">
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
                        <form action="<?php echo base_url('website/modalregistercustomerfood'); ?>" method="GET">
                            <div class="form-group">

                                <input type="text" class="form-control" name="username" placeholder="Enter Username*" required>
                            </div>
                            <div class="form-group">

                                <input type="number" class="form-control" name="mobile" placeholder="Enter Phone Number*" required>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" placeholder="Enter Email*" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" name="password" placeholder="Enter password *" required>
                            </div>
                            <input type="hidden" name="product_id" value="<?php if (!empty($singleproductdata['id'])) {
                                                                                echo $singleproductdata['id'];
                                                                            } ?>">
                            <!-- <input type="hidden" name="vendertype" value="GROCERY"> -->
                            <input type="hidden" name="category" value="<?php if (!empty($singleproductdata['cat_id'])) {
                                                                            echo $singleproductdata['cat_id'];
                                                                        } ?>">
                            <input type="hidden" name="sub_category" value="<?php if (!empty($singleproductdata['subcat_id'])) {
                                                                                echo $singleproductdata['subcat_id'];
                                                                            } ?>">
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
        <?php if ($this->session->flashdata('show_login_modal')) : ?>
            <script type="text/javascript">
                $(document).ready(function() {
                    // Show the modal
                    $('#loginModal').modal('show');

                    // Optionally, remove the session using AJAX or redirect to another page
                    <?php
                    // Manually remove the session after showing the modal
                    $this->session->unset_userdata('show_login_modal');
                    ?>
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
                $('.button-buynow').click(function() {
                    let pid = $('#pid').val();
                    let attr_value2 = $('#attr_value2').val();
                    let url = "<?php echo base_url(); ?>website/buynow?product_id=" + pid + "&attr_value=" + attr_value2 + "&qty=" + 1;
                    window.location.href = url;
                });
            })

            $(document).ready(function() {
                $(".close").on('click', function() {
                    $("#registerModal").modal('hide');
                });
            });
        </script>
    </body>

    </html>