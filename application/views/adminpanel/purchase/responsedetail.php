<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><?php echo $title; ?></h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table data-table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sl No</th>
                                            <th>P-Code</th>
                                            <th>Product</th>
                                            <th>Attribute</th>
                                            <th>Quantity</th>
                                            <th>MRP</th>
                                            <th>Rate</th>
                                            <th>GST</th>
                                            <th>taxable</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($responsedetail)) {
                                            $i = 0;
                                            foreach ($responsedetail as $list) {
                                                $i++;
                                                $atta_value = json_decode($list['attr_value']);
                                                //echo PRE;print_r($atta_value);die;
                                                $name_array = getattr_name($atta_value, $this);
                                                $attrval_name_comb = implode(' X ', $name_array);
                                        ?>
                                                <tr class="<?php //if($i%2==1){echo 'table-dark';} else echo 'table-warning';
                                                            ?> ">
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['pcode']; ?></td>
                                                    <td><?php echo $list['product_name']; ?></td>
                                                    <td><?php echo $attrval_name_comb; ?></td>
                                                    <td><?php echo $list['qty']; ?></td>
                                                    <td><?php echo $list['mrp']; ?></td>
                                                    <td><?php echo $list['rate']; ?></td>
                                                    <td><?php if ($responselist['gsttype'] == 'IGST') {
                                                            echo "IGST : " . ($list['gstrate'] * 100) . "% : " . $list['gstvalue'];
                                                        } else {
                                                            echo "CGST : " . (($list['gstrate'] * 100) / 2) . "% : " . ($list['gstvalue'] / 2) . "<br> SGST : " . (($list['gstrate'] * 100) / 2) . "% : " . ($list['gstvalue'] / 2);
                                                        } ?>
                                                    </td>

                                                    <td><?php echo $list['taxable']; ?></td>
                                                    <td><?php echo $list['amount']; ?></td>


                                                </tr>
                                        <?php }
                                        } function getattr_name($array,$e){  
                                            if(!empty($array)){
                                                $name_array = array();
                                                foreach($array as $arr){
                                                    $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                                                    $name_array[] = $attrvalue_data['name'];
                                                }
                                                return $name_array;
                                            }
                                        }

                                        ?>

                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
</section>
<?php if(!empty($responsedetail)){ ?>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border bg-primary">
                        <div class="card-title"><?php echo 'Purchase Order'; ?></div>
                    </div>
                    <?php if (empty($purchaseorderlist)) { ?>
                  
                    <div class="card-body flora">
                        <form action="<?php echo base_url('adminpanel/purchase/savepurchaseorder'); ?>" method="POST" id="tempform">
                            <div class="row">
                                <label class="col-sm-12 col-md-1 col-form-label">P. O. No. <span class="text-danger">*</span> </label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="p_o_no" id="p_o_no" class="form-control" value="SM-PO/<?php echo rand(111111,999999); ?>" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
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
                            <div class="row">
                                <label class="col-sm-12 col-md-1 col-form-label">Supplier<span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" value="<?php echo $responselist['supplier_name']; ?>" class="form-control" readonly style="cursor: not-allowed;">
                                        <input type="hidden" name="supplier_id" id="supplier_id" value="<?php echo $responselist['supplier_id'];   ?>">
                                        <input type="hidden" name="response_id" id="response_id" value="<?php echo $responselist['id'];   ?>">
                                        <input type="hidden" name="gsttype" id="gsttype" value="<?php echo $responselist['gsttype'];   ?>">
                                    </div>
                                </div>
                                <label class="col-sm-12 col-md-1 col-form-label"> Mobile <span class="text-danger">*</span></label>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <input type="text" name="mobile" id="mobile" value="<?php echo $responselist['supplier_mobile'] ?>" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row pt-2">
                                <div class="col-md-12 table-responsive">
                                    <?php $this->load->view('adminpanel/purchase/responsetemp'); ?>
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="transport">Transport Chrg. <span class="text-danger">*</span> </label>
                                        <input type="number" name="transport" id="transport" value="<?php echo $responselist['transport'] ?>" class="form-control" readonly style="cursor: not-allowed;">

                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="total"> Total Amount </label>
                                        <input type="text" name="total" id="total" class="form-control" readonly style="cursor: not-allowed;">
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <h5> Payment Details </h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="bank">Bank<span class="text-danger">*</span></label>
                                        <select name="bank_id" id="bank_id" class="form-control" required>
                                            <option>-- Select Bank --</option>
                                            <?php if (!empty($banklist)) {
                                                foreach ($banklist as $bank) { ?>
                                                    <option value="<?php echo $bank['id']; ?>" <?php if ($bank['id'] == $shopdetails['bank_id']) {
                                                                                                    echo 'selected';
                                                                                                } ?>><?php echo $bank['name']; ?></option>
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
                                        <label for="tnx_id"> Transaction ID<span class="text-danger">*</span></label>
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
                    <?php } else {?>
                        
                        <div class="card-body text-center">
                            <h3 class="">Purchase order Created :- <?php echo $purchaseorderlist['p_o_no']; ?></h3>
                            <?php if($purchaseorderlist['status']=='1'){ ?>
                                <button class="btn btn-sm btn-success">Order Request Approved <i class="fas fa-check-circle"></i></button>
                                <?php if(!empty($purchaseorderlist['remark'])){ echo "<h6 class='text-success'> Description : ".$purchaseorderlist['remark']."</h6>"; } ?>
                            <?php }elseif($purchaseorderlist['status']=='2'){ ?>
                                <button class="btn btn-sm btn-warning">Verification Pending <i class="fas fa-clipboard-list"></i></button>
                                <?php  echo "<h6 class='text-warning'> Description : Payment Verification in Process.....</h6>"; ?>
                            <?php }elseif($purchaseorderlist['status']=='3'){ ?>
                               
                                <button class="btn btn-sm btn-danger">Order Request Reject <i class="fas fa-ban"></i></button>
                                <?php if(!empty($purchaseorderlist['remark'])){ echo "<h6 class='text-danger'> Description : ".$purchaseorderlist['remark']."</h6>"; } ?>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } ?>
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
                        status: status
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
            var transport = Number($('#transport').val());
            $('#gross_amt').val(ttl);
            var total = Math.round(temp_total);
            var round = (total - ttl).toFixed(2);
            $('#total').val(total + transport);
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