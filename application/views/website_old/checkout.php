<section class="">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-10 p-3">
                <!---------------------------------- Response Msg ------------------------------------------->
                <?php
                $popup = "d-none";
                $msg = $pstatus = $picon = '';
                if ($this->session->flashdata('request_msg') !== NULL) {
                    $msg = $this->session->flashdata('request_msg');
                    $pstatus = "success";
                    $picon = "check";
                    $popup = "";
                }
                if ($this->session->flashdata('request_err_msg') !== NULL) {
                    $msg = $this->session->flashdata('request_err_msg');
                    $pstatus = "danger";
                    $picon = "exclamation";
                    $popup = "";
                }
                ?>
                <div class="alert alert-<?php echo $pstatus ?> alert-dismissible msg-popup <?php echo $popup ?>">
                    <button type="button" id='msgpopup' class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="icon fa fa-<?php echo $picon ?>"></i>
                    <?php echo $msg; ?>
                </div>
                <!---------------------------------- End Response Msg ------------------------------------------->
                <br><br><br>
                <h3>Checkout</h3>
                <hr />
                <div class="row">
                    <div class="col-md-9 card p-3">
                        <div class="row">
                            <div class="col-md-10">
                                <h3><?php  echo ucwords($customerdata['cust_name']); ?></h3>
                                <p class='mb-0' style='font-size:14px'><?php echo $customerdata['cust_email']; ?></p>
                                <p class='mb-0' style='font-size:14px'>+91 <?php echo $customerdata['cust_mobile']; ?></p>
                            </div>
                            <div class="col-md-2"></div>
                            <!-- <i class='fas fa-edit float-right text-secondary btn-lg'></i> -->
                        </div>

                    </div>
                </div>
                <form action='<?php echo base_url('website/placeorder'); ?>' method="POST">
                    <div class="row mt-3">
                        <div class="col-md-9 card p-3">
                            <h3>Products</h3>
                            <hr />
                            <div class="row">
                                <div class="col-md-12" id="accordion">
                                    <?php $total = 0;
                                    $getcheckout = true;

                                    if (!empty($cartcontentlist)) {
                                        $i = 0;
                                        $total_dcharge=0;
                                        foreach ($cartcontentlist as $key => $clist) {
                                 
                                            $i++;
                                            $subtotal = 0;
                                            $here = true;
                                            $total_dcharge=$total_dcharge + $clist['productdata']['delivery_charge'];

                                            // $p_price = $clist['productdata']['online_price'] + $clist['productdata']['delivery_charge'];
                                            $p_price = $clist['productdata']['online_price'] ;
                                  
                                            $p_qty = $clist['qty'];
                                            $curdate = date('Y-m-d');
                                            $shop = $this->session->shop_session;
                                            if ($clist['productdata']['shop_id'] != $shop['id']) {
                                                $getcheckout = false;
                                                $here = false;
                                            }

                                    ?>
                                            <div class=" <?php if (!$here) {
                                                                    echo 'bg-danger';
                                                                } ?>">
                                                                <!-- card class remoived -->
                                                <a class="card-link" data-toggle="collapse" href="#collapse_<?php echo $i; ?>" <?php if (!$here) { ?>style='color:white' <?php } ?>>
                                                    <div class="card-header">
                                                        <?php echo $i; ?>). <?php echo $clist['productdata']['product_name'] . ' - ' . $clist['attr_value_name']; ?>
                                                        <span class='float-right'>
                                                            Total: Rs.<?php echo $this->amount->toDecimal(($p_price * $p_qty), false) . " <span style='font-size:13px'>($p_price X $p_qty)</span>"; ?>
                                                        </span>
                                                    </div>
                                                </a>
                                                <?php if ($here) {
                                                ?>
                                                    <!-- <div id="collapse_<php echo $i; ?>" class="collapse" data-parent="#accordion"> -->
                                                        <div class="card-body"  >
                                                            <div class="row" >
                                                                <div class="col-md-6" >
                                                                <p class='mb-0'>Product Detail</p>
                                                                    <!-- <p class='mb-0' style="color:black !important;">Product Detail</p> -->

                                                                    <hr class='mt-0'>
                                                                    <div class="row" >
                                                                        <div class="col-6 col-md-6">
                                                                            <img src="<?php $path = json_decode($clist['productdata']['path']);
                                                                                        echo base_url($path[0]); ?>" width="100px" height="100px" alt="<?php echo $clist['productdata']['product_name']; ?>" title="<?php echo $clist['productdata']['product_name']; ?>">

                                                                        </div>
                                                                        <div class="col-6 col-md-6 p-0" style='font-size:0.8rem;'>
                                                                            <p class='mb-1'><b><?php echo $clist['productdata']['product_name'] . ' - ' . $clist['attr_value_name']; ?></b></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <p class='mb-0'>Price & qty</p>
                                                                    <hr class='mt-0'>
                                                                    <div class="col-md-12" style='font-size:0.8rem;'>
                                                                        <p class='mb-1'>Product Price: <b>Rs.<?php echo $this->amount->toDecimal($p_price); ?></b></p>
                                                                        <p class='mb-1'>Product qty: <b><?php $subtotal += $p_price * $p_qty;
                                                                                                        echo $p_qty . "(Qty)"; ?></b></p>

                                                                        <p>Total: <b>Rs.<?php $total += $subtotal;
                                                                                        echo $this->amount->toDecimal($subtotal, false); ?></b></p>

                                                                    </div>
                                                                </div>
                                                            </div>


                                                      </div>
                                                     <!--  </div> -->
                                                <?php } else { ?>
                                                    <div id="collapse_<?php echo $i; ?>" class="collapse" data-parent="#accordion">
                                                        <!-- <div class="card-body"> -->
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <!-- <h1>Product Detail</h1> -->
                                                                    <p class='mb-0'>Product Detail</p>
                                                                    <hr class='mt-0'>
                                                                    <div class="row">
                                                                        <div class="col-6 col-md-6">
                                                                            <img src="<?php $path = $clist['productdata']['path'];
                                                                                        echo file_url("$path"); ?>" width="100%" alt="<?php echo $clist['productdata']['product_name']; ?>" title="<?php echo $clist['productdata']['product_name']; ?>">
                                                                        </div>
                                                                        <div class="col-6 col-md-6 p-0" style='font-size:0.8rem;'>
                                                                            <p class='mb-1'>
                                                                            <h3><?php echo $clist['productdata']['product_name']; ?></h3>
                                                                            </p>
                                                                            <p class='mb-1'>Product Price: <b>Rs.<?php echo $this->amount->toDecimal($p_price); ?></b></p>
                                                                            <p class='mb-1'>Product qty: <b><?php $subtotal += $p_price * $p_qty;
                                                                                                            echo $p_qty . "(Qty)"; ?></b></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <h3 style='color:white'>Product Not Available in This Location</h3>
                                                                    <a href='<?php echo base_url("website/removeprod_cart/$key"); ?>' class="btn btn-success">
                                                                        <img src="<?php echo file_url("assets/images/delete.png") ?>" class="img-fluid" alt="delete" title="Remove Item" width="20px">
                                                                        <span style='line-height:20px;'>From Cart</span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="row mt-1">
                                                                <div class="col-md-8">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <hr />
                                                                    <h5>Total: Rs.<?php echo  $this->amount->toDecimal($subtotal, false) . "<span style='font-size:13px'>($p_price X $p_qty)</span>"; ?></h5>
                                                                </div>
                                                            </div>
                                                        <!-- </div> -->
                                                    </div>
                                                <?php } ?>
                                            </div><br />
                                    <?php }
                                    } ?>
                                    <div class="row mt-3" id="d_detail">
                                        <div class="col-md-12">
                                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                              
                                                <li class="nav-item">
                                                    <a class="nav-link active" id="delivery-tab" data-toggle="tab" href="#delivery" role="tab" aria-controls="delivery" aria-selected="true">Delivery</a>
                                                </li>
                                                <!-- <li class="nav-item">
                                                    <a class="nav-link active" id="pickup-tab" data-toggle="tab" href="#pickup" role="tab" aria-controls="pickup" aria-selected="true">Pickup</a>
                                                </li> -->
                                                <input type="hidden" name="delivery_type" id="delivery_type" value="pickup">
                                            </ul>
                                            <div class="tab-content" id="myTabContent">
                                                <div class="tab-pane fade " id="pickup" role="tabpanel" aria-labelledby="pickup-tab">
                                                    <h6 class="mt-2">Pickup Address</h6>
                                                    <hr>

                                                    <p>Address :- <?php echo $shopdetails['shop_address'] . " , " . $shopdetails['districtname'] . "\n" . $shopdetails['statename'] . " - " . $shopdetails['pincode'] ?> </p>
                                                    <p>Contact No. :- <?php echo $shopdetails['mobile']; ?></p>
                                                    <br><br><br><br> <br><br><br><br>
                                                </div>

                                                <div class="tab-pane fade show active" id="delivery" role="tabpanel" aria-labelledby="delivery-tab">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <b>
                                                                <p class='mb-1'>Add Delivery Details</p>
                                                            </b>
                                                            <hr class="mt-1">
                                                        </div>
                                                        <div class="col-md-12 near_section">
                                                            <?php
                                                            if (!empty($addresslist)) { ?>
                                                                <div class="row mb-3">
                                                                    <?php foreach ($addresslist as $addres) {

                                                                    ?>
                                                                        <div class="col-md-4">
                                                                                <div class="decore">
                                                                              <p><span class='add_editter' data-address='<?php echo $addres['address']; ?>' data-pincode='<?php echo $addres['pincode']; ?>' data-addid='<?php echo $addres['id']; ?>' data-toggle="modal" data-target="#myModal"></span></p>
                                                                              <label for="<?php echo $addres['id']; ?>">
                                                                                        <p><input type="radio" class='address_id' name='address_id' data-address='<?php echo $addres['address']; ?>' data-contact='<?php if(empty($addres['mobileNo'])){echo $addres['mobile_no']; }else{echo $addres['mobileNo'];} ?>' data-pincode='<?php echo $addres['pincode']; ?>' data-district='<?php echo $addres['district']; ?>' data-state='<?php echo $addres['state']; ?>' value='<?php echo $addres['id']; ?>' id="<?php echo $addres['id']; ?>"></p>
                                                                                        <p>Address :- <?php echo $addres['address'];?></p>
                                                                                        <p>District :- <?php echo $addres['district_name']; ?></p>
                                                                                        <p>State :- <?php echo $addres['state_name']; ?></p>
                                                                                        <p>Pincode :- <?php echo $addres['pincode'];?></p>
                                                                                        <p>Contact No. :- <?php if(empty($addres['mobileNo'])){echo $addres['mobile_no']; }else{echo $addres['mobileNo'];} ?></p>
                                                                                        
                                                                                        <input type="hidden"  class="selected" name="select[]" value="0">
                                                                                        <input type="hidden" class="address" name="address[<?= $clist['id']; ?>]" value="<?php echo $addres['address']; ?>" required>
                                                                                        <input type="hidden" class="mobile_no" name="mobile_no[<?= $clist['id']; ?>]" value="<?php if(empty($addres['mobileNo'])){echo $addres['mobile_no']; }else{echo $addres['mobileNo'];} ?>" required>
                                                                                        <input type="hidden" class="pincode" name="pincode[<?= $clist['id']; ?>]" value="<?php echo $addres['pincode']; ?>" required>
                                                                                        <input type="hidden" class="district" name="district[<?= $clist['id']; ?>]" value="<?php echo $addres['district']; ?>" required>
                                                                                        <input type="hidden" class="state" name="state[<?= $clist['id']; ?>]" value="<?php echo $addres['state']; ?>" required>
                                                                                    </label> 
                                                                              <!-- <label for="<?php echo $addres['id']; ?>">
                                                                                        <p><input type="radio" class='address_id' name='address_id' data-address='<?php echo $addres['address']; ?>' data-contact='<?php echo $addres['contact']; ?>' value='<?php echo $addres['id']; ?>' id="<?php echo $addres['id']; ?>"></p>
                                                                                        <p>Address :- <?php echo $addres['address']; ?></p>
                                                                                        <p>District :- <?php echo $addres['district']; ?></p>
                                                                                        <p>state :- <?php echo $addres['state']; ?></p>
                                                                                        <p>Pincode :- <?php echo $addres['pincode']; ?></p>
                                                                                        <p>Contact No. :- <?php echo $addres['contact']; ?></p>
                                                                                    <span class="btn btn-sm btn-primary"><input type="radio" name='false_radio_<?= $clist['id']; ?>' class="select" value="1" required>Select</span>
                                      						                            <input type="hidden"  class="selected" name="select[]" value="0">
                                                                                        <input type="hidden" class="address" name="address[<?= $clist['id']; ?>]" value="<?php echo $addres['address']; ?>" required>
                                                                                        <input type="hidden" class="pincode" name="pincode[<?= $clist['id']; ?>]" value="<?php echo $addres['pincode']; ?>" required>
                                                                                        <input type="hidden" class="district" name="district[<?= $clist['id']; ?>]" value="<?php echo $addres['district']; ?>" required>
                                                                                        <input type="hidden" class="state" name="state[<?= $clist['id']; ?>]" value="<?php echo $addres['state']; ?>" required>

                                                                                    </label> -->
                                                                                </div>
                                                                            </div>
                                                                    <?php } ?>

                                                                </div>
                                                            <?php } ?>
                                                            <!-- <div class="col-md-4">
                                                                                <div class="decore">
                                                                                    <a data-toggle="modal" data-target="#expModal" data-cust_id="<?php echo $customerdata['id']; ?>" class="text-center text-success add_address"><i class="fas fa-plus-square"></i>Add New Address</a>
                                                                                </div>
                                                                    </div> -->
                                                            <div class="row" style="font-size: 0.8rem;">
                                                                <div class="col-md-3">
                                                                    <p class='mb-1'>State : <span class="text-danger">*</span></p>
                                                                    <select name="delivery_state" id="state" class="form-control">
                                                                        <option value="">-- Select State --</option>
                                                                        <?php if (!empty($statelist)) {
                                                                            foreach ($statelist as $list) { ?>
                                                                                <option value="<?php echo $list['id']; ?>"><?php echo $list['name']; ?></option>
                                                                        <?php }
                                                                        } ?>
                                                                    </select>
                                                                    <!-- <input type="text" class='form-control' name='delivery_state' id='state' value='' placeholder="Enter State" required> -->
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <p class='mb-1'>District : <span class="text-danger">*</span></p>
                                                                    <select name="delivery_district" id="district" class="form-control">
                                                                        <option value="">-- Select District --</option>

                                                                    </select>
                                                                    <!-- <input type="text" maxlength='6' class='form-control' name='delivery_district' value='' id='pincode' placeholder="Enter District" required> -->
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <p class='mb-1'>Pincode : <span class="text-danger">*</span></p>
                                                                    <input type="text" maxlength='6' class='form-control' name='delivery_pincode' value='' id='pincode' placeholder="Enter Pincode">
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <p class='mb-1'>Contact No : </p>
                                                                    <input type="text" maxlength='12' class='form-control contact' id='contact' name='delivery_mobileno' value="<?php echo $customerdata['buytimemobileno'] ?>" placeholder="Contact No.">

                                                                </div>
                                                                <div class="col-md-12">
                                                                    <p class='mb-1'>Address : <span class="text-danger">*</span></p>
                                                                    <textarea name="delivery_address" id='address' class='form-control address' placeholder="Enter Delivery Address"><?php echo $customerdata['cust_address'] ?></textarea>
                                                                </div>
                                                                <!-- <input type="hidden" name='cart_id' value="<?php echo $clist['id']; ?>">
                                                            <input type="hidden" name='subtotal' value="<?php echo ($subtotal); ?>"> -->
                                                            </div>
                                                            <br><br><br><br> <br><br><br><br>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>


                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class='col-md-3 card p-3 sticky'>
                            <h3>Grand Total</h3>
                            <hr />
                            <p style='font-size:15px;font-weight:600'>Product Total: Rs<?php echo $this->amount->toDecimal($total) ?></p>
                            <p style='font-size:15px;font-weight:600'>Delivery Charge: Rs<?php echo $total_dcharge ?></p>
                            <p style='font-size:25px;font-weight:600'>Rs <?php echo $this->amount->toDecimal($total + $total_dcharge) . '<span style="font-size:13px;"></span>'; ?></p>
                            <?php $memberid = $customerdata['member_id'];
                            if ($total != 0 && $getcheckout) {
                                if ($memberid != 0) { ?>
                                    <!-- <span><input type="checkbox" id="wallet_pay" data-memberid="<?php echo $memberid; ?>" data-total="<?php echo $total; ?>"> <i style="font-size:15px;">Redeem from Wallet</i></span>
                                    <div id="wallet">
                                    </div> -->
                                <?php } ?>
                                <fieldset class='scheduler-border'>
                                    <p class='mb-1'>Payment Method</p>
                                    <hr class='m-1'>
                                    <?php foreach($pmethod as $val){
                                        if($val['id'] == 1 && $val['active_status'] ==1){?>
                                    <label for="online_payment"><input type="radio" name="payment_method" id="online_payment" value='1' required> Online Payment</label>
                                      <?php  }elseif($val['id'] == 2 && $val['active_status'] ==1){ ?>
                                    <label for="cod_payment"><input type="radio" name="payment_method" id="cod_payment" value='0' required> C.O.D (Cash On Delivery)</label>
                                    <?php } } ?>
                                    <!-- <input type="radio" name="payment_method" id="wallet_payment" value='2' required> -->
                                </fieldset>
                                <button class='btn btn-success' id="checkout" type='submit'>CHECKOUT</button>
                            <?php } ?>
                        </div>
                </form>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
    </div>
    <div class="modal fade" id="expModal">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Address</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <form action="<?php echo base_url('website/add_custaddress'); ?>" method="POST">
                        <label for="add_state">State <span class="text-danger">*</span></label>
                        <input type="text" name='state' id='add_state' class="form-control" readonly>
                        <label for="add_district">District <span class="text-danger">*</span></label>
                        <input type="text" name='district' id='add_district' class="form-control" readonly>
                        <label for="pincode_new" class="mt-3">Pincode <span class="text-danger">*</span></label>
                        <input type="text" maxlength="6" name='pincode' id='add_pincode' class="form-control" readonly>
                        <label for="address_new">Address <span class="text-danger">*</span></label>
                        <textarea type="text" name='address' class="form-control" required placeholder="Enter New Address"></textarea>
                        <label for="address_new">Contact No. <span class="text-danger">*</span></label>
                        <input type="text" name='contact' class="form-control" placeholder="Enter Contact No.">
                        <input type="hidden" name="cust_id" id='cust_id'>
                        <button type="submit" class="btn btn-secondary form-control mt-3">Add New Address</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<?php include 'bottom_section2.php'; ?>

<style>
    .dishide {
        display: none;
    }
</style>
<div id="PgFooter"><?php $this->load->view('website/bottom_section2'); ?></div>
<script>
    $(document).ready(function() {
        $('#wallet_payment').hide();
        setTimeout(function() {
            $('#msgpopup').click();
        }, 5000);
        //    setTimeout(function(){
        //     location.reload();
        //    },60000); 
        $('body').on('click', '#pickup-tab', function() {
            $('#delivery_type').val('pickup');
            $('#state').removeAttr('required', true);
            $('#district').removeAttr('required', true);
            $('#pincode').removeAttr('required', true);
            $('#contact').removeAttr('required', true);
        });
        $('body').on('click', '#delivery-tab', function() {
            $('#delivery_type').val('delivery');
            $('#state').attr('required', true);
            $('#district').attr('required', true);
            $('#pincode').attr('required', true);
            $('#contact').attr('required', true);
        });
        $('body').on('change', '#state', function() {
            var stateid = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/masterkey/ajax_getdistrict'); ?>",
                method: "POST",
                async: false,
                data: {
                    stateid: stateid
                },
                dataType: "json",
                success: function(data) {
                    //console.log(data);                  
                    $('#district').html(data);
                }
            });
        });
        $('body').on('click', '#online_payment', function() {
            $("#checkout").removeAttr('disabled', true);
        });
        $('body').on('click', '#cod_payment', function() {
            $("#checkout").removeAttr('disabled', true);
        });
        $('body').on('click', '#wallet_pay', function() {
            if (!$(this).is(':checked')) {
                //location.reload();
                var view = '';
                $('#wallet').html(view);
                $('#wallet_payment').removeAttr('checked', true);
                $('#online_payment').removeAttr('disabled', true);
                $('#cod_payment').removeAttr('disabled', true);
            } else {
                var member_id = $(this).data('memberid');
                $.ajax({
                    // url: "?php echo API_URL . "shoppingwalletamt" ?>",
                    method: "POST",
                    data: {
                        member_id: member_id
                    },
                    dataType: "json",
                    success: function(data) {
                        //console.log(data);
                        if (data.status == true) {
                            var view = '<input type="radio" class="from-control wallet_type" name="wallet_type" value="' + data.wallet1 + '" required>&nbsp;&nbsp;' + data.wallet1 + ' : ₹ ' + data.wallet1_amt + '<br>';
                            view += '<input type="radio" class="from-control wallet_type" name="wallet_type"  value="' + data.wallet2 + '" required>&nbsp;&nbsp;' + data.wallet2 + ' : ₹ ' + data.wallet2_amt + '<br>';
                            view += '<input type="radio" class="from-control wallet_type" name="wallet_type"  value="' + data.wallet3 + '" required>&nbsp;&nbsp;' + data.wallet3 + ' : ₹ ' + data.wallet3_amt + '<br>';
                            view += '<input type="radio" class="from-control wallet_type" name="wallet_type"  value="' + data.wallet4 + '" required>&nbsp;&nbsp;' + data.wallet4 + ' : ₹ ' + data.wallet4_amt + '<br>';
                            $('#wallet').html(view);
                            $('#online_payment').attr('disabled', true);
                            $('#cod_payment').attr('disabled', true);
                            $('#wallet_payment').attr('checked', true);
                        }
                    }
                });
            }
        });
        $('body').on('click', '.wallet_type', function() {
            var wallet_type = $(this).val();
            var member_id = $('#wallet_pay').data('memberid');
            var total = $('#wallet_pay').data('total');

            $.ajax({
                // url: "<php echo API_URL . "shoppingwalletamt" ?>",
                method: "POST",
                data: {
                    member_id: member_id
                },
                dataType: "json",
                success: function(data) {
                    if (data.status == true) {
                        if (data.wallet1 == wallet_type) {
                            if (data.wallet1_amt < total) {
                                $("#checkout").attr('disabled', true);
                                alert("Your " + wallet_type + " Bal is low .Pls select other payment option !!");
                            } else {
                                $("#checkout").removeAttr('disabled', true);
                            }
                        } else if (data.wallet2 == wallet_type) {
                            if (data.wallet2_amt < total) {
                                $("#checkout").attr('disabled', true);
                                alert("Your " + wallet_type + " Bal is low .Pls select other payment option !!");
                            } else {
                                $("#checkout").removeAttr('disabled', true);
                            }
                        } else if (data.wallet3 == wallet_type) {
                            if (data.wallet3_amt < total) {
                                $("#checkout").attr('disabled', true);
                                alert("Your " + wallet_type + " Bal is low .Pls select other payment option !!");
                            } else {
                                $("#checkout").removeAttr('disabled', true);
                            }
                        } else if (data.wallet4 == wallet_type) {
                            if (data.wallet4_amt < total) {
                                $("#checkout").attr('disabled', true);
                                alert("Your " + wallet_type + " Bal is low .Pls select other payment option !!");
                            } else {
                                $("#checkout").removeAttr('disabled', true);
                            }
                        }
                    }
                }
            });
        });
        // $('body').on('click', '#o_wallet', function(){
        //     $(this).attr('checked',true);
        //     $('#s_wallet').removeAttr('checked',true);
        // });
        function address_edit(that) {
            var id = $(that).data('id');
            var add = $("#address_" + id).removeClass('seg-disabled');
            $("#address_" + id).removeAttr('readonly');
            // var dist = $("#district_"+id).removeClass('seg-disabled');
            // $("#district_"+id).removeAttr('readonly');
            // var state = $("#state_"+id).removeClass('seg-disabled'); 
            // $("#state_"+id).removeAttr('readonly');       
        }

        $('body').on('click touch', '.address_id', function() {
            if ($('#address').attr('readonly') == 'readonly') {
                $(this).prop('checked', false);
                $(this).closest('#d_detail').find('.address').removeAttr('readonly');
                $(this).closest('#d_detail').find('.contact').removeAttr('readonly');
                $(this).closest('#d_detail').find('.pincode').removeAttr('pincode');
                $(this).closest('#d_detail').find('.state').removeAttr('state');
                $(this).closest('#d_detail').find('.district').removeAttr('district');
            } else {
                var value = $(this).val();
                var address = $(this).data('address');
                var contact = $(this).data('contact');
                var pincode = $(this).data('pincode');
                var state = $(this).data('state');
                var district = $(this).data('district');

                $(this).closest('#d_detail').find('.address').val(address);
                $(this).closest('#d_detail').find('.address').prop('readonly', true);
                $(this).closest('#d_detail').find('.contact').val(contact);
                $(this).closest('#d_detail').find('.contact').prop('readonly', true);
                $('#pincode').val(pincode);
                $('#state').val(state);
                $('#state').trigger('change');   

                $('#district').val(district);   
            }

            // if ($('#address').attr('readonly') == 'readonly') {
            //     $(this).prop('checked', false);
            //     $(this).closest('#d_detail').find('.address').removeAttr('readonly');
            //     $(this).closest('#d_detail').find('.contact').removeAttr('readonly');
            // } else {
            //     var value = $(this).val();
            //     var address = $(this).data('address');
            //     var contact = $(this).data('contact');

            //     $(this).closest('#d_detail').find('.address').val(address);
            //     $(this).closest('#d_detail').find('.address').prop('readonly', true);
            //     $(this).closest('#d_detail').find('.contact').val(contact);
            //     $(this).closest('#d_detail').find('.contact').prop('readonly', true);
            // }
        });
        // $('body').on('click', '#check', function() {
        //     var d_pincode = $('#delivery_pincode').val();
        //     //alert(d_pincode);
        //     $.ajax({
        //         url: "<?php echo base_url("website/check_pincode"); ?>",
        //         type: "POST",
        //         data: {
        //             d_pincode: d_pincode
        //         },
        //         dataType: "json",
        //         success: function(data) {
        //             console.log(data);
        //             if (data) {
        //                 $('#delivery_date').val(data.exp_delivery);
        //                 $('#delivery_rate').val(data.delivery_price);
        //                 $('#charge').html('Rs.' + data.delivery_price);
        //                 $('#pincode').val(d_pincode);
        //                 $('#d_detail').removeClass('dishide');
        //                 $('#check_msg').addClass('dishide');
        //             } else {
        //                 $('#check_msg').removeClass('dishide');
        //                 $('#d_detail').addClass('dishide');
        //             }
        //         }
        //     });
        // });

        $('body').on('click', '.add_editter', function() {
            var address = $(this).data('address');
            var pincode = $(this).data('pincode');
            var addid = $(this).data('addid');

            $('#address_new').val(address);
            $('#pincode_new').val(pincode);
            $('#cust_address_id').val(addid);
        });
        $('body').on('click', '.add_address', function() {
            var pincode = $(this).data('pincode');
            var state = $(this).data('state');
            var district = $(this).data('district');
            var cust_id = $(this).data('cust_id');

            $('#add_state').val(state);
            $('#add_district').val(district);
            $('#add_pincode').val(pincode);
            $('#cust_id').val(cust_id);
        });
        //    $('body').on('keyup','.district',function(){
        //     var column = 'district';
        //     var id = $(this).data('addresid');
        //     var value = $(this).val();

        //     $.ajax({
        //         type:"POST",
        //         url:"<?php //echo base_url("website/update_address"); 
                        ?>",
        //         data:{column:column,value:value,id:id},
        //         success: function(data){

        //         }
        //     });
        //   });
        // $('body').on('change', '#state', function() {
        //     var state = $(this).val();
        //     $.ajax({
        //         type: "POST",
        //         url: "<?php //echo base_url("website/getall_zoneoption"); 
                            ?>",
        //         data: {
        //             state: state
        //         },
        //         success: function(data) {
        //             $('#zone').html(data);
        //         }
        //     });
        // });

        $('body').on('keyup', '#pincode', function() {
            if ($(this).val().length == 6) {
                var pincode = $(this).val();
                var state = $('#state').val();
                var district = $('#district').val();
                $.ajax({
                    url: "<?php echo base_url('admin/masterkey/ajax_checkpincode'); ?>",
                    method: "POST",
                    async: false,
                    data: {
                        pincode: pincode
                    },
                    dataType: "JSON",
                    success: function(data) {
                        console.log(data);
                        if ((data.state_id != '42926') || (data.state_id != '13783')) {
                            // alert("Invalid Pincode !! Please Enter Correct Pincode In Bihar/Jharkand.");
                            // $('#pincode').val('');
                            $('#checkout').attr('disabled', '');
                        } else {
                            alert("good number");
                        }
                    }
                });


            }

        });
    });
</script>
</body>

</html>