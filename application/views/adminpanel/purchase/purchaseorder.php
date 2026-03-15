<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border bg-primary">
                        <div class="card-title"><?php echo 'Purchase Order'; ?></div>
                    </div>

                  
                    <div class="card-body flora">
                        <form action="<?php echo base_url('adminpanel/purchase/savepurchaseorder'); ?>" method="POST" enctype="multipart/form-data" id="tempform">
                            <div class="row dishide">
                                <label class="col-sm-12 col-md-1 col-form-label">Date <span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="date" name="date" id="date" value="<?php echo date('Y-m-d') ?>" max="<?php echo date('Y-m-d'); ?>" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label">Time <span class="text-danger">*</span> </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="time" id="time" class="form-control" value="<?php echo date("H:m") ?>" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row dishide">

                                <label class="col-sm-12 col-md-1 col-form-label">Supplier<span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="hidden" name="supplier_id" id="supplier_id" value="<?php echo $supplier['id']; ?>">
                                        <!-- <input type="hidden" name="response_id" id="response_id" value="<?php echo $responselist['id'];   ?>"> -->
                                        <input type="hidden" name="gsttype" id="gsttype" value="<?php if($supplier['district_id']==$shopdetails['district_id']) { echo 'CGST'; } else{ 'IGST'; }?>">
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Mobile <span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="mobile" id="mobile" value="<?php echo $supplier['mobile']; ?>" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                            </div>
                            <h5> Supplier Details</h5><hr>
                            <p><b>Supplier :-</b><?php echo $supplier['name']; ?></p>
                            <p><b>Contect :-</b><?php echo $supplier['mobile']; ?></p>
                            <p><b>Bank Name :-</b><?php $bankid=$supplier['bank_id'];  echo $banklist[$bankid]['name']; ?></p>
                            <p><b>IFSC Code :-</b><?php echo $supplier['ifsc']; ?></p>
                            <p><b>Account No. :-</b><?php echo $supplier['acc_no']; ?></p><hr>
                            <div class="row">
                                        <div class="col-md-2 prodoption">
                                             <div class="form-group">
                                                  <label for="product_id">Product(Item) <span class="text-danger">*</span></label>
                                                  <select name="product_id" id="product_id" class="form-control">
                                                       <option value=""> Select Product </option>
                                                       <?php if (!empty($product)) {
                                                            foreach ($product as $pro) { ?>
                                                                 <option value="<?php echo $pro['id'] ?>"><?php echo $pro['product_name'] ?></option>
                                                       <?php  } } ?>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <label for="attr_value">Product Attribute<span class="text-danger">*</span></label>
                                             <select name="attr_value" id="attr_value" class="form-control">
                                                  <option value=""> Select Product Attribute </option>
                                             </select>
                                        </div>
                                        <div class="col-md-2 dishide">
                                             <div class="form-group">
                                                  <label for="maincat_id">Category <span class="text-danger">*</span></label>
                                                  <select name="cat_id" id="maincat_id" class="form-control">
                                                       <option value=""> Select Main Category </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2 dishide">
                                             <div class="form-group">
                                                  <label for="subcat_id">Sub Category <span class="text-danger">*</span></label>
                                                  <select name="subcat_id" id="subcat_id" class="form-control">
                                                       <option value=""> Select Sub Category </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2 dishide">
                                             <div class="form-group">
                                                  <label for="lowcat_id">Low Category <span class="text-danger">*</span></label>
                                                  <select name="lowcat_id" id="lowcat_id" class="form-control">
                                                       <option value=""> Select Low Category </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2 dishide">
                                             <div class="form-group">
                                                  <label for="brand_id">Brand <span class="text-danger">*</span></label>
                                                  <select name="brand_id" id="brand_id" class="form-control">
                                                       <option value=""> Select Category Brand </option>
                                                  </select>
                                             </div>
                                        </div>
                                        <div class="col-md-2 dishide">
                                             <div class="form-group">
                                                  <label for="hsn">HSN code<span class="text-danger">*</span></label>
                                                  <input type="number" step="any" class="form-control" name="hsn" id="hsncode" placeholder="HSN Code">
                                             </div>
                                        </div>
                                        <div class="col-md-2 dishide">
                                             <div class="form-group">
                                                  <label for="bv">b.v<span class="text-danger">*</span></label>
                                                  <input type="number" step="any" class="form-control" name="bv" id="bv" placeholder="">
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="mrp"> MRP <span class="text-danger">*</span></label>
                                                  <input type="number" step="any" name="mrp" id="mrp" max='' class="form-control" readonly>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="rate"> Disc. Price <span class="text-danger">*</span></label>
                                                  <input type="number" step="any" name="rate" id="rate" max='' class="form-control" readonly>
                                             </div>
                                        </div>
                                        <div class="col-md-2">
                                             <div class="form-group">
                                                  <label for="qty"> Qty.<span class="text-danger">*</span></label>
                                                  <input type="number" name="qty" id="qty" max='' class="form-control" placeholder="Enter Quantity !">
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
                                        <input type="hidden" name="batch_no" id="batch_no">
                                        <div class="col-md-1 text-center">
                                             <div class="form-group pt-10 mt-10">
                                                  <input type="button" class="btn btn-primary btn-sm" name="" id="addbutton" value="Add to cart" style="font-size:16px;">
                                             </div>
                                        </div>
                                        <div class="clearfix"></div>
                                   </div>
                            <div class="row pt-2">
                                <div class="col-md-12 table-responsive">
                                    <?php $this->load->view('adminpanel/purchase/ordertemp'); ?>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="gross_amt"> Gross Amount </label>
                                        <input type="text" name="gross_amt" id="gross_amt" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="round"> Round Off </label>
                                        <input type="text" name="round" id="round" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <!-- <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="transport">Transport Chrg. <span class="text-danger">*</span> </label>
                                        <input type="number" name="transport" id="transport" value="<?php //echo $responselist['transport'] ?>" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div> -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="total"> Total Amount </label>
                                        <input type="text" name="total" id="total" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <h5> Add Payment Details </h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="bank">Bank<span class="text-danger">*</span></label>
                                        <select name="bank_id" id="bank_id" class="form-control" required>
                                            <option>-- Select Bank --</option>
                                            <?php if (!empty($banklist)) {
                                                foreach ($banklist as $bank) { ?>
                                                    <option value="<?php echo $bank['id']; ?>" <?php if ($bank['id'] == $shopdetails['bank_id']) { echo 'selected'; } ?>><?php echo $bank['name']; ?></option>
                                            <?php } } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="acc_no"> Account No.<span class="text-danger">*</span></label>
                                        <input type="text" name="acc_no" id="acc_no" value="<?php echo $shopdetails['acc_no']; ?>" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="ifsc">IFSC Code<span class="text-danger">*</span></label>
                                        <input type="text" name="ifsc" id="ifsc" value="<?php echo $shopdetails['ifsc']; ?>" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="tnx_id">Transaction ID<span class="text-danger">*</span></label>
                                        <input type="text" name="txn_id" id="txn_id" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="image">Attach Image <span class="text-muted"> (If Any)</span></label>
                                        <input type="file" name="image" id="image" accept="image/*" class="form-control-file">
                                    </div>
                                </div>
                                <div class="col-md-3" id="dis_img">
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <input type="submit" class="btn btn-primary btn-sm" name="purchase_order" value="Purchase Order" style="font-size:16px;">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .dishide{
        display:none;
    }
</style>
<script>
    $(document).ready(function(e) {
        resetAmount();

        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
        });
        $('.my_checker').change(function() {
            var pid = $(this).val();
            var status = $(this).is(':checked');
            //console.log(status);

            if (status == true) {
                var prompt = confirm('Please Confirm Do You Really Want to Plublish Product');
            } else if (status == false) {
                var prompt = confirm('Please Confirm Do You Really Want to Unpublish Product');
            }
            if (prompt) {
                $.ajax({
                    url: "<?php echo base_url('admin/product/publishproduct'); ?>",
                    method: "POST",
                    data: {
                        id: pid,
                        status:status
                    },
                    success: function(data) {
                        location.reload();
                    }
                });
            } else {
                if (status) {
                    $(this).prop('checked', false);
                } else {
                    $(this).prop('checked', true);
                }
                return false;
            }
        });
        $('#product_id').change(function(){
               var pro_id = $(this).val();
               $.ajax({
                    url: "<?php echo base_url('admin/inventory/ajax_getproddata') ?>",
                    method: "POST",
                    data: {
                         pro_id: pro_id
                    },
                    dataType: 'JSON',
                    success: function(data) {
                         $('#maincat_id').html(data.cat);
                         $('#subcat_id').html(data.subcat);
                         $('#lowcat_id').html(data.lowcat);
                         $('#brand_id').html(data.brand);
                         $('#attr_value').html(data.attr);
                         $('#hsncode').val(data.hsn);  
                    }
               });
          });
          $('#attr_value').change(function() {
               var attr_value = $(this).val();
               var pid = $('#product_id').val();
             
               $.ajax({
                    url: "<?php echo base_url('admin/purchase/ajax_getstockdetail') ?>",
                    method: "POST",
                    data: {
                         pid:pid,
                         attr_value:attr_value,
                    },
                    dataType: 'JSON',
                    success: function(data) {
                        //console.log(data);
                         $('#gst').val(data.gstrate);  
                         $('#mrp').val(data.mrp);
                         $('#rate').val(data.store_price);
                         $('#tax').val(data.tax);
                         $('#batch_no').val(data.batch_no);
                         $('#bv').val(data.bv);
                         $('#tax').val(data.tax);


   
                    }
               });
          });
          $('#addbutton').click(function() {

                $.ajax({
                    url: "<?php echo base_url('admin/purchase/ordertemp') ?>",
                    method: "POST",
                    data: $('#tempform').serialize(),
                    success: function(data){
                        console.log(data);
                        $('#ordertemp').html(data);
                        var ga = $('#temp_total').val();
                        $('#gross_amt').val(ga);
                        //console.log(data);
                        resetAmount();
     location.reload();
                    }
                });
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

                    gst_detail = "<p> IGST : " + gst * 100 + "% : " + gstvalue + "</p>"
                } else {

                    gst_detail = "<p> CGST : " + (gst * 100) / 2 + "% : " + gstvalue / 2 + "<br> SGST : " + (gst * 100) / 2 + "% : " + gstvalue / 2 + "</p>"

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
        $('body').on('click', '#del_btn', function() {
            var id = $(this).attr('aria-qty');
            var table = "gd_inventory_purchase";
            console.log(table);
            var check = myConfirm();
            if (check) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('admin/inventory/delete_rec') ?>",
                    data: {
                        id: id,
                        table: table
                    },
                    success: function(data) {
                        alert(data);
                    }

                });
            }
            location.reload();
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
        /********  To delete temp ********/
        $('body').on('click', '.delete-temp', function() {
            var id = $(this).val();
            var table = $(this).data('table');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url('admin/purchase/deletetemp') ?>",
                data: {
                    id: id,
                    table: table
                },
                success: function(data) {
                    alert(data);
                    location.reload('admin/purchase/purchaseenquiry/');
                }
            });
        });
        var table=$('.data-table').DataTable({
			scrollCollapse: true,
			autoWidth: false,
			responsive: true,
			columnDefs: [{
				targets: "no-sort",
				orderable: false,
			}],
			"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
			"language": {
				"info": "_START_-_END_ of _TOTAL_ entries",
				searchPlaceholder: "Search"
			},
		});	        

    });
</script>