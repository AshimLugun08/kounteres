<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Order Product Detail</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table data-table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Product</th>
                                    <th>Attribute</th>
                                    <th>Qty.</th>
                                    <th>MRP</th>
                                    <th>Rate</th>
                                    <th>GST</th>
                                    <th>Taxable</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($purchaseorderdetail)) {
                                    $i = 0;
                                    foreach ($purchaseorderdetail as $list) {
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
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $list['product_name']; ?></td>
                                            <td><?php echo $attrval_name_comb; ?></td>
                                            <td><?php echo $list['qty'] ?></td>
                                            <td><?php echo $list['mrp']; ?></td>
                                            <td><?php echo $list['rate']; ?></td>
                                            <td><?php echo $list['gstvalue']; ?></td>
                                            <td><?php echo $list['taxable']; ?></td>
                                            <td><?php echo $list['amount']; ?></td>
                                        </tr>
                                <?php }
                                }
                                function getattr_name($array, $e)
                                {
                                    if (!empty($array)) {
                                        $name_array = array();
                                        foreach ($array as $arr) {
                                            $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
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

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Order Payment Detail</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($purchaseorder)) { ?>
                            <h5>Amount Details</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Gross Amount :</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['gross_amt'] ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Round Off :</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['round_off'] ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Transport Charge :</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['transport'] ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Total Amount :</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['total'] ?>" readonly>
                                </div>
                            </div>
                            <hr>
                        <?php } ?>
                        <?php if (!empty($purchaseorder)) {?>
                            <h5> Transaction Details </h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label>Bank Name</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['bankname'] ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label>IFSC Code :</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['ifsc'] ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label>Account Number:</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['acc_no'] ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label>Transaction Id:</label>
                                    <input type="text" class="form-control" value="<?php echo $purchaseorder['txn_id'] ?>" readonly>
                                </div>
                                <div class="col-md-6 mt-2 mb-2">
                                    <label>Image:</label>
                                    <img src="<?php echo file_url($purchaseorder['img_path']); ?>" alt="image not upload !" class="img-fluid" style="width: 200px; height:200px;">
                                </div>
                            </div>
                            <hr>
                        <?php } ?>
                        <div class="row">
                            <?php if ($purchaseorder['status'] == '1') { ?>
                                <div class="col-md-3 col-6 mb-2">
                                <?php if(!empty($purchaseorder['remark'])){ echo "<p>Description : ".$purchaseorder['remark']."</p>"; } ?>
                                    <button class="btn btn-block btn-success">Order Approved <i class="fas fa-check-circle"></i></button>

                                </div>
                            <?php } elseif ($purchaseorder['status'] == '2') { ?>
                                <div class="col-md-12 mb-2">
                                    <textarea id="remark" name="remark" class="form-control" maxlength="100" placeholder="Description (Optional)...."></textarea>
                                </div>
                                <div class="col-md-3 col-6 mb-2">
                                    <form action="<?php echo base_url('admin/purchase/order_approve') ?>" method="POST" onsubmit="return checkapproveform()">
                                        <input type="hidden" name="po_id" value="<?php echo $purchaseorder['id']; ?>">
                                        <input type="hidden" class="remark" name="remark">
                                        <button type="submit" class="btn btn-sm btn-success">Order Approve <i class="fas fa-check-circle"></i></button>
                                    </form>
                                </div>
                                <div class="col-md-3 col-6 mb-2">
                                <form action="<?php echo base_url('admin/purchase/order_reject') ?>" method="POST" onsubmit="return checkrejectform()">
                                    <input type="hidden" name="po_id" value="<?php echo md5($purchaseorder['id']); ?>">
                                    <input type="hidden" class="remark" name="remark">
                                    <button type="submit" class="btn btn-sm btn-danger">Order Reject <i class="fas fa-ban"></i></button>
                                </form>
                                </div>
                            <?php } elseif ($purchaseorder['status'] == '3') { ?>
                                <div class="col-md-3 col-6 mb-2">
                                    <?php if(!empty($purchaseorder['remark'])){ echo "<p>Description : ".$purchaseorder['remark']."</p>"; } ?>
                                    <button class="btn btn-sm btn-danger">Order Rejected <i class="fas fa-ban"></i></button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function(e) {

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
        $('body').on('keyup','#remark',function(){
            var remark=$(this).val();
            if(remark!=''){
                $('.remark').val(remark);
            }

        });


    });

    function checkapproveform() {
        if (!confirm("You want to approve this order !\r\n once approved you can't change !!")) {
            return false;
        }

    }
</script>