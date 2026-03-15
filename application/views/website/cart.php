<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>Sinfokart</title>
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
    <?php include 'toplink.php' ?>
</head>

<body>
    <!------------------------------------------------------------- NAVBAR START ------------------------------------------------------------------>

    <?php include "navbar.php"; //print_r($_SESSION); die; ?>

    <!-- mobile navbar -->

    <!------------------------------------------------------------- NAVBAR END -------------------------------------------------------------------->

    <!--End header-->
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo base_url("website/index"); ?>" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> Shop
                    <span></span> Cart
                </div>
            </div>
        </div>
        <div class="container mb-80 mt-50">
            <div class="row">
                <div class="col-lg-8 mb-40">
                    <h1 class="heading-2 mb-10">Your Cart</h1>
                    <div class="d-flex justify-content-between">


                    </div>
                </div>
            </div>
            <div class="row">
                <?php if (!empty($cartlist)) {
                    $finalAmount = 0;
                ?>
                    <div class="col-lg-8">
                        <div class="table-responsive shopping-summery">
                            <table class="table table-wishlist">
                                <thead style="border: 1px solid #14d114!important;">
                                    <tr class="main-heading">
                                        <th class="custome-checkbox start pl-30">
                                            <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="">
                                        </th>
                                        <th scope="col" colspan="2">Product</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                        <th scope="col" class="end">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($cartlist)) {
                                        // print_r($cartlist); die;
                                        $finalAmount = 0;
                                        $delivery_charge = 0;
                                        foreach ($cartlist as $value) {
                                            $image = json_decode($value['product']['path']);
                                            // print_r($image); die;
                                    ?>
                                            <tr class="pt-30  fetchrec">
                                                <td class="custome-checkbox pl-30">
                                                    <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="">
                                                </td>
                                                <td class="image product-thumbnail pt-40">
                                                    <img src="<?php echo api_url($image[0]); ?>" alt="#">
                                                </td>
                                                <td class="product-des product-name">
                                                    <h6 class="mb-5"><a class="product-name mb-10 text-heading" href="shop-product-right.html"><?php echo $value['product']['product_name'] ?></a></h6>
                                                    <div class="product-rate-cover">
                                                        <div class="product-rate d-inline-block">
                                                            <div class="product-rating" style="width:90%"></div>
                                                        </div>
                                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                                    </div>

                                                    <h6 class="mb-5"><a class="product-name mb-10 text-heading" href="#"><?php echo $value['attr']['name'] . ' - ' . $value['attribute_value'] ?></a></h6>
                                                </td>
                                                <?php
                                                $product_details = $this->db->get_where("product_detail", array('prod_id' => $value['product']['id'], 'attr_value' => '"' . $value['attribute']['id'] . '"'))->row_array();
                                                // print_r($product_details); die;
                                                if($delivery_charge<$value['product']['delivery_charge']){
                                                    $delivery_charge = $value['product']['delivery_charge'];
                                                }
                                                // echo $value['product']['delivery_charge'];
                                                $price = $product_details['attr_offerprice'];
                                                ?>
                                                <td class="price" data-title="Price">
                                                    <h4 class="text-body">₹<?php echo $price ?> </h4>
                                                </td>
                                                <td class="text-center detail-info" data-title="Stock">
                                                    <div class="detail-extralink mr-15">
                                                        <div class="detail-qty border radius">
                                                            <a href="#" class="qty-down qtychange" data-value="-1" data-cart="<?php echo $value['cart_id']; ?>"><i class="fi-rs-angle-small-down"></i></a>
                                                            <input type="text" name="quantity" class="qty-val" value="<?php echo $value['qty'] ?>">
                                                            <!-- <a href="<?php echo base_url('website/productaddtocartincrement?product_id=' . $value['_id'] . '&qantity=' . '1') ?>" class="qty-up"><i class="fi-rs-angle-small-up"></i></a> -->
                                                            <a href="#" class="qty-up qtychange" data-value="1" data-cart="<?php echo $value['cart_id']; ?>"><i class="fi-rs-angle-small-up"></i></a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="price" data-title="Price">
                                                    <?php

                                                    $qty = $value['qty'];
                                                    $total = $price * $qty;
                                                    $finalAmount += $total; // Add the total to the final amount
                                                    ?>

                                                    <h4 class="text-brand totaldata">₹ <?php echo $total; ?></h4>
                                                </td>
                                                <td class="action text-center" data-title="Remove">
                                                    <a href="<?php echo base_url('website/productdeletetocart?cart_id=' . $value['cart_id']) ?>" class="text-body"><i class="fi-rs-trash" style="color:red;font-size:25px;"></i></a>
                                                </td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <style>
                        .custom_select .select2-container {
                            max-width: 100% !important;
                        }
                    </style>
                    <div class="col-lg-4">
                        <form action="<?php echo base_url('website/productfinalorder') ?>" method="post">
                            <div class="row mb-20" style="margin-left: 16px !important;gap: 18px;">
                            <div class="col-lg-12">
                                    <div class="calculate-shiping p-40 border-radius-15 border" style="border: 1px solid #14d114!important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h5 class="mb-0">Delivery Address</h5>
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                Add +
                                            </button>
                                        </div>
                                        <div class="card-body">
                                            <?php $address = $this->db->get_where('customer_address', array('cust_id' => $_SESSION['details']['id'], 'primary_add' => 1))->result_array(); ?>
                                            <!-- <p><strong><php echo $address[0][''] ?></strong></p> -->
                                            <p><strong><?php echo $address[0]['address']; ?></strong></p>
                                            <p><?php echo $address[0]['pincode'] ?></p>
                                            <p><?php echo $address[0]['state'] ?></p>
                                            <form class="field_form shipping_calculator" style="display: none;">
                                                <div class="form-row" style="display: none;">
                                                    <div class="form-group col-lg-12">
                                                        <div class="custom_select">
                                                            <input required="required" placeholder="PostCode / ZIP" name="delivery_state" type="hidden" value="<?php echo $address[0]['state'] ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-row row" style="display: none;">
                                                    <div class="form-group col-lg-12">
                                                        <input required="required" placeholder="PostCode / ZIP" name="pincode" type="hidden" value="<?php echo $address[0]['pincode'] ?>">
                                                    </div>
                                                </div>

                                                <div class="form-row row" style="display: none;">
                                                    <div class="form-group col-lg-12">
                                                        <textarea placeholder="Enter Address" rows="2" name="delivery_address" style="min-height: 3em; display:none"><?php echo $address[0]['address']; ?></textarea>
                                                    </div>
                                                </div>
                                            </form>
                                            <button type="button" class="nav-link" style="color: blue; font-weight:bolder" data-bs-toggle="modal" data-bs-target="#changeaddressModal">Change</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="border p-md-4 cart-totals" style="border: 1px solid #14d114!important;">
                                    <div class="table-responsive">
                                        <table class="table no-border">
                                            <tbody>
                                                <tr>
                                                    <td class="cart_total_label">
                                                        <h6 class="text-black">Subtotal</h6>
                                                    </td>
                                                    <td class="cart_total_amount">
                                                        <h4 class="text-brand text-end recs">₹ <?php echo $finalAmount; ?></h4>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td scope="col" colspan="2">
                                                        <div class="divider-2 mt-10 mb-10"></div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="cart_total_label">
                                                        <h6 class="text-black">Shipping</h6>
                                                    </td>
                                                    <td class="cart_total_amount">
                                                        <h5 class="text-heading text-end">₹ <?php echo $delivery_charge ?></h4>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td scope="col" colspan="2">
                                                        <div class="divider-2 mt-10 mb-10"></div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="cart_total_label">
                                                        <h6 class="text-black">Pay Total</h6>
                                                    </td>
                                                    <td class="cart_total_amount">
                                                        <?php
                                                        $z1 = $finalAmount;
                                                        $z2 = $delivery_charge;
                                                        $z3 = $z1 + $z2;
                                                        ?>
                                                        <h5 class="text-brand text-end pay-total">₹ <?php echo $z3 ?></h5>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php
                                        // Check if the user has selected a payment method before proceeding
                                        // You can add a payment method selection dropdown/radio here if not already present
                                    ?>
                                    <div class="mb-3">
                                        <label class="form-label"><strong>Payment Method</strong></label>
                                        <div class="d-flex gap-3" style="justify-content: center">
                                            <div class="form-check form-check-inline p-3 border rounded shadow-sm" style="min-width:160px; cursor:pointer;">
                                                <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="2" required>
                                                <label class="form-check-label" for="payment_cod">
                                                    <i class="fi-rs-cash mr-2"></i> Cash On Delivery
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline p-3 border rounded shadow-sm" style="min-width:160px; cursor:pointer;">
                                                <input class="form-check-input" type="radio" name="payment_method" id="payment_pay" value="1" required>
                                                <label class="form-check-label" for="payment_pay">
                                                    <i class="fi-rs-credit-card mr-2"></i> Online Payment
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <style>
                                        .form-check-input[type="radio"]:checked + .form-check-label {
                                            color: #14d114;
                                            font-weight: bold;
                                        }
                                        .form-check-input[type="radio"]:focus {
                                            box-shadow: 0 0 0 0.2rem rgba(20,209,20,.25);
                                        }
                                        .form-check.form-check-inline {
                                            transition: box-shadow 0.2s, border-color 0.2s;
                                        }
                                        .form-check-input[type="radio"]:checked ~ .form-check-label {
                                            color: #14d114;
                                        }
                                    </style>
                                    <script>
                                        // Highlight selected payment method card
                                        document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
                                            radio.addEventListener('change', function() {
                                                document.querySelectorAll('.form-check.form-check-inline').forEach(function(card) {
                                                    card.classList.remove('border-success');
                                                });
                                                if(this.checked) {
                                                    this.closest('.form-check').classList.add('border-success');
                                                }
                                            });
                                        });
                                    </script>
                                    <button type="submit" class="btn mb-20 w-100"><i class="fi-rs-sign-out ml-15"></i> Checkout</button>
                                    <script>
                                        // Optional: Prevent form submission if payment method is not selected (extra safety)
                                        document.querySelector('form').addEventListener('submit', function(e) {
                                            var paymentMethod = document.getElementById('payment_method').value;
                                            if (!paymentMethod) {
                                                e.preventDefault();
                                                swal('Please select a payment method before proceeding.');
                                            }
                                        });
                                    </script>
                                </div>
                        </form>
                    </div>

            </div>
        <?php } ?>
        </div>
        </div>
    </main>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Save Address</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?php echo base_url("website/saveaddress"); ?>" method="post" class="field_form shipping_calculator">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-lg-12">
                                <div class="custom_select">
                                    <select class="form-control w-100" name="state" style="width: 100% !important;max-width: 100% !important;">
                                        <option value="jharkhand">Jharkhand</option>
                                        <option value="bihar">Bihar</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="form-group col-lg-12">
                                <input required="required" placeholder="PostCode / ZIP" name="pincode" type="text">
                            </div>
                        </div>

                        <div class="form-row row">
                            <div class="form-group col-lg-12">
                                <textarea placeholder="Enter Address" rows="2" name="address" style="min-height: 3em;"></textarea>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <input type="hidden" value="<?php echo $_SESSION['details']['id'] ?>" name="cust_id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="changeaddressModal" tabindex="-1" aria-labelledby="changeaddressModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Select Address</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php $address_model = $this->db->get_where('customer_address', array('cust_id' => $_SESSION['details']['id']))->result_array(); ?>
                    <?php foreach ($address_model as $add) {
                    ?>
                        <div class="card changeaddress_card" data-addressid="<?php echo $add['id']; ?>" style=" <?php if($add['primary_add']==1){ ?> background: #eaeaff; <?php } ?> margin: 13px 0px; cursor:pointer">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $add['address']; ?></h5>
                                <p class="card-text"><?php echo $add['pincode'] ?></p>
                                <p><?php echo $add['state'] ?></p>
                            </div>
                        </div>
                    <?php
                    } ?>
                </div>
                <!-- <div class="modal-footer">
                        <input type="hidden" value="<?php echo $_SESSION['details']['id'] ?>" name="cust_id">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div> -->

            </div>
        </div>
    </div>

    <script>
        $('.changeaddress_card').click(function(){
            let id = $(this).attr('data-addressid');
            // console.log(id)

            $.ajax({
                method:"post",
                url:"<?php echo base_url('website/changeaddress'); ?>",
                data:{
                    'id':id
                },
                success: function(res){
                    let json_res = JSON.parse(res);
                    if(json_res.status){
                        window.location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                }
            })
        })
    </script>

    <?php include 'footer.php' ?>
    <?php include 'footerlink.php' ?>
    <!-- <script>
    $(document).ready(function() {
        $('body').on('click', '.qtychange', function() {
        
            let $row = $(this).closest('tr'); 
            let quantity = $row.find('.qty-val').val(); 
            let price = $(this).data('price'); 
            let total = quantity * price; 
            let final = $('.recs').val();
              final =parseFloat(final)+parseFloat(total)
           
            $row.find('.totaldata').html('₹ ' + total); 
        });
    });
</script> -->

    <!-- <script>
    $(document).ready(function() {
        $('body').on('click', '.qtychange', function() {
            let $row = $(this).closest('tr'); 
            let quantity = $row.find('.qty-val').val(); 
            let price = $(this).data('price'); 
            let total = quantity * price; 
            
            // Update the row's total
            $row.find('.totaldata').html('₹ ' + total); 

            // Recalculate the final amount
            let finalAmount = 0;
            $('.fetchrec').each(function() {
                let rowTotal = $(this).find('.qty-val').val() * $(this).find('.qtychange').data('price');
                finalAmount += parseFloat(rowTotal);
            });

            // Update the final amount in the recs class
            $('.recs').val(finalAmount);
        });
    });
</script> -->
    <script>
        $(document).ready(function() {
            $('body').on('click', '.qtychange', function() {
                let $row = $(this).closest('tr');
                let quantity = $row.find('.qty-val').val();
                // console.log(quantity);
                let price = $(this).data('value');
                let cart_id = $(this).data('cart');
                $.ajax({
                    method:"post",
                    url: "<?php echo base_url('website/updatecartqtn'); ?>",
                    data:{
                        quantity: quantity,
                        cart_id : cart_id
                    },
                    success: function(res){
                        // console.log(res);
                        const res2 = JSON.parse(res);
                        if(res2.status){
                            window.location.reload();
                        }
                        else{
                            alert(res2.msg);
                        }
                    }
                })
                // console.log(cart_id);
                // let total = quantity * price;

                // $row.find('.totaldata').html('₹ ' + total);

                // let finalAmount = 0;
                // $('.fetchrec').each(function() {
                //     let rowTotal = $(this).find('.qty-val').val() * $(this).find('.qtychange').data('price');
                //     finalAmount += parseFloat(rowTotal);
                // });

                // $('.cart_total_amount .recs').html('₹ ' + finalAmount);

                // let shippingCost = 40;
                // let z3 = finalAmount + shippingCost;
                // $('.cart_total_amount .pay-total').html('₹ ' + z3);

                // $('.btn.mb-20.w-100').attr('href', '<?php echo base_url("website/productfinalorder?amount="); ?>' + z3);
            });
        });
    </script>
    <!-- <script>
    $(document).ready(function() {
        $('body').on('click', '.qtychange', function() {
            let $row = $(this).closest('tr'); 
            let quantity = $row.find('.qty-val').val(); 
            let price = $(this).data('price'); 
            let total = quantity * price; 
            
            $row.find('.totaldata').html('₹ ' + total); 

            let finalAmount = 0;
            $('.fetchrec').each(function() {
                let rowTotal = $(this).find('.qty-val').val() * $(this).find('.qtychange').data('price');
                finalAmount += parseFloat(rowTotal);
            });
            let payTotal = finalAmount + 40;

            $('.cart_total_amount .pay-total').html('₹ ' + payTotal);

            $('#payTotalInput').val('₹ ' + payTotal);

            $('#finalpayamount').val(payTotal);
        });
    });
</script> -->







</body>

</html>