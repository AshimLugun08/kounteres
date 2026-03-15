<style>
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none; 
    margin: 0; 
}
input[type=number] {
    -moz-appearance:textfield;
}

</style>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <ol>
                    <b>NOTE :-</b>
                    <li>Enter the customer details.</li>
                    <li>Scan the product or choose from list and press Enter Key.</li>
                    <li>Enter Qty. and press Enter Key to add product in list.</li>
                    <li>Choose Payment Option.</li>
                    <li>Click on Save & Print Button for Save.</li>
                </ol>
                <div class="card">
                    <div class="card-header with-border bg-primary">
                        <div class="card-title"><?php echo 'Direct Order'; ?></div>
                    </div>
                    <div class="card-body flora">
                        <form action="<?php echo base_url('adminpanel/shop/savedirectorder'); ?>" method="POST" enctype="multipart/form-data" id="tempform">
                            <div class="row dishide">
                                <div class="col-md-3">
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Date <span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="date" name="date" id="date" value="<?php echo date('Y-m-d') ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Time <span class="text-danger">*</span> </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="time" id="time" class="form-control" value="<?php echo date("H:i") ?>" required>
                                    </div>
                                </div>
                                <input type="hidden" name="shop_id" id="shop_id" value="<?php echo $shopdetails['id']; ?>">
                                <div class="clearfix"></div>
                            </div>
                            <h5>Customer Detail</h5>
                            <hr>
                            <div class="row">
                                <!-- <div class="col-md-3">
                                    <div class="form-group">
                                        <label class=" col-form-label">Member ID <span class="text-muted">(Optional)</span></label>
                                        <input type="text" name="member" class="form-control" id="member" placeholder="Enter Member Id" value="">
                                        <div id="member_resp"></div>
                                        <input type="hidden" name="member_id" class="form-control" id="member_id" value="0">
                                    </div>
                                </div> -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class=" col-form-label">Mobile No.<span class="text-danger">*</span></label>
                                        <input type="number" name="cust_mob" class="form-control" pattern="[0-9]{10}" title="Enter Only 10 Digit Number !!" id="cust_mob" placeholder="Enter Customer Mobile No." required>
                                        <div id="mob_resp"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class=" col-form-label">Name<span class="text-danger">*</span></label>
                                        <input type="text" name="cust_name" class="form-control" id="cust_name" placeholder="Enter Customer Name" value="" required>
                                        <input type="hidden" name="cust_id" id="cust_id" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class=" col-form-label">Email<span class="text-muted">(Optional)</span></label>
                                        <input type="text" name="cust_email" class="form-control" id="cust_email" placeholder="Enter Customer Email" value="">
                                    </div>
                                </div>

                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-2 border-right">
                                    <div class="form-group">
                                        <label for="barcode">Barcode<span class="text-danger">*</span></label><br>
                                        <input type="text" id="barcode" class="form-control" placeholder="Scan Product">
                                    </div>
                                </div>
                                <div class="col-md-2 prodoption">
                                    <div class="form-group">
                                        <label for="product_id">Product(Item) <span class="text-danger">*</span></label><br>
                                        <select name="product_id" id="product_id" class="form-control">
                                            <option value=""> Select Product </option>
                                            <?php if (!empty($product)) {
                                                foreach ($product as $pro) { ?>
                                                    <option value="<?php echo $pro['id'] ?>"><?php echo  $pro['product_name']; ?></option>
                                            <?php }
                                            } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label for="attr_value">Product Attribute<span class="text-danger">*</span></label>
                                    <select name="attr_value" id="attr_value" class="form-control">
                                        <option value=""> Select Product Attribute </option>
                                    </select>
                                </div>
                                <div class="col-md-2" style="display:none">
                                    <label for="attr_value" style="display:none">Batch No.<span class="text-danger">*</span></label>
                                    <select name="batch_no" id="batch_no" style="display:none" class="form-control">
                                        <option value="0" disabled> Select Batch </option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="qty">Avl. Qty.<span class="text-danger">*</span></label>
                                        <input type="number" name="avl_qty" id="avl_qty" value="0" class="form-control" placeholder="Enter Quantity !" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="qty"> Qty.<span class="text-danger">*</span></label>
                                        <input type="number" name="qty" id="qty" value="1" max='' class="form-control" placeholder="Enter Quantity !">
                                    </div>
                                </div>

                                <div class="col-md-2 dishide">
                                    <div class="form-group">
                                        <label for="rate">MRP <span class="text-danger">*</span></label>
                                        <input type="number" step="any" name="mrp" id="mrp" max='' class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2 dishide">
                                    <div class="form-group">
                                        <label for="rate">Price <span class="text-danger">*</span></label>
                                        <input type="number" step="any" name="rate" id="rate" max='' class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2 dishide">
                                    <div class="form-group">
                                        <label for="profit">Profit <span class="text-danger">*</span></label>
                                        <input type="number" step="any" name="profit" id="profit" max='' class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2 dishide">
                                    <div class="form-group">
                                        <label for="gst">gst<span class="text-danger">*</span></label>
                                        <input type="number" step="any" class="form-control" name="gstrate" id="gst" placeholder="">
                                    </div>
                                </div>
                                <div class="col-md-2 dishide">
                                    <div class="form-group">
                                        <label for="gst">tax<span class="text-danger">*</span></label>
                                        <input type="text" step="any" class="form-control" name="tax" id="tax" placeholder="">
                                    </div>
                                </div>
                                <div class="col-md-1 text-center">
                                    <div class="form-group pt-10 mt-10">
                                        <input type="button" class="btn btn-primary btn-sm" name="" id="addbutton" value="Add" style="font-size:16px;">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div id="pro_detail">

                                    </div>
                                </div>

                                <div class="clearfix"></div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="total"> Total Amount </label>
                                        <input type="text" name="total" id="total" class="form-control" readonly="true" style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group dishide">
                                        <label for="gross_amt"> Gross Amount </label>
                                        <input type="text" name="gross_amt" id="gross_amt" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group dishide">
                                        <label for="round"> Round Off </label>
                                        <input type="text" name="round" id="round" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                            </div>

                            <div class="row pt-2">
                                <div class="col-md-12 table-responsive" id="directtemp">
                                    <?php $this->load->view('adminpanel/shop/directtemp'); ?>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <hr>
                            <h5>Choose Payment Method</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select name="payment_method" id="payment_method" class="form-control" required>
                                            <option value="" selected disabled>-- Select Payment Method --</option>
                                            <option value="Cash">Cash</option>
                                            <option value="UPI">UPI</option>
                                            <option value="Debit/Credit Card">Debit/Credit Card</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="payment_id" id="payment_id" placeholder="Payment ID" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <textarea name="payment_detail" id="payment_detail" placeholder="Payment Detail" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cod_payment"><input type="radio" name="payment_method" id="cash_payment" value='cash' required>&nbsp;&nbsp;Cash</label><br>
                                        <label for="online_payment"><input type="radio" name="payment_method" id="online_payment" value='online' required>&nbsp;&nbsp;UPI / Net Banking / Card </label>
                                        <div id="wallet"></div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div> -->
                            <hr>
                            <input type="submit" class="btn btn-success btn-sm" id="save" name="Save" value="Save & Print">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .dishide {
        display: none;
    }
    #addbutton:hover {
        color: #fff;
        background-color: #000 !important;
        border-color: #204d74 !important;
    }
    #addbutton:focus {
        color: #fff;
        background-color: #000 !important;
        border-color: #122b40 !important;
    }
</style>
<script>
    // $(document).on('keyup', function(e) {
    //     if(e.keyCode == 35) {
    //         $('#save').attr('type', 'submit');
    //         $('#save').trigger('click');
    //     }
    // });
    $(document).ready(function(e){
        $('#payment_id').hide();
        $('#payment_detail').hide();
        $('body').on('change','#payment_method',function(e){
            var payment_method=$(this).val();
            if(payment_method=='UPI' || payment_method=='Debit/Credit Card'){
                $('#payment_id').show();
                $('#payment_detail').show();
            }else if(payment_method=='Cash'){
                $('#payment_id').hide();
                $('#payment_detail').hide();
            }else{
                $('#payment_id').hide();
                $('#payment_detail').hide();
                checkwallet();
            }
        });
        $('#barcode').focus();
        resetAmount();
        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
        });
        $('#product_id').select2({
            theme: 'classic',
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Product --'
            }
        });

        $('#barcode').keydown(function(e) {
            if (e.keyCode === 13) {
                var barcode = $(this).val();
                $.ajax({
                    url: "<?php echo base_url('admin/shop/scanproduct') ?>",
                    method: "POST",
                    async: false,
                    data: {
                        barcode: barcode
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if(data != 0) {
                            $('#product_id').val(data.prod_id);
                            $('#product_id').trigger('change');
                            $('#attr_value').val(data.attr_value);
                            $('#attr_value').trigger('change');
                            var batch = $("#batch_no").prop("selectedIndex", 1);
                            $('#batch_no').trigger('change');
                            $('#barcode').val('');
                        } else {
                            alert("Invailid Barcode !!");
                            $('#barcode').val('');
                        }
                    }
                });
            }
        });
        // $('body').on('keyup', '#member', function() {
        //     if ($(this).val().length == '9') {
        //         var member = $(this).val();
        //         $.ajax({
        //             url: "<php echo API_URL . "getuserdetails" ?>",
        //             method: "POST",
        //             data: {
        //                 memberid: member
        //             },
        //             dataType: "json",
        //             success: function(data) {
        //                 if (data.status == true) {
        //                     $('#member_id').val(data.data.id);
        //                     $('#cust_name').val(data.data.name);
        //                     $('#cust_mob').val(data.data.mobile);
        //                     $('#cust_email').val(data.data.email);
        //                     $('#member_resp').html("<b class='text-success'>" + data.data.name + "&nbsp;&nbsp;<i class='fa fa-check-circle'></i></b>");
        //                     getwallet();
        //                 } else {
        //                     $('#member').val('');
        //                     $('#member_id').val('');
        //                     $('#member_resp').html("<b class='text-danger'>" + data.message + "&nbsp;&nbsp;<i class='fa fa-times'></i></b>");
        //                 }
        //             }
        //         });
        //     } else if($(this).val().length > '8'){
        //         alert("Invalid Member Id");
        //         $('#member_id').val('');
        //         $('#member_resp').html("<b class='text-danger'>Please Enter Correct Username</b>");
        //     }
        // });
        $('body').on('keyup', '#cust_mob', function() {
            if ($(this).val().length == '10') {
                var cust_mob = $(this).val();
                $.ajax({
                    // url: "<php echo API_URL . "getdetailsfrommobile" ?>",
                    method: "POST",
                    data: {
                        mobile: cust_mob
                    },
                    dataType: "json",
                    success: function(data) {
                        if (data.status == true) {
                            $('#member_id').val(data.data.id);
                            $('#member').val(data.data.username);
                            $('#cust_name').val(data.data.name);
                            $('#cust_email').val(data.data.email);
                            $('#mob_resp').html("<b class='text-success'>verified&nbsp;&nbsp;<i class='fa fa-check-circle'></i></b>");
                            $('#member_resp').html("<b class='text-success'>" + data.data.name + "&nbsp;&nbsp;<i class='fa fa-check-circle'></i></b>");
                            // getwallet();
                        } else {
                            $('#member').val('');
                            $('#member_id').val('');
                            $('#mob_resp').html("<b class='text-danger'>" + data.message + "&nbsp;&nbsp;<i class='fa fa-times'></i></b>");
                        }
                    }
                });
            } else if ($(this).val().length > '10') {
                alert("Invalid Mobile Number");
                $('#mob_resp').html("<b class='text-danger'>Please Enter Correct Mobile No.</b>");
            }

        });
        
        function getwallet() {
            var member_id = $('#member_id').val();
            var total = $('#total').val();
            $.ajax({
                // url: "<php echo API_URL."shoppingwalletamt" ?>",
                method: "POST",
                data: {
                    member_id: member_id
                },
                dataType: "json",
                success: function(data) {
                    console.log(data);
                    if (data.status == true) {
                        var view = '<option value="" selected disabled>-- Select Payment Method --</option><option value="Cash">Cash</option><option value="UPI">UPI</option><option value="Debit/Credit Card">Debit/Credit Card</option><option value="'+data.wallet1+'" data-walletamt="'+data.wallet1_amt+'">'+data.wallet1+' <b>[ Avl. Bal: '+data.wallet1_amt+' ]</b> </option><option value="'+data.wallet2+'" data-walletamt="'+data.wallet2_amt+'">'+data.wallet2+' <b>[ Avl. Bal: '+data.wallet2_amt+' ]</b> </option><option value="'+data.wallet3+'" data-walletamt="'+data.wallet3_amt+'">'+data.wallet3+' <b>[ Avl. Bal: '+data.wallet3_amt+' ]</b> </option><option value="'+data.wallet4+'" data-walletamt="'+data.wallet4_amt+'">'+data.wallet4+' <b>[ Avl. Bal: '+data.wallet4_amt+' ]</b> </option>';
                        $('#payment_method').html(view);
                    }
                }
            });
        }
        function checkwallet() {
            var total =Number($('#total').val());
            var wallet=$('#payment_method').val();
            var wallet_amount = Number($('#payment_method').find(':selected').attr('data-walletamt'));
            if (total > wallet_amount){
                $('#payment_method').val("");
                alert('Your '+wallet+' Amount is Insufficient. Choose Other Payement Method !!');
            }
        }

        $('#product_id').change(function() {
            var pro_id = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/inventory/ajax_getproddata') ?>",
                method: "POST",
                async: false,
                data: {
                    pro_id: pro_id
                },
                dataType: 'JSON',
                success: function(data) {
                    $('#attr_value').html(data.attr);
                }
            });
        });
        $('#attr_value').change(function() {
            var attr_value = $(this).val();
            var pid = $('#product_id').val();
            var shop_id = $('#shop_id').val();
            var member_id = $('#member_id').val();
            $.ajax({
                url: "<?php echo base_url('admin/shop/ajax_getstock') ?>",
                method: "POST",
                async: false,
                data: {
                    pid: pid,
                    attr_value: attr_value,
                    shop_id: shop_id,
                },
                dataType: 'JSON',
                success: function(data) {
                    if (data != "0") {
                        $('#batch_no').html(data);
                        getstock();
                    } else {
                        $('#batch_no').html('');
                        alert('Stock Not Available !!');
                        $('#barcode').focus();
                        resetFields();
                    }
                }
            });
            // var batch_no = $('#batch_no').val();
  
        });
        function getstock(){
        // $('#batch_no').change(function() {
            var attr_value = $('#attr_value').val();
            var pid = $('#product_id').val();
            var batch_no = $('#batch_no').val();
            var shop_id = $('#shop_id').val();
            // var member_id = $('#member_id').val();
            // alert(attr_value);
            // alert(pid);
            // alert(batch_no);
            // alert(shop_id);
            // alert(member_id);

            if ($('#cust_mob').val() != '') {
                $.ajax({
                    url: "<?php echo base_url('admin/shop/ajax_getstockdetail') ?>",
                    method: "POST",
                    async: false,
                    data: {
                        pid: pid,
                        attr_value: attr_value,
                        shop_id: shop_id,
                        batch_no: batch_no,

                    },
                    dataType: 'JSON',
                    success: function(data) {
                        if (data != "0") {
                            $('#gst').val(data.gstrate);
                            $('#mrp').val(data.mrp);
                            $('#tax').val(data.tax);
                            $('#batch_no').val(data.batch_no);
                            $('#profit').val(data.profit);
                            $('#tax').val(data.tax);
                            $('#avl_qty').val(data.quant);
                            if (member_id != 0) {
                                $('#rate').val(data.member_price);
                                $('#pro_detail').html('<b>MFD : ' + data.mfd + '</b><br><b>Expiry : ' + data.expiry + '</b><br><b>MRP : ' + data.mrp + '</b><br><b>Disc. Price : ' + data.member_price + '</b><br><b>Batch No. : ' + data.batch_no + '</b><br><b> Profit : ' + data.profit + '</b>');
                            } else {
                                $('#rate').val(data.online_price);
                                $('#pro_detail').html('<b>MFD : ' + data.mfd + '</b><br><b>Expiry : ' + data.expiry + '</b><br><b>MRP : ' + data.mrp + '<br><b>Batch No. : ' + data.batch_no + '</b><br><b> Profit : ' + data.profit + '</b></b><br><b>Disc. Price : ' + data.online_price + '</b>');
                            }
                            $('#qty').focus();
                            $('#addbutton').removeAttr('disabled', true);
                        } else {
                            $('#avl_qty').val('0');
                            $('#barcode').focus();

                        }
                    }
                });
            } else {
                alert("Please Enter Customer Detail First !!");
            }
        }
        // });
        $('#addbutton').click(function() {
            var qty=Number($('#qty').val());
            var avl_qty=Number($('#avl_qty').val());
            if ($('#cust_mob').val() != '') {
                if(qty <= avl_qty && qty > 0){
                $.ajax({
                    url: "<?php echo base_url('admin/shop/directtemp') ?>",
                    method: "POST",
                    async: false,
                    data: $('#tempform').serialize(),
                    success: function(data) {
                        if (data != '') {
                            $('#directtemp').html(data);
                            var ga = $('#temp_total').val();
                            $('#gross_amt').val(ga);
                            resetAmount();
                            resetFields();
                            $('#barcode').focus();
                        } else {
                            $('#barcode').focus();
                        }
                    }
                });
            }else{
                alert("Wrong Quantity!!");
                resetFields();
                $('#barcode').focus();
            }
            } else {
                alert("Please Enter Customer Detail First !!");
                resetFields();
                $('#barcode').focus();
            }
        });

        $('#gst').change(function() {
            var gst = Number(($(this).val()) * 100);
            var halfgst = Number(gst / 2);
            $('#cgst').val(halfgst);
            $('#igst').val(gst);
            $('#cvalue').html('@' + halfgst + '%');
            $('#svalue').html('@' + halfgst + '%');
            $('#ivalue').html('@' + gst + '%');
        });

        function myConfirm() {
            var result = confirm("Want to delete?");
            if (result == true) {
                return true;
            } else {
                return false;
            }
        }
        $('body').on('change', '.rate', function() {
            var rate = Number($(this).closest('tr').find('.rate').val());
            var qty = Number($(this).closest('tr').find('.qty').val());
            var gst = Number($('#gst').val());
            var tax = $('#tax').val();
            var gsttype = $('.gsttype').val();
            if (gst != '') {
                if (tax == 'include') {
                    var gst1 = Number(gst * 100);
                    var full_cost = Number(rate * qty);
                    var gstvalue = Number(full_cost - (full_cost * (100 / (100 + gst1))).toFixed(2));
                    var taxable = Number(full_cost - gstvalue.toFixed(2));
                    var amount = Number(taxable + gstvalue);
                } else {
                    var full_cost = Number(rate * qty);
                    var gstvalue = Number((full_cost * gst).toFixed(2));
                    var taxable = Number(full_cost);
                    var amount = Number(taxable + gstvalue);
                }
                if (gsttype == 'IGST') {
                    gst_detail = "<p> IGST : " + gst * 100 + "% : " + gstvalue + "</p>";
                } else {
                    gst_detail = "<p> CGST : " + (gst * 100) / 2 + "% : " + gstvalue / 2 + "<br> SGST : " + (gst * 100) / 2 + "% : " + gstvalue / 2 + "</p>";
                }
                $(this).closest('tr').find('.gst_detail').html(gst_detail);
                $(this).closest('tr').find('.taxable').val(taxable);
                $(this).closest('tr').find('.gstvalue').val(gstvalue);
                $(this).closest('tr').find('.amount').val(amount);
                $(this).closest('tr').find('.gstrate').val(gst);
            } else {
                alert("Please Enter Gst Value First !!");
                $(this).closest('tr').find('.rate').val();
            }

        });
        $('body').on('change', '.amount', function() {

        });
        /******** Rest Gross Amount ********/
        function resetAmount() {
            var temp_total = parseFloat($('#temp_total').val());
            var ttl = temp_total.toFixed(2);
            //var transport = Number($('#transport').val());
            $('#gross_amt').val(ttl);
            var total = Math.round(temp_total);
            var round = (total - ttl).toFixed(2);
            $('#total').val(total);
            $('#round').val(round);
        }
        /******** Rest Fields ********/

        function resetFields() {
            $('#product_id').val('').trigger('change');
            $('#attr_value').html('');
            $('#batch_no').html('');
            $('#pro_detail').remove();
            $('#avl_qty').val('');
            $('#qty').val('1');
            
        }
        /********  To delete temp ********/
        $('body').on('click', '.delete-temp', function() {
            var id = $(this).val();
            var table = $(this).data('table');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('admin/shop/deletetemp') ?>",
                data: {
                    id: id,
                    table: table
                },
                success: function(data) {
                    if (data != 0) {
                        $.ajax({
                            type: "POST",
                            url: "<?php echo base_url('admin/shop/directtemp') ?>",
                            data: {
                                id: id
                            },
                            success: function(data) {
                                $('#directtemp').html(data);
                                resetAmount();
                            }
                        });
                    }
                }
            });
        });
        $('#qty').on('keydown', function(e){
            if (e.keyCode === 13) {
                var qty = Number($(this).val());
                var avl_qty = Number($('#avl_qty').val());
                if(qty > avl_qty){
                    alert('Quantity Can Not Be Grater Than Available Qty Or Min. 1 !!');
                    $(this).val(avl_qty);
                    $('#qty').focus();
                } else {
                    var pid=$('#product_id').val();
                    var attr=$('#attr_value').val();
                    var batch_no=$('#batch_no').val();
                    var shop_id=$('#shop_id').val();
                    $.ajax({
                            type: "POST",
                            url: "<?php echo base_url('admin/shop/checktemqty') ?>",
                            data: {
                                pid: pid,
                                attr: attr,
                                batch_no: batch_no,
                                avl_qty: avl_qty,
                                shop_id: shop_id
                            },
                            success: function(data) {
                                if(data=='0'){
                                    $('#addbutton').trigger('click');
                                }else{
                                    alert('Already Maximum Qty Added !!');
                                    resetFields();
                                    $('#barcode').focus();
                                }
                            }
                        });

                }
            }
        });
        $('#qty').on('change', function(e) {
                var qty = Number($(this).val());
                var avl_qty = Number($('#avl_qty').val());
                if (qty > avl_qty) {
                    alert('Quantity Can Not Be Grater Than Available Qty Or Min. 1 !!');
                    $(this).val(avl_qty);
                    $('#qty').focus();
                } else {
                    var pid=$('#product_id').val();
                    var attr=$('#attr_value').val();
                    var batch_no=$('#batch_no').val();
                    var shop_id=$('#shop_id').val();
                    $.ajax({
                            type: "POST",
                            url: "<?php echo base_url('admin/shop/checktemqty') ?>",
                            data: {
                                pid: pid,
                                attr: attr,
                                batch_no: batch_no,
                                avl_qty: avl_qty,
                                shop_id: shop_id
                            },
                            success: function(data){
                                if(data=='0'){
                                    $('#addbutton').focus();
                                }else{
                                    alert('Already Maximum Qty Added !!');
                                    resetFields();
                                    $('#barcode').focus();
                                }
                            }
                        });

                }
        });
        var table = $('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }],
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
        });

    });
</script>