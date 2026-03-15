<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sinfokart | E-commerce</title>
    <?php include 'toplink.php' ?>
    <link rel="stylesheet" href="<?php echo file_url('assets/css/plugins/animate.min.css') ?>" />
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

<style>
    @media(max-width:430px) {
        .tab-content {
            display: flex;
            justify-content: space-around;
        }
    }
</style>

<head>
    <!-- Add Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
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
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-2.jpg') ?>" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-2.jpg') ?>" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-3.jpg') ?>" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-4.jpg') ?>" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-5.jpg') ?>" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-6.jpg') ?>" alt="product image" />
                                    </figure>
                                    <figure class="border-radius-10">
                                        <img src="<?php echo file_url('assets/imgs/shop/product-16-7.jpg') ?>" alt="product image" />
                                    </figure>
                                </div>
                                <!-- THUMBNAILS -->
                                <div class="slider-nav-thumbnails">
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-3.jpg') ?>" alt="product image" /></div>
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-4.jpg') ?>" alt="product image" /></div>
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-5.jpg') ?>" alt="product image" /></div>
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-6.jpg') ?>" alt="product image" /></div>
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-7.jpg') ?>" alt="product image" /></div>
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-8.jpg') ?>" alt="product image" /></div>
                                    <div><img src="<?php echo file_url('assets/imgs/shop/thumbnail-9.jpg') ?>" alt="product image" /></div>
                                </div>
                            </div>
                            <!-- End Gallery -->
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="detail-info pr-30 pl-30">
                                <span class="stock-status out-stock"> Sale Off </span>
                                <h3 class="title-detail"><a href="<?php echo base_url('website/shopproductright') ?>" class="text-heading">Seeds of Change Organic Quinoa, Brown</a></h3>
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
                                        <span class="current-price text-brand">₹ 38</span>
                                        <span>
                                            <span class="save-price font-md color3 ml-15">26% Off</span>
                                            <span class="old-price font-md ml-15"> 52</span>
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
                                        <li class="mb-5">MFG:<span class="text-brand"> Jun 4.2024</span></li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Detail Info -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'navbar.php' ?>
    <style>
        @media (min-width: 768px) {
            .col-md-3 {
                width: 31% !important;
            }
        }

        .text-heading {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .product-cart-wrap {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
        }

        .product-cart-wrap:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-5px);
        }

        .product-img img {
            transition: transform 0.3s ease;
            border-radius: 10px;
        }

        .product-img:hover img {
            transform: scale(1.05);
        }

        .product-title a {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            text-decoration: none;
        }

        .product-title a:hover {
            color: #cda63f;
            text-decoration: underline;
        }

        @media (min-width: 768px) {

            /* .container,
            .container-md,
            .container-sm {
                max-width: 100vw;
                width: 100%;
                margin: 0px;
            } */

            .header-style-1 .search-style-2 form {
                max-width: 100% !important;
            }
        }

        @media (max-width:990px) {
            .search-style-2 form button {
                position: relative;
                top: 25px;
            }

            .search-style-2 form {
                position: static;
            }

            .search-suggestions {
                position: absolute;
                width: 97%;
                top: 123px;
                left: 15px;
            }
        }
    </style>
    <!--------------------------------------------------------------------- BANNER SLIDER --------------------------------------------------------------->
    <main class="main">
        <section class="section-padding pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h4 class="text-heading">
                            <?php 
                                echo $category;
                            ?> (<?php echo count($allproductgrocery); ?> items found)</h4>
                    </div>
                    <div class="row" style="gap: 28px; margin: 0px 19px;">
                        <?php if (!empty($allproductgrocery)) {
                            foreach ($allproductgrocery as $value) {
                                $images = json_decode($value['path']);
                                $attr = json_decode($value['attr_id']);
                                $product_details = $this->db->get_where('product_detail', array('prod_id' => $value['id'], 'status' => 1))->row_array();
                                $attr_id = trim($product_details['attr_value'], '"');
                                $attr_value_data = $this->db->get_where('attributevalue', array('id' => $attr_id))->row_array();
                                $existingWishlist = $this->db->get_where('cart', [
                                    'cust_id' => isset($cust_id) ? $cust_id : '',
                                    'pid' => $value['id'],
                                    'attr_id' => $attr[0] ?? '',
                                    'attr_value' => $attr_id,
                                    'wishlist_status' => 1
                                ])->row_array();
                                $cat = $this->db->get_where('category', array('id' => $value['cat_id'], 'status' => 1))->row_array();
                        ?>
                                <div class="product-cart-wrap col-md-3 mb-4">
                                    <div class="product-img-action-wrap position-relative">
                                        <div class="wishlist-btn" style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                                            <a href="#" aria-label="Add to Wishlist" class="action-btn small hover-up" onclick="event.preventDefault(); event.stopPropagation(); addToWishlist('<?php echo htmlspecialchars($cust_id ?? '', ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($value['id'], ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($attr[0] ?? '', ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($attr_id, ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($attr_value_data['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($value['shop_id'], ENT_QUOTES, 'UTF-8'); ?>', 1);">
                                                <?php echo !empty($existingWishlist) ? '<i class="fas fa-heart" style="color: red; font-size: 20px;"></i>' : '<i class="far fa-heart" style="color: gray; font-size: 20px;"></i>'; ?>
                                            </a>
                                        </div>
                                        <div class="product-img product-img-zoom">
                                            <a href="<?php echo base_url('website/shopproductgrocery?product_id=' . $value['id'] . '&category=' . $value['cat_id'] . '&subcategory=' . $value['subcat_id']) ?>" style="height: 276px;">
                                                <img class="default-img" src="<?php echo api_url($images[0]); ?>" alt="" style="padding:15px; object-fit:scale-down; border-radius:8px;" />
                                            </a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot"><?php echo $cat['name'] ?? ''; ?></span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="#"><?php echo $value['category'] ?? ''; ?></a>
                                            <a href="#"> | <?php echo $value['subcategory'] ?? ''; ?></a>
                                        </div>
                                        <h2 class="product-title">
                                            <a href="<?php echo base_url('website/shopproductgrocery?product_id=' . $value['id'] . '&category=' . $value['cat_id'] . '&subcategory=' . $value['subcat_id']) ?>">
                                                <?php echo $value['product_name']; ?>
                                            </a>
                                        </h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>₹ <?php echo $product_details['attr_offerprice'] ?? ''; ?></span>
                                            <span class="old-price">₹ <?php echo $product_details['attr_price'] ?? ''; ?></span>
                                        </div>
                                        <a href="<?php echo base_url('website/shopproductgrocery?product_id=' . $value['id'] . '&category=' . $value['cat_id'] . '&subcategory=' . $value['subcat_id']) ?>" class="btn w-100 hover-up mt-2"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="col-12">
                                <div class="text-center p-5 bg-light border rounded">
                                    <img src="<?= base_url('assets/images/no-product.png') ?>" alt="No Products" style="max-width: 200px;">
                                    <h5 class="mt-3 text-muted">No products found for your search.</h5>
                                    <p>Try refining your search or exploring other categories.</p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>

        <script>
            function addToWishlist(cust_id, pid, attr_id, attr_value, attr_value_name, shop_id, qty) {
                // Perform an AJAX request to add the item to the wishlist
                $.ajax({
                    url: '<?php echo base_url("website/addToWishlist"); ?>',
                    type: 'POST',
                    data: {
                        cust_id: cust_id,
                        pid: pid,
                        attr_id: attr_id,
                        attr_value: attr_value,
                        attr_value_name: attr_value_name,
                        shop_id: shop_id,
                        qty: qty
                    },
                    success: function(response) {
                        const res = JSON.parse(response)
                        if (res.success) {
                            if (res.remove_status) {
                                swal('Success!', 'Item Removed from wishlist!', 'success');
                            } else {
                                swal('Success!', 'Item added to wishlist!', 'success');
                            }
                            window.location.reload();
                        } else {
                            swal('Error!', 'Failed to add item to wishlist.', 'error');
                            window.location.href = '<?php echo base_url("website/login"); ?>';

                        }
                    },
                    error: function() {
                        swal('Error!', 'An error occurred while adding to wishlist.', 'error');
                        window.location.href = '<?php echo base_url("website/login"); ?>';
                    }
                });
            }
        </script>
    </main>
    <?php include 'footer.php'; ?>
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="<?php echo file_url('assets/imgs/banner/logo.png') ?>" style="width:20%;" alt="" />
                </div>
            </div>
        </div>
    </div>
    <?php include 'footerlink.php' ?>
</body>

</html>