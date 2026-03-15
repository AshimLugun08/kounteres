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
                                        <tr class="flora">
                                            <th>#</th>
                                            <th>Category</th>
                                            <th>Subcategory</th>
                                            <th>Lowcategory</th>
                                            <th>Brand</th>
                                            <th>P-code</th>
                                            <th>Product</th>
                                            <th>Attribute</th>
                                            <th>Demand Qty.</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($enq_product)) {
                                            $i = 0;
                                            foreach ($enq_product as $list) {
                                                $i++;
                                                $atta_value = json_decode($list['attr_value']);
                                                if (is_array($atta_value)) {
                                                    $name_array = getattr_name($atta_value, $this);
                                                    $attrval_name_comb = implode(' X ', $name_array);
                                                } else {
                                                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                                                    $attrval_name_comb = $attrvalue_data['name'];
                                                }
                                        ?>

                                                <tr class="<?php //if($i%2==1){echo 'table-dark';} else echo 'table-warning';
                                                            ?> ">
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['catname']; ?></td>
                                                    <td><?php echo $list['subcatname']; ?></td>
                                                    <td><?php echo $list['lowcatname']; ?></td>
                                                    <td><?php echo $list['brand']; ?></td>
                                                    <td><?php echo $list['pcode']; ?></td>
                                                    <td><?php echo $list['product_name']; ?></td>
                                                    <td><?php echo $attrval_name_comb; ?></td>
                                                    <td><?php echo $list['qty']; ?></td>
                                                    <td><?php echo $list['remark']; ?></td>

                                                </tr>
                                        <?php }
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
<?php if (!empty($enq_product)) { ?>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border bg-primary">
                        <div class="card-title"><?php echo "Create Purchase Response"; ?></div>
                    </div>
                    <?php if (empty($responselist)) { ?>
                        <div class="card-body flora">
                            <form action="<?php echo base_url('adminpanel/purchase/saveresponse'); ?>" method="POST" id="tempform">
                                <div class="row">
                                    <label class="col-sm-12 col-md-1 col-form-label">P.R No. <span class="text-danger">*</span> </label>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" name="p_r_no" id="p_r_no" class="form-control" value="SM-PR/<?php echo rand(111111, 999999); ?>" readonly style="cursor: not-allowed;">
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
                                    <label class="col-sm-12 col-md-1 col-form-label">Customer <span class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" value="<?php echo $enq['shopname'] ?>" class="form-control" readonly style="cursor: not-allowed;">
                                            <input type="hidden" name="cust_id" id="customer" value="<?php echo $enq['shop_id'] ?>">
                                            <input type="hidden" name="enquiry_id" value="<?php echo $enq['id'] ?>">
                                            <input type="hidden" name="supplier_id" value="<?php echo $enq['supplier_id'] ?>">

                                        </div>
                                    </div>
                                    <label class="col-sm-12 col-md-1 col-form-label"> Mobile <span class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="text" name="mobile" id="mobile" value="<?php echo $enq['mobile'] ?>" class="form-control" readonly style="cursor: not-allowed;">
                                        </div>
                                    </div>
                                    <label class="col-sm-12 col-md-1 col-form-label"> Transport Chrg. <span class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <input type="number" name="trans_chrg" id="trans_chrg" value="" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="gst"> GST Rate(%) <span class="text-danger">*</span></label>
                                            <select id="gst" name="gst" class="form-control">
                                                <option value=""> Select Gst </option>
                                                <?php if (!empty($gst)) {
                                                    foreach ($gst as $data) { ?>
                                                        <option value="<?php echo $data['rate']; ?>"><?php echo $data['gst_name']; ?></option>
                                                <?php }
                                                } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <input type="radio" name="gsttype" class="gsttype" value='CGST' <?php if ($enq['shop_state'] == $shop['state_id']) {
                                                                                                            echo 'checked';
                                                                                                        } else {
                                                                                                            echo 'style="cursor: not-allowed;"';
                                                                                                        } ?>><b>CGST <span id="cvalue"> @ 0%</span> <br>&nbsp;&nbsp;SGST<span id="svalue">@ 0%</span></b><br>
                                        <input type="radio" name="gsttype" class="gsttype" value="IGST" <?php if ($enq['shop_state'] != $shop['state_id']) {
                                                                                                            echo 'checked';
                                                                                                        } else {
                                                                                                            echo 'style="cursor: not-allowed;"';
                                                                                                        } ?>><b>IGST<span id="ivalue"> @ 0%</span></b>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="tax"> Tax <span class="text-danger">*</span></label>
                                        <select name="tax" id="tax" class="form-control">
                                            <option value="exclude">Excluding Tax</option>
                                            <option value="include">Including Tax</option>
                                        </select>
                                    </div>
        
                                    <div class="clearfix"></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <hr>
                                    </div>
                                </div>
                                <div class="row pt-2">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-responsive">
                                            <thead>
                                                <tr class="flora">
                                                    <th>#</th>
                                                    <th>P-code</th>
                                                    <th>Product</th>
                                                    <th>Attribute</th>
                                                    <th>Qty.</th>
                                                    <th>B.V</th>
                                                    <th>MRP</th>
                                                    <th>Base Price</th>
                                                    <th>Rate</th>
                                                    <th>Gst Amount</th>
                                                    <th>Taxable</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($enq_product)) {
                                                    $i = 0;
                                                    foreach ($enq_product as $list) {
                                                        $i++;
                                                        $atta_value = json_decode($list['attr_value']);
                                                        if (is_array($atta_value)) {
                                                            $name_array = getattr_name($atta_value, $this);
                                                            $attrval_name_comb = implode(' X ', $name_array);
                                                        } else {
                                                            $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                                                            $attrval_name_comb = $attrvalue_data['name'];
                                                        }
                                                     ?>
                                                        <tr class="<?php //if($i%2==1){echo 'table-dark';} else echo 'table-warning'; 
                                                                    ?> ">
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $list['pcode']; ?><input type="hidden" name="pcode[]" value="<?php echo $list['pcode'];  ?>"></td>
                                                            <td><?php echo $list['product_name']; ?><input type="hidden" name="product_id[]" value="<?php echo $list['product_id'];  ?>"></td>
                                                            <td><?php echo $attrval_name_comb; ?><input type="hidden" name="attr_value[]" value='<?php echo $list['attr_value'];  ?>'></td>
                                                            <td><input type="number" name="qty[]" class="qty" value="<?php echo $list['qty'];  ?>" required></td>
                                                            <td><input type="text" name="bv[]" class="bv" value="<?php echo $list['bv']; ?>" required></td>
                                                            <td><input type="text" name="mrp[]" class="mrp" value="<?php echo $list['mrp']; ?>" readonly></td>
                                                            <td><input type="text" name="base_price[]" class="base_price" value="<?php echo $list['base_price']; ?>" readonly></td>
                                                            <input type="hidden" name="gstrate[]" class="gstrate" required>
                                                            <input type="hidden" name="gstvalue[]" class="gstvalue" required>
                                                            <td><input type="text" name="rate[]" class="rate" value="" required></td>
                                                            <td class="gst_detail"></td>
                                                            <td><input type="text" name="taxable[]" class="taxable" required></td>
                                                            <td><input type="text" name="amount[]" class="amount" required></td>

                                                        </tr>
                                                <?php }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <hr>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <input type="submit" class="btn btn-primary btn-sm" name="purchase" value="Send Response" style="font-size:16px;">
                            </form>
                        </div>
                    <?php } else { ?>
                        <div class="card-body">
                            <h3 class="text-center">Purchase Response Created :- <?php echo $responselist['p_r_no']; ?></h3>

                        </div>
                    <?php  } ?>
                </div>

            </div>
        </div>
    </div>
</section>
<?php } ?>
<?php function getattr_name($array, $e)
{
    if (!empty($array)) {
        $name_array = array();
        foreach ($array as $arr) {
            $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
            $name_array[] = $attrvalue_data['name'];
        }
        return $name_array;
    }
} ?>
<script>
    $(document).ready(function(e) {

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

    });
</script>