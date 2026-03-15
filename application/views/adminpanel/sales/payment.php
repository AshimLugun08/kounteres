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
                                <th>MRP</th>
                                <th>Online Price</th>                                                         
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
                                <td><?php echo $o_details['attr_value_name'];?></td>
                                <td><?php echo $o_details['mrp'];?></td>
                                <td><?php echo $o_details['online_price'];?></td>
                            </tr>                                                           
                            <?php } ?>
                            <?php } ?>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Order Payment Detail</h3>
                    </div>
                    <div class="card-body">
                    <h5>Order Status</h5><hr>
                            <div class="row">
                            <div class="col-md-8">
                                <select class="form-control" name="order_status" id="order_status" data-order_id="<?php echo $orderlist['id'] ?>">
                                    <option>--Select Status--</option>
                                    <?php if(!empty($allstatus)){ 
                                        foreach($allstatus as $status){ ?>
                                        <option value="<?php echo $status['value']; ?>" <?php if($orderlist['delivery_status']==$status['value']){ echo "selected"; }; ?>><?php echo $status['name'];  ?></option>
                                    <?php }  } ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-sm btn-success" id="upd_status">Update Status</button>
                            </div>
                        </div><hr>
                            <h5>Amount Details</h5>
                            <hr>
                            <div class="row">
                            <div class="col-md-12 mt-2">
                                    <p>Payment Status:  <?php if($orderlist['payment_status']=='1') { echo "<b class='text-success'>Paid</b>"; }else{ echo "<b class='text-danger'>Not Paid</b>";} ?></p>
                            </div>
                            <div class="col-md-6 mt-2">
                                    <label>Order Total :</label>
                                </div> 
                                <div class="col-md-6 mt-2">
                                    <input type="text" class="form-control" value="<?php echo $orderlist['order_total'] ?>" readonly>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label>Payment mode :</label>
                                </div>
                                <div class="col-md-6 mt-2">

                                    <input type="text" class="form-control" value="<?php if($orderlist['payment_method']=='1') { echo "online"; }else{ echo "C.O.D";} ?>" readonly>
                                </div> 
                            
                                <?php if($orderlist['wallet']=='0'){ ?>
                                    <div class="col-md-6 mt-2">
                                    <label>Paid Amount :</label>
                                    </div>
                                    <div class="col-md-6 mt-2">
                                    <input type="text" class="form-control" value="<?php echo $orderlist['order_total']-$orderlist['wallet'];  ?>" readonly>
                                </div>
                                 <?php }else{ ?>
                                    <div class="col-md-12 mt-2">
                                <b>Amount To Paid  :</b><hr>
                                    </div>
                                <div class="col-md-6 mt-2">
                                    <label>Use wallet :</label>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <input type="text" class="form-control" value="<?php echo $orderlist['wallet']; ?>" readonly>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label>Paid Amount <?php if($orderlist['payment_method']=='1') { echo "online"; }else{ echo "C.O.D";} ?>:</label>
                                    <input type="text" class="form-control" value="<?php echo $orderlist['order_total']-$orderlist['wallet'];  ?>" readonly>
                                </div>
                                <?php } ?>
                               </div>
                               <form action="<?php echo base_url('admin/sales/transfer_payment'); ?>" method="POST">
                               <div class="row">
                                <div class="col-md-6 mt-2"><label>Pay Amount to Shop :</label></div>
                                <div class="col-md-6 mt-2">
                                     <input type="text" class="form-control" name="transfer_amt" value="<?php echo $orderlist['order_total'] ?>" required>
                                     <input type="hidden" name="order_id" value="<?php echo $orderlist['id'] ?>" required>
                                     <input type="hidden" name="from_shop" value="<?php echo $shopdetails['id'] ?>" required>
                                     <input type="hidden" name="to_shop" value="<?php echo $orderlist['shop_id'] ?>" required>
                                 </div>
                                 <div class="col-md-12 mt-2 text-center">
                                    <button type="submit" class="btn btn-sm btn-info mt-2">Pay to Shop</button>
                                 </div>  
                                </div>
                               </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
	$(document).ready(function(e) { 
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
        $('body').on('click','#upd_status',function(){
            var order_status=$('#order_status').val();
            var order_id=$('#order_status').data('order_id');
            $.ajax({
                    url: "<?php echo base_url('admin/sales/upd_ordstatus') ?>",
                    method: "POST",
                    data: {
                         order_id:order_id,status:order_status
                    },
                    dataType:"JSON",
                    success: function(data) {
                        console.log(data);
                         if(data=='0'){

                         }else{
                            location.reload();
                         }
                    }
               });
        });	

              
    });
</script>



	
