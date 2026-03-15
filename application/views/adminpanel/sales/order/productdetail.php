<style>
.decore {
    padding: 8px;
    border: 1px solid black;
    border-radius: 5px;
    background-color: whitesmoke;
    box-shadow: 1px 1px 8px grey;
}
</style>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary">

                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>#</th>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Product Quantity</th>
                                <th>Product Attribute</th>
                                <th>Price</th>
                                <th>Unit price</th>
                                <th>Disc. amt</th>
                                <th>Tax (inc.GST)</th>
                                <th>Total Price</th>
                            </tr>
                            <?php if(!empty($orderdetails)){ $i=0;
                               foreach($orderdetails as $o_details){ $i++;
                               ?>
                            <!-- Get table tr for the product -->
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $o_details['pcode'];?></td>
                                <td><?php echo ucfirst($o_details['productname']);?></td>
                                <td><?php echo $o_details['quantity'];?></td>

                               <?php  $prdon_qty=$o_details['price'] * $o_details['quantity'];
                               if($o_details['discount'] != 0){
                                      $discount=$o_details['discount']/100;
                               }else{
                                      $discount= 0;
                               }
                                      $gst_amt= round($prdon_qty - ($prdon_qty * (100 / (100 + ($o_details['gst_rate']*100)))),2);
                                      $net_price =  $prdon_qty - $gst_amt;
                                      $unit_price = ($prdon_qty - $gst_amt)/(1-$discount );
                                      $dis_amt= $gst_amt + $unit_price - $prdon_qty;
//                                       GST Amount = Original Cost – (Original Cost * (100 / (100 + GST% ) ) )
// Net Price = Original Cost – GST Amount
                                ?>
                                <td><?php echo $o_details['attr_value_name']; ?></td>
                                <td><?php echo $o_details['price'];?></td>
                                <td><?php echo round($unit_price,2) ?></td>
                                <td><?php echo round($dis_amt,2) ?></td>
                                <td><?php echo round($gst_amt,2) ?></td>
                                <td><?php echo ($o_details['price']*$o_details['quantity']);?></td>
                            </tr>
                            <?php } } ?>
                        </table>
                    </div>
<small>here unit price, tax (inc. gst), discount amt acc. shiprocket panel</small>
                </div>
            </div>
            <!-- orderproducts -->

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary">
                        <!-- <h3 class="card-title">Send Delivery Boy</h3> -->
                    </div>

                    <div class="card-body">
                        <div class="row">
                    <div class="col-md-12">
                                <p>Payment Status:
                                    <?php if($orderlist['payment_status']=='1') { echo "<b class='text-success'>Paid</b>"; }else{ echo "<b class='text-danger'>Not Paid</b>";} ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label>Delivery Charge :</label>
                                <input type="text" class="form-control"
                                    value="<?php echo $orderlist['delivery_rate'];  ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Order Total :</label>
                                <input type="text" class="form-control" value="<?php echo $orderlist['order_total'] ?>"
                                    readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Payment mode :</label>
                                <input type="text" class="form-control"
                                    value="<?php if($orderlist['payment_method']=='0') { echo "C.O.D"; }elseif($orderlist['payment_method']=='1'){ echo "online";}elseif($orderlist['payment_method']=='2'){ echo "Wallet";} ?>"
                                    readonly>
                            </div>
                               </div><br><hr>
                        <!-- <h5>Select Delivery Boy Name</h5> -->
                        <!-- <h5>Order Status</h5><hr> -->
                        <?php echo form_open_multipart('adminpanel/sales/sendtoshiprocket'); ?>
                        <div class="row">
                            <div class="col-md-8">
                                <label> Order Status:</label>
                                <select class="form-control" name="order_status" id="order_status"
                                    data-order_id="<?php echo $orderlist['id'] ?>" required>
                                    <option>--Select Status--</option>
                                    <?php if(!empty($allstatus)){ 
                                        foreach($allstatus as $status){ ?>
                                    <option value="<?php echo $status['value']; ?>"
                                        <?php if($orderlist['delivery_status']==$status['value']){ echo "selected"; }; ?>>
                                        <?php echo $status['name'];  ?></option>
                                    <?php }  } ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <!-- <button class="btn btn-sm btn-success" id="upd_status">Update Status</button> -->
                            </div>
                        </div><br>
                        <br>
                        <div class="row">
                            <div class="col-md-8">
                                <label> Total Weight:</label>
                                <input class="form-control" type="number" step="0.001" min="0.50" name="weight"
                                    placeholder="Enter total weight (in kg)" required>

                            </div>
                            <!-- <div class="col-md-4">
                                <small style="color:black">(Max. 3 digits after decimal place)
                                    Note: The minimum chargeable weight is 0.50 Kg</small>
                              
                            </div> -->
                        </div>
                        <div class="col-md-12">
                            <p>(Max. 3 digits after decimal place)
                                Note: The minimum chargeable weight is <b>0.50 Kg</b>

                            </p>
                        </div>
                        <br><br>
                        <div class="row">
                            <div class="col-md-4">
                                <label> Length:</label>
                                <input class="form-control" type="number" step="0.001" min="0.50" name="length"
                                    placeholder="Enter Length" required>

                            </div>
                            <div class="col-md-4">
                                <label> breath:</label>
                                <input class="form-control" type="number" step="0.001" min="0.50" name="breath"
                                    placeholder="Enter breath">

                            </div>
                            <div class="col-md-4">
                                <label> Height:</label>
                                <input class="form-control" type="number" step="0.001" min="0.50" name="height"
                                    placeholder="Enter Height">
                            </div>

                        </div>
                        <div class="col-md-12">
                            <p>Note: Dimensions should be in <b>centimeters (cm) only</b> & values should be greater
                                than 0.50 cm.
                            </p>
                        </div>
                        <hr>
                        <label> Pickup Address:</label>
                        <div class="row">
                            <?php foreach($pickup as $vl){ ?>
                            <div class="col-md-4">
                                <div class="decore">
                                    <p><span class='add_editter'></span></p>
                                    <label for="<?php echo $addres['id']; ?>">
                                        <p><input type="radio" class='address_id'
                                                name='pickup_location' value="<?=  $vl['pickup_location'] ?>">
                                                <?=  $vl['pickup_location'] ?> </p>
                                        <p><?=  $vl['address'] ?> ,<?=  $vl['address_2'] ?> ,<?=  $vl['city'] ?>
                                            ,<?=  $vl['state'] ?> ,<?=  $vl['country'] ?>-<?=  $vl['pin_code'] ?> </p>
                                        <p><?=  $vl['name'] ?> ,<?=  $vl['phone'] ?> <br><?=  $vl['email'] ?> </p>
                                        
                                    </label>
                                </div>
                            </div>
                            <?php } ?>
                            <!-- <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title"></h5>
                                        <p class="card-text"></p>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <div class="row">
                            <!-- <div class="col-md-8"> -->
                            <!-- <label>Order Status :</label>
                                <input type="hidden" name="order_id" id="order_id" value="<php echo
                                $orderdetails[0]['order_id']; ?>">
                                <select class="form-control" name="delivery_id" id="delivery_id">
                                    <php if(!empty($current_delivery)){ ?>
                                    <option><php echo $current_delivery['name']; ?></option>
                                    <php    }else{ ?>
                                    <option>--Select Delivery Boy--</option>
                                    <php } ?>
                                    <php if(!empty($stafflist)){ 
                                        foreach($stafflist as $status){ ?>
                                    <option value="<php echo $status['id']; ?>"><php echo $status['name'];  ?>
                                    </option>
                                    <php }  } ?>
                                </select>
                            </div> -->
                            <!-- <div class="col-md-4">
                                <button class="btn btn-sm btn-success" id="upd_status">Send</button>
                            </div> -->
                            <!-- </div>
                        <div class="row"> -->
                            <!-- <div class="col-md-8">
                                <input type="hidden" name="order_id" id="order_id" value="<php echo
                                $orderdetails[0]['order_id']; ?>">
                                <select class="form-control" name="delivery_id" id="delivery_id">
                                    <php if(!empty($current_delivery)){ ?>
                                    <option><php echo $current_delivery['name']; ?></option>
                                    <php    }else{ ?>
                                    <option>--Select Delivery Boy--</option>
                                    <php } ?>
                                    <php if(!empty($stafflist)){ 
                                        foreach($stafflist as $status){ ?>
                                    <option value="<php echo $status['id']; ?>"><php echo $status['name'];  ?>
                                    </option>
                                    <php }  } ?>
                                </select>
                            </div> -->
                            <!-- <div class="col-md-4">
                                <button class="btn btn-sm btn-success" id="upd_status">Send</button>
                            </div> -->
                            <!-- </div> -->

                            <!-- <hr>
                                <div class="row"> -->
                            <br><br>
                   
                            <!-- <div class="col-md-6">
                                    <label>Paid Amount :</label>
                                    <input type="text" class="form-control" value="<?php echo $orderlist['order_total'];  ?>" readonly>
                                </div> -->

                        </div><br>
                        <div class="row">
                            <div class="col-md-8">
                                <a href='<?php echo base_url("admin/sales/waybill/".$order_id); ?>' target="_blank"
                                    class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover"
                                    data-placement="top" data-content="Print Bill">
                                    <i class='fas fa-print'></i>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <input name="order_iid" value="<?= $order_id ?>" type="hidden">
                                <button class='btn btn-success btn-sm hoverable' data-container="body"
                                    data-toggle="popover" data-placement="top" data-content="Send to ShipRocket">Send to
                                    ShipRocket
                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-8">

                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-sm btn-success" id="upd_status">Only Update Status <i
                                        class="fa fa-hand-o-up" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <?php echo form_close(); ?>




                        <!-- <?php //if(empty($orderlist['wallet'])){ ?>
                                    <div class="col-md-6">
                                    <label>Paid Amount :</label>
                                    <input type="text" class="form-control" value="<?php //echo $orderlist['order_total'];  ?>" readonly>
                                </div>
                                 <?php //}else{ ?>
                                    <div class="col-md-12 mt-2">
                                <b>Amount To Paid  :</b><hr>
                                    </div>
                                <div class="col-md-6">
                                    <label>Use wallet :</label>
                                    <input type="text" class="form-control" value="<?php //echo $orderlist['wallet']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label><?php  //echo $orderlist['wallet']; ?>:</label>
                                    <input type="text" class="form-control" value="<?php //echo $orderlist['order_total'];  ?>" readonly>
                                </div>
                                <?php //} ?> -->

                    </div>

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
    // $('body').on('click', '#upd_status', function() {
    //     var delivery_id = $('#delivery_id').val();
    //     var order_id = $('#order_id').val();
    //     alert(delivery_id);
    //     $.ajax({
    //         url: "<?php echo base_url('admin/sales/upd_ordstatus') ?>",
    //         method: "POST",
    //         data: {
    //             delivery_id: delivery_id,
    //             order_id: order_id
    //         },
    //         dataType: "JSON",
    //         success: function(data) {
    //             console.log(data);
    //             if (data == '0') {

    //             } else {
    //                 location.reload();
    //             }
    //         }
    //     });
    // });
    $('body').on('click', '#upd_status', function() {
        var order_status = $('#order_status').val();
        var order_id = $('#order_status').data('order_id');
        // alert(order_status)
        // alert(order_id)


        $.ajax({
            url: "<?php echo base_url('admin/sales/upd_ordstatus') ?>",
            method: "POST",
            data: {
                order_id: order_id,
                status: order_status
            },
            dataType: "JSON",
            success: function(data) {
                console.log(data);
                if (data == '0') {
                    location.reload();
                } else {
                    location.reload();
                }
            }
        });
    });


});
</script>