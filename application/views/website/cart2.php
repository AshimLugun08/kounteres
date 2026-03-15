<?php
// echo "<pre>";
// print_r($cartdata);die;
?>
<style type="text/css">
    .cart-area {
        display: block;
    }

    .mobile-cart-area {
        display: none;
    }

    @media (max-width:430px) {
        .breadcrumb-area {
            display: none;
        }

        .cart-area {
            display: none;
        }

        .mobile-cart-area {
            display: block;
        }
    }
</style>
<!-- bredcrumb Area Start-->

<?php if ($cart_total != 0) { //print_r($cartdata); die; 
?>
    <section class="breadcrumb-area">
        <div class="banner-bg-img"></div>
        <div class="banner-shape-1"><img src="<?= base_url('web_assets/img/banner/shape-1.png'); ?>" alt="img"></div>
        <div class="banner-shape-2"><img src="<?= base_url('web_assets/img/banner/shape-2.png'); ?>" alt="img"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner text-center">
                        <h3>Cart Page </h3>
                        <h1>Check your box </h1>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url('index'); ?>">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Cart</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- bredcrumb Area End -->

    <!-- cart area start -->
    <div class="cart-area pd-top-120 pd-bottom-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead>
                                <tr style="color: white; background: #ef3f57;">
                                    <th class="blank"> </th>
                                    <th class="blank"> </th>
                                    <th class="blank"> </th>
                                    <th class="title-name">Product</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th>Total Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_gst = 0;
                                $finalprice = 0;
                                $delivery_charge = 0;
                                if (!empty($cartdata)) {
                                    foreach ($cartdata as $key => $cart) {
                                        $prod_id = $cart['id'];
                                        if (isset($cart['addon_prods'])) {
                                            $addonproductjs = $cart['addon_prods'];
                                        } else {
                                            $addonproductjs = null;
                                        }


                                        if (!empty($addonproductjs) && $addonproductjs != null) {
                                            $addonproduct = json_decode(json_decode($addonproductjs));
                                        }

                                ?>
                                        <tr style="border: 1px solid #dedcdc;">
                                            <td class="table-close-btn">
                                                <a href="<?php echo base_url("website/removeprod_cart/$key"); ?>"><i class="ri-close-line" style="background: #a33559; color: white; border-radius: 100px;"></i></a>
                                            </td>
                                            <th scope="row">
                                                <?php $prod_img = json_decode($cart['productdata']['product_image']); ?>
                                                <img src="<?= base_url($prod_img[0]); ?>" alt="img" style="height: 100px;width: 100px; cursor: pointer;" onclick="window.location.href='<?= base_url('website/singleProduct/' . $cart['productdata']['id']); ?>'">
                                            </th>
                                            <td colspan="2" class="item-name">
                                                <div class="details">
                                                    <h5 onclick="window.location.href='<?= base_url('website/singleProduct/' . $cart['productdata']['id']); ?>'" style="cursor: pointer;"><?= $cart['productdata']['product_name']; ?></h5>
                                                    <div style="display:flex; justify-content:space-between">
                                                        <div>
                                                            <p style="font-size: small;">Preparation Time: <?= $prep_time; ?> min</p>
                                                        </div>
                                                        <div>
                                                            <p style="font-size: small;">Quantity: <?= $cart['productdata']['quant_weight']; ?> gram</p>
                                                        </div>
                                                    </div>
                                                    <!-- <h6> Addon Product </h6> -->
                                                    <!-- <ul>  -->
                                                    <?php
                                                    // $prod_id = $cart['productdata']['id'];
                                                    // $alladdonprod =  $this->db->get_where('productaddon',array('prod_id'=>$prod_id))->result_array(); 
                                                    //  $totaladdonprice = 0;
                                                    //  if(!empty($addonproduct)) {  
                                                    //  foreach($addonproduct as $addon){ 
                                                    //  $addonprod_detail = $this->db->get_where('product', array('id'=>$addon))->row_array();
                                                    //  // print_r($this->db->last_query());die;
                                                    //  if(!empty($addonprod_detail)){
                                                    ?>
                                                    <!-- <li>
                                          <img src="<?= base_url($addonprod_detail['path']); ?>" style="height: 30px;width: 30px;"> 
                                          <span>  <?= $addonprod_detail['product_name']; ?>  </span> 
                                          <span>  ₹ <?php $totaladdonprice = $totaladdonprice + $addonprod_detail['price'];
                                                    echo $addonprod_detail['price'];  ?> </span> 
                                       </li>  -->
                                                    <?php  //}  }  }else{  echo "------";  }   
                                                    ?>
                                                    </ul>
                                                </div>
                                            </td>
                                            <td><?= $cart['productdata']['price']; ?></td>
                                            <td class="table-quantity">
                                                <div style="display: flex; justify-content:center; height: 10px;">
                                                    <?php if (isset($_SESSION['userdetails'])) {     ?>
                                                        <div id="minusprod" class="addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="height:auto; background: #a43056; color: white; border-radius:0px; border-bottom-left-radius: 10px; border-top-left-radius: 10px; padding: 13px 12px; line-height:0px; cursor:pointer"> - </div>
                                                    <?php     }     ?>
                                                    <div style="text-align: center; line-height: 0px; padding: 13px 20px; background: #f23e5b; color: white;"><span><?= $cart['qty']; ?> </span></div>
                                                    <?php if (isset($_SESSION['userdetails'])) {     ?>
                                                        <div id="plusprod" class="addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="height:auto; background: #a43056; color: white; border-radius:0px; border-bottom-right-radius: 10px; border-top-right-radius: 10px; padding: 13px 12px; line-height:0px; cursor:pointer"> + </div>
                                                    <?php  }  ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                // echo PRE;
                                                $gst = $this->db->get_where('gstrate', array('id' => $cart['productdata']['gst_rate'], 'status' => 1))->row_array();
                                                $tot_prc = $cart['qty'] * $cart['productdata']['price'] + $totaladdonprice * $cart['qty'];
                                                echo $tot_prc;
                                                $finalprice = $finalprice + $tot_prc;

                                                ?>
                                            </td>
                                            <?php $total_gst = floatval($cart['productdata']['price']) * floatval($gst['rate']) * floatval($cart['qty']) + floatval($total_gst);
                                            if ($delivery_charge < $cart['productdata']['delivery_charge']) {
                                                $delivery_charge = $cart['productdata']['delivery_charge'];
                                            }
                                            ?>

                                        </tr>
                                <?php  }
                                }  ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="promotional-area">
                        <form class="default-form-wrap">
                            <div class="row">
                                <!-- <div class="col-md-4 col-sm-6">  </div> -->
                                <div class="col-md-4 col-sm-6"> </div>

                                <!-- <div class="col-md-4 col-sm-6">
                                  <div class="single-input-wrap">
                                   <input type="text" class="form-control" placeholder="Coupon Code">
                                  </div>
                                 </div> -->

                                <div class="col-md-4 col-sm-6">
                                    <?php if (isset($_SESSION['added_offerdata'])) {  ?>
                                        <button type="button" class="btn btn-danger removeoffer">Remove Offer</button>
                                    <?php  } else {   ?>
                                        <!-- <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModaladdoffer">Add Offer</button> -->
                                    <?php   }    ?>
                                </div>

                                <div class="col-md-4 col-sm-6 text-md-end">
                                    <!-- <a href="<?= base_url('index'); ?>" class="btn btn-base"> UPDATE CART </a>  -->
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <style>
                    :root {
                        --secondary-color: #c53040;
                        /* Your new value */
                    }

                    .proceed_to_checkout {
                        background: #ef3f57;
                        color: white;
                        cursor: pointer;
                        transition: 0.3s;
                    }

                    .proceed_to_checkout:hover {
                        /* background: #c53040; */
                        color: white;
                    }
                </style>
                <div class="col-lg-4">
                    <div class="order-cart-area">
                        <div style="padding: 5px 20px; background: #f33d59; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                            <h5 style="color: white;">Cart Totals</h5>
                        </div>
                        <div class="order-cart" style="border: 1px solid #dedcdc;">

                            <ul>
                                <li>Subtotal<span>₹ <?= $finalprice; ?>.00</span></li>
                                <li>GST<span>₹<?php $tax = ceil(floatval($total_gst));
                                                echo $tax; ?>.00</span></li>
                                <li>Delivery Charge<span>₹<?php
                                                            echo $delivery_charge; ?></span></li>
                                <?php

                                // if (isset($_SESSION['added_offerdata'])) {
                                //     $dis = $_SESSION['added_offerdata'];
                                //     if ($dis['discount_type'] == 1) {
                                //         $tot_dis = ceil($finalprice * $dis['discount'] / 100);
                                //         $finalprice = $finalprice - $tot_dis;
                                //     } else {
                                //         $tot_dis = ceil($dis['discount']);
                                //         $finalprice = $finalprice - $tot_dis;
                                //     }

                                //     $finalprice = $finalprice + $tax;
                                // var_dump($finalprice);
                                // var_dump($tax);

                                ?>
                                <!-- <li>Discount <span>₹ <?= $tot_dis; ?>.00</span></li> -->
                                <?php  //}  
                                ?>
                                <li class="total">Total<span>₹ <?= $finalprice + $tax + $delivery_charge; ?>.00</span></li>
                            </ul>
                        </div>
                        <a class="btn btn-secondary w-100 proceed_to_checkout" href=" <?= base_url('checkout'); ?>"> PROCEED TO CHECKOUT</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- cart area end -->

    <style>
        .cart-container {
            width: 99%;
            margin: 1rem 3px;
            padding: 0rem;
            border-radius: 8px;
            overflow: auto;
            /* height: calc(95vh); */
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            background: white;
            padding: 10px;
            margin: 16px 1px;
            border-radius: 5px;
            /* box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px; */
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: bold;
            color: #333;
        }

        .item-weight {
            font-size: 0.9rem;
            color: #888;
        }

        .price-details {
            display: flex;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .current-price {
            color: #f23e5b;
            font-weight: bold;
        }

        .original-price {
            text-decoration: line-through;
            color: #aaa;
        }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .remove-btn {
            background: #f23e5b;
            color: white;
            border: none;
            padding: 3px 10px 0px 10px;
            border-radius: 2px;
            /* padding: 0.5rem; */
            /* border-radius: 50%; */
            cursor: pointer;
            line-height: revert;
        }

        .quantity-buttons {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .minus-btn,
        .plus-btn {
            background: #f23e5b;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
        }

        .quantity-display {
            font-weight: bold;
        }

        .bill-details {
            margin-top: 2rem;
            /* border-top: 1px solid #ddd; */
            padding-top: 1rem;
            background: white;
            padding: 10px;
            /* box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px; */
        }

        .bill-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .delivery-info {
            font-size: 0.9rem;
            color: green;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.2rem;
            font-size: 16px;
            /* margin-top: 1rem; */
        }

        .total-price {
            color: #f23e5b;
        }

        .cartdetails {
            display: none !important;
        }

        @media (max-width: 430px) {
            body {
                padding-bottom: 80px !important;
            }
        }
    </style>


    <div class="mobile-cart-area" style="padding:10px 5px; min-height: 76vh;">
        <h3 style="padding: 0px 10px; font-size: medium; font-weight: 700;">
            <a href="<?php echo base_url(); ?>"><i class="fas fa-arrow-left"></i></a> &nbsp;&nbsp;
            <i class="fas fa-shopping-cart"></i> Cart
        </h3>

        <div class="cart-container">
            <?php
            $cartItemCount = 0;
            if (!empty($cartdata)) {
                foreach ($cartdata as $cart) {
                    $cartItemCount ++;
                }
            }
            echo "<p style='margin: 0px;position: relative;top: 21px;padding-left: 12px; font-size: medium; color: black;'><strong>Cart Items($cartItemCount)</strong></p>";
            ?>
            <?php
            $total_gst = 0;
            $finalprice = 0;
            $delivery_charge = 0;
            $filter_product = array_unique(array());
            if (!empty($cartdata)) {
                foreach ($cartdata as $key => $cart) {
                    $prod_id = $cart['id'];
                    $filter_product[] = $cart['productdata']['subcat_id'];
                    // print_r($cart); die;
                    $addonproductjs = isset($cart['addon_prods']) ? $cart['addon_prods'] : null;

                    if (!empty($addonproductjs)) {
                        $addonproduct = json_decode(json_decode($addonproductjs));
                    }

                    $prod_img = json_decode($cart['productdata']['product_image']);
                    $price = $cart['productdata']['price'];
                    $qty = $cart['qty'];
                    $prod_name = $cart['productdata']['product_name'];
                    $prep_time = $cart['productdata']['preparation_time'];
                    $gst = $this->db->get_where('gstrate', ['id' => $cart['productdata']['gst_rate'], 'status' => 1])->row_array();
                    $totaladdonprice = 0;
                    $tot_prc = $qty * $price + $totaladdonprice * $qty;
                    $finalprice += $tot_prc;

                    $total_gst += floatval($price) * floatval($gst['rate']) * floatval($qty);
                    $delivery_charge = max($delivery_charge, $cart['productdata']['delivery_charge']);
            ?>
                    <div class="cart-item">
                        <div class="item-details">
                            <div style="display: flex; justify-content:space-between">
                                <!-- <span class="quantity"><?= $key + 1; ?></span>
                                <div class="item-actions">
                                    
                                    <a href="<?php echo base_url("website/removeprod_cart/$key"); ?>" class="remove-btn" style="height: 22px; line-height: 3px;"><i class="fas fa-trash-alt"></i></a>
                                </div> -->
                            </div>
                            <div class="item-name" onclick="window.location.href='<?= base_url('website/singleProduct/' . $cart['productdata']['id']); ?>'" style="display:flex; margin-top: 10px;">
                                <div style="height: 20%; width: 20%; margin-right: 16px;">
                                    <img src='<?php echo base_url($prod_img[0]); ?>' style="width: 100%; height: 100%; border-radius: 10px;">
                                </div>
                                <div style="display:flex; flex-direction:column; justify-content:space-between; width: 100%; ">
                                    <div style="display:flex; gap:5px; justify-content: space-between;">
                                        <div style="font-size: small;"><?= $prod_name; ?></div>
                                        <div class="item-price" style="font-size: small; color: #dc3545;"> <span>₹ <?= $price; ?></span></div>
                                    </div>

                                    <div style="display: flex; gap:5px; justify-content: space-between; align-items: baseline;">
                                        <div>
                                            <div style="font-size: small;"> <?= $cart['productdata']['quant_weight']; ?> gram</div>
                                        </div>
                                        <div style="display: flex; height: 10px;">
                                            <?php if (isset($_SESSION['userdetails'])) {     ?>
                                                <?php
                                                if ($cart['qty'] > 1) { ?>
                                                    <div id="minusprod" class="addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="height:auto;color: #dc3545; border-top: 1px solid black; border-left: 1px solid black; border-bottom: 1px solid black; border-radius:0px; border-bottom-left-radius: 6px; border-top-left-radius: 6px; padding: 13px 10px; line-height:0px; cursor:pointer"> - </div>
                                                <?php } else { ?>
                                                    <div class="addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="height:auto;color: #dc3545; border-top: 1px solid black; border-left: 1px solid black; border-bottom: 1px solid black; border-radius:0px; border-bottom-left-radius: 6px; border-top-left-radius: 6px; padding: 13px 10px; line-height:0px; cursor:pointer"> <a href="<?php echo base_url("website/removeprod_cart/$key"); ?>" style="color: #dc3545; "> - </a></div>
                                                <?php } ?>

                                                <!-- <div id="minusprod" class="addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="height:auto;color: #dc3545; border-top: 1px solid black; border-left: 1px solid black; border-bottom: 1px solid black; border-radius:0px; border-bottom-left-radius: 6px; border-top-left-radius: 6px; padding: 13px 10px; line-height:0px; cursor:pointer"> - </div> -->
                                            <?php     }     ?>
                                            <div style="text-align: center; line-height: 0px; padding: 13px 16px; color: black; border-top: 1px solid black; border-bottom: 1px solid black;"><span><?= $cart['qty']; ?> </span></div>
                                            <?php if (isset($_SESSION['userdetails'])) {     ?>
                                                <div id="plusprod" class="addtocartbtn" data-prodid="<?= $cart['productdata']['id']; ?>" style="height:auto;color: #dc3545; border-bottom: 1px solid black; border-top: 1px solid black; border-right: 1px solid black; border-radius:0px; border-bottom-right-radius: 6px; border-top-right-radius: 6px; padding: 13px 10px; line-height:0px; cursor:pointer"> + </div>
                                            <?php  }  ?>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- <div style="display:flex; justify-content:space-between">
                                <div>
                                    <p style="font-size: small;">Preparation Time: <?= $prep_time; ?> min</p>
                                </div>
                                <div>
                                    <p style="font-size: small;">Quantity: <?= $cart['productdata']['quant_weight']; ?> gram</p>
                                </div>
                            </div>
                            <div class="price-details" style="display: flex; justify-content:space-between">
                              
                                <div class="item-price">price: <span>₹<?= $price; ?></span></div>
                                <div class="item-total">Total: <span style="color: green; font-weight:bolder">₹<?= $tot_prc; ?></span></div>

                            </div> -->


                        </div>

                    </div>

            <?php
                }
            }
            ?>
            <!-- <hr> -->
            <!-- <div class="bill-details">
                <h3 style="font-size: large; font-weight: 700;">Bill Summary</h3>
                <div class="bill-item" style="font-size: smaller; padding-left: 20px;">
                    <span>Subtotal</span>
                    <span>₹ <?= $finalprice; ?></span>
                </div>
                <div class="bill-item" style="font-size: smaller; padding-left: 20px;">
                    <span>Delivery Charge</span>
                    <span>₹ <?= $delivery_charge; ?></span>
                </div>
                <div class="bill-item" style="font-size: smaller; padding-left: 20px;">
                    <span>PlatForm Charge</span>
                    <span> <?= '5.00'; ?></span>
                </div>
                <hr style="margin: 10px 0px;">
                <div class="total">
                    <span>Amount to be paid</span>
                    <span class="total-price">₹ <?= $finalprice + $delivery_charge + 5; ?></span>
                </div>
            </div> -->

            <style>
                @media (max-width:430px) {
                    .similar-products {
                        display: block !important;
                    }

                    .swiper-wrapper {
                        display: flex;
                        overflow: hidden;
                        overflow-x: scroll;
                    }

                    .swiper-slide {
                        margin-right: 0px !important;
                        display: flex;
                        justify-content: center;
                    }

                    /* Product Card */
                    .product-card {
                        width: 280px;
                        height: 400px;
                        background: white;
                        border-radius: 10px;
                        /* box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); */
                        overflow: hidden;
                        transition: transform 0.3s ease-in-out;
                        cursor: pointer;
                        text-align: center;
                        margin: 0px 6px;
                    }

                    .product-card:hover {
                        transform: scale(1.05);
                    }

                    .title_4 {
                        font-size: 16px !important;
                        line-height: 22.4px !important;
                        font-family: Lato Bold;
                        color: #0d0d0e;
                        /* height: 44px; */
                        overflow: hidden;
                    }

                    .thumb img {
                        width: 100%;
                        height: 180px;
                        /* object-fit: cover; */
                        border-radius: 10px 10px 0 0;
                    }

                    .wrap-details {
                        padding: 15px;
                        display: flex;
                        flex-direction: column;
                        /* margin-top: 16px; */
                        gap: 6px;
                    }

                    .wrap-details h5 {
                        font-size: 18px;
                        font-weight: bold;
                        margin: 10px 0;
                        color: #333;
                    }

                    .wrap-footer {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        font-size: 16px;
                        color: #777;
                    }

                    .rating i {
                        color: #ffcc00;
                        margin: 0 2px;
                    }

                    .price {
                        font-size: 18px;
                        font-weight: bold;
                        color: #e63946;
                    }

                    /* Out of Stock Overlay */
                    .out-of-stock {
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.7);
                        color: white;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        font-size: 18px;
                        font-weight: bold;
                        text-transform: uppercase;
                    }

                    /* Swiper Navigation */
                    .swiper-container {
                        position: relative;
                        /* Ensure it's the reference point for the buttons */
                    }


                }
            </style>
            <?php
            $subcat_ids = array();
            if (!empty($filter_product)) {
                $this->db->select('subcat_id');
                $this->db->from('product');
                $this->db->where_in('subcat_id', $filter_product);
                $query = $this->db->get();
                $result = $query->result_array();
            }
            ?>

            <div class="similar-products" style="display: none;">
                <h3 style="padding: 0px 8px; font-size: larger; font-weight: 700;">You may like this</h3>
                <p style="padding: 0px 8px; line-height: 0; font-size: 12px; padding-bottom: 15px;">Similar Product Related Cart</p>
                <div class="swiper-wrapper" style="margin:0px 30px; gap:20px">
                    <?php
                    if (!empty($result)) {
                        $this->db->select('*');
                        $this->db->from('product');
                        $this->db->where_in('subcat_id', array_column($result, 'subcat_id'));
                        $this->db->limit(4); // Limit to 4 similar products
                        $query = $this->db->get();
                        $similar_products = $query->result_array();

                        // foreach ($similar_products as $product) {
                        //     $product_images = json_decode($product['product_image']);
                    ?>
                        <div style="position:relative">
                            <div class="swiper-container bestSellerSlider">
                                <div class="swiper-wrapper">

                                    <?php foreach ($similar_products as $product) {
                                        $prod_id = $product['id'];
                                        $product_img = json_decode($product['product_image']);
                                        $image_src = base_url($product_img[0]);
                                    ?>
                                        <div class="swiper-slide" onclick="window.location.href='<?= base_url('website/singleProduct/' . $product['id']); ?>'">
                                            <div class="product-card">
                                                <?php if ($product['publish_status'] != 0) { ?>
                                                    <!-- <div class="out-of-stock">Out Of Stock</div> -->
                                                    <?php  ?>

                                                    <div class="thumb" style="position: relative;">
                                                        <img src="<?= $image_src; ?>" class="productimage" alt="img">
                                                        <div>
                                                            <button style="position: absolute; bottom: -12px; right: 0px; border-radius: 5px; padding: 4px 15px; background: #d5213f; border: none; color: white; font-size: small; font-weight: bolder;">Add +</button>
                                                        </div>
                                                    </div>
                                                    <div class="wrap-details" style="text-align: justify;">
                                                        <h5 class="title_4" style="margin-bottom: 0px; text-align: left; line-height: 20px; font-family: Roboto, sans-serif;"><a href="<?= base_url('website/singleProduct/' . $product['id']); ?>" style="font-size: 17px;">
                                                                <?= $product['product_name']; ?> </a></h5>
                                                        <p style="font-size: 12px; color: #616161; line-height: 19px; font-size: 13px; margin-bottom: -5px;">
                                                            <?php
                                                            $prod_label = $product['prod_label'];

                                                            // Check if the length of the product label exceeds 60 characters
                                                            if (strlen($prod_label) > 60) {
                                                                echo substr($prod_label, 0, 60) . '...';
                                                            } else {
                                                                echo $prod_label;
                                                            }
                                                            ?>
                                                        </p>

                                                        <p style="font-size: 12px; color: #616161; line-height: 19px; margin: 0px; "><?php echo !empty($product['quant_weight']) ? $product['quant_weight'] . ' g | ' : '' ?><?php echo !empty($product['quant_piece']) ? $product['quant_piece'] . ' piece | ' : '' ?> <?php echo !empty($product['serve_quant']) ? 'Serves ' . $product['serve_quant'] : '' ?></p>

                                                        <div style="display: flex; justify-content:space-between; align-items:center;">
                                                            <div style="display: flex; align-items:center">
                                                                <span style="display: flex; color:maroon; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px; color: green; font-weight: bold;">Today in 90 min</span>
                                                            </div>
                                                            <!-- <div>
                                                <button type="button" class="btn-sm btn-danger" style="width: 89px;">Add +</button>
                                            </div> -->
                                                        </div>

                                                        <h6 class="price" style="font-size:15px; color:black; margin: 0px;"> <?= $product['price']; ?> &nbsp; <span style="color:#979595"><s><?= '₹' . $product['rate']; ?></s></span> <span>( <?php echo number_format((($product['rate'] - $product['price']) / $product['rate']) * 100, 2); ?>% )</span> </h6>
                                                        <div>
                                                            <span style="color: green; font-size: 12px; font-weight: 700;">Special Price For You</span>
                                                        </div>
                                                        <!-- <div style="display: flex; justify-content:space-between; align-items:center; margin-bottom:20px"> -->
                                                        <!-- <div style="display: flex; align-items:center">
                                                <span style="background: #ffc107; display: flex; width: 21px; height: 21px; justify-content: center; align-items: center; border-radius: 50%;"><i class="fas fa-bolt"></i></span> <span style="font-size: 12px; padding-left: 6px;">Today in 90 min</span>
                                            </div> -->
                                                        <!-- <div>
                                                <button type="button" class="btn-sm btn-danger" style="width: 89px;">Add +</button>
                                            </div> -->
                                                        <!-- </div> -->
                                                    </div>
                                            </div>
                                        </div>
                                <?php }
                                            } ?>

                                </div>

                                <!-- Swiper Navigation Arrows -->


                            </div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
        <div class="proceed_to_checkout" id="proceedToCheckout" style="background-color: #f8f9fa; position: fixed; bottom: 72px; padding: 10px; left: 0px; width: 100% !important; z-index: 100000;">
        <a class="btn btn-secondary w-100" href=" <?= base_url('checkout'); ?>" style="border-radius: 16px;line-height: 40px; height:auto; background: #ef3f57;"> Continue</a>
        </div>
        <script>
            document.addEventListener('scroll', function() {
            const button = document.getElementById('proceedToCheckout');
            if (window.scrollY > 100) {
                button.style.position = 'static';
            } else {
                button.style.position = 'fixed';
            }
            });
        </script>
    </div>

    <script>
        // Initialize Swiper
        var swiper = new Swiper(".bestSellerSlider", {
            slidesPerView: 1,
            spaceBetween: 0,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            loop: false,
            slidesPerGroup: 1,
            breakpoints: {
                1024: {
                    slidesPerView: 5
                },
                768: {
                    slidesPerView: 1
                },
                480: {
                    slidesPerView: 1
                }
            },
            on: {
                init: function() {
                    updateNavigation(this);
                },
                slideChange: function() {
                    updateNavigation(this);
                }
            }
        });

        // Function to update navigation buttons
        function updateNavigation(swiper) {
            if (!swiper.navigation || !swiper.navigation.nextEl || !swiper.navigation.prevEl) {
                return; // Prevent errors if navigation elements are not found
            }

            // Disable next button if at the last slide
            if (swiper.isEnd) {
                swiper.navigation.nextEl.classList.add('swiper-button-disabled');
            } else {
                swiper.navigation.nextEl.classList.remove('swiper-button-disabled');
            }

            // Disable prev button if at the first slide
            if (swiper.isBeginning) {
                swiper.navigation.prevEl.classList.add('swiper-button-disabled');
            } else {
                swiper.navigation.prevEl.classList.remove('swiper-button-disabled');
            }
        }
    </script>
    <!-- <div class="item">
                <img src="https://via.placeholder.com/100" alt="Chicken Curry">
                <div class="details">
                    <p>Chicken Curry Cut - Small Pieces</p>
                    <div class="price-quantity">
                        <span>150</span>
                        <div class="quantity-control">
                            <button onclick="decrementQuantity(1)">-</button>
                            <input id="quantity-1" type="number" value="3" readonly>
                            <button onclick="incrementQuantity(1)">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="https://via.placeholder.com/100" alt="Chicken Breast">
                <div class="details">
                    <p>Chicken Breast - Boneless</p>
                    <div class="price-quantity">
                        <span>₹315</span>
                        <div class="quantity-control">
                            <button onclick="decrementQuantity(2)">-</button>
                            <input id="quantity-2" type="number" value="1" readonly>
                            <button onclick="incrementQuantity(2)">+</button>
                        </div>
                    </div>
                </div>
            </div> -->
    </div>

    <!-- <div class="bill-summary">
            <h2>Bill Summary</h2>
            <p>Item Total <span>₹765</span></p>
            <p>Delivery Fee <span>₹40</span></p>
            <p>Handling Fee <span>₹5</span></p>
            <hr>
            <p>Amount to be paid <span>₹810</span></p>
        </div>
        <div class="policies">
            <h2>Policies</h2>
            <p>* Product Safety and Quality: All food sold online must meet health and safety regulations...</p>
            <p>* Accurate Product Information: Sellers must provide clear descriptions of food items...</p>
        </div> -->
    </div>
    </div>



    <!-- Modal -->
    <div class="modal fade" id="exampleModaladdoffer" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <?php foreach ($alloffers as $offer) {  ?>
                        <div class="row">
                            <div class="col-md-4 col-4">
                                <img src="<?= base_url($offer['image']);  ?>" style="height: 100px;width: 100px;border-radius: 20px;">
                            </div>
                            <div class="col-md-8 col-8">
                                <span> <?= $offer['offer_code'];  ?> </span> <br>
                                <span> <?= $offer['descript'];  ?> </span>
                            </div>
                            <div class="col-md-12 col-12 applyco">
                                <span class="cartapplybuttondesign btn-dark text-light mt-2 offerclick" data-id="<?= $offer['id']; ?>" data-offer_code="<?= $offer['offer_code']; ?>" data-discount="<?= $offer['discount']; ?>" data-discount_type="<?= $offer['discount_type']; ?>" data-min_purchase="<?= $offer['min_purchase']; ?>" data-descript="<?= $offer['descript']; ?>" data-dis_type="<?= $offer['dis_type']; ?>" data-finalprice="<?= $finalprice; ?>"> APPLY </span>
                            </div>
                        </div>
                    <?php  }  ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

<?php } else {
?>
    <div style="display: flex; justify-content: center; align-items: center; background; background: #f8f8f8;">
        <img src="<?php echo base_url('/assets/images/empty_cart.png') ?>" style="margin-top: 109px;">
    </div>
<?php
} ?>


<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>

<!-- <script src = "https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script> -->
<script>
    $(document).ready(function() {


        $('body').on('click', '.offerclick', function() {
            var id = $(this).data('id');
            var offer_code = $(this).data('offer_code');
            var discount = $(this).data('discount');
            var discount_type = $(this).data('discount_type');
            var min_purchase = $(this).data('min_purchase');
            var descript = $(this).data('descript');
            var dis_type = $(this).data('dis_type');
            var finalprice = $(this).data('finalprice');

            $.ajax({
                url: "<?= base_url('website/applyofffer'); ?>",
                type: "POST",
                data: {
                    id: id,
                    offer_code: offer_code,
                    discount: discount,
                    discount_type: discount_type,
                    min_purchase: min_purchase,
                    descript: descript,
                    dis_type: dis_type,
                    finalprice: finalprice
                },
                success: function(data) {
                    alert(data);
                    location.reload(true);
                }
            });


        });



        $('body').on('click', '.removeoffer', function() {
            //  alert("hello");
            $.ajax({
                url: "<?= base_url('website/removeoffer'); ?>",
                type: "POST",
                data: {
                    remove: "removeoffer"
                },
                success: function(data) {
                    alert('Offer Removed!')
                    location.reload(true);
                }
            });

        });



        $('body').on('click', '#minusprod', function() {
            var pid = $(this).data('prodid');
            //  alert(prodid);
            $.ajax({
                url: "<?= base_url('website/minusprodqty'); ?>",
                type: "POST",
                data: {
                    pid: pid
                },
                success: function(data) {
                    // alert(data);   
                    location.reload(true);
                }
            });

        });

        $('body').on('click', '#plusprod', function() {
            var pid = $(this).data('prodid');
            //  alert(pid);
            $.ajax({
                url: "<?= base_url('website/plusprodqty'); ?>",
                type: "POST",
                data: {
                    pid: pid
                },
                success: function(data) {
                    // alert(data);   
                    location.reload(true);
                }
            });

        });


        $('body').on('click', '.addonclick', function() {
            var pid = $(this).data('addonid');
            //  alert(pid);



        });
    });
</script>