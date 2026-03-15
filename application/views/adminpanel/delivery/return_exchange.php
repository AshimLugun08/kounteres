<div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered data-table text-center">
                                    <thead>
                                        <tr class="flora">
                                            <th>#</th>
                                            <th>Ordered ON</th>
                                         <!--    <th class="no-sort">Order Type</th> -->
                                             <th class="no-sort">Return Reason</th>
                                              <th class="no-sort">Product Image</th>
                                            <th class="no-sort">Customer Name</th>
                                            <th class="no-sort">Order NO.</th>
                                            <!-- <th>Delivery Date</th>
                                            <th>Delivery Time</th> -->
                                            <th class="no-sort">PickUp/Delivery Address</th>
                                            <th class="no-sort">Delivery Mobile no</th>
                                            <th class="no-sort">Shop Name</th>
                                             <th class="no-sort">Delivery Boy Name</th>
                                              <th class="no-sort">Delivery Boy Mobile</th>
                                               <th class="no-sort">Delivery Boy Email</th>
                                                <th class="no-sort">Bank Name</th>
                                                 <th class="no-sort">Account No</th>
                                                  <th class="no-sort">IFSC Code</th>
                                               
                                            <th class="no-sort">Total Amount</th>
                                            <!-- <th class="no-sort">Admin Charge</th> -->
                                            <!-- <th class="no-sort">Shop Payment</th> -->
                                            <th class="no-sort">Payment Method</th>
                                            <th class="no-sort">Payment Status</th>
                                            <th class="no-sort">Delivery Status</th>
                                            <th class="no-sort">Approve Status</th>
                                            <th class="no-sort">Return Delivery Status</th>
                                            <th class="no-sort">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 0;$total_sale=0;$total_earning=0;$total=0;$commission=0;
                                        if (!empty($orderlist)) {
                                       
                                            foreach ($orderlist as $list) { $i++; 

                                                $commission_amt=( $total*$commission)/100;
                                                $total=$list['order_total']; 
                                                $commission=0;//$list['admin_charg']; 
                                                $commission_amt=( $total*$commission)/100;
                                                $pmethod = $list['payment_method'];
                                                $transfer_id=$list['transfer_amt_id'];                                         
                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['added_on']; ?></td>
                                                    <!-- <td class="<?php if($list['delivery_type']=='pickup'){ echo "text-info";}else{echo "text-success";} ?>"><?php echo ucfirst($list['delivery_type']); ?></td> -->
                                                    <td><?php echo $list['return_reason']; ?></td>
                                                     <td><img src="<?php echo base_url($list['return_image']); ?>" width="100%"></td>
                                                    <td><?php echo ucfirst($list['custname']); ?></td>
                                                    <td><?php echo $list['order_no']; ?></td>
                                                    <!-- <td><?php //echo $list['delivery_date']; ?></td>
                                                    <td><?php //if(empty($list['delivery_time'])){ echo '-'; }else{ echo $list['delivery_time']; }?></td> -->
                                                    
                                                    <td><?php echo $list['delivery_address']." , ".$list['cust_district']." , ".$list['cust_state']." - ".$list['delivery_pincode']; ?></td>
                                                    <td><?php echo $list['delivery_mobileno']; ?></td>
                                                    <td><?php echo $list['shopname']; ?></td>
                                                     <td><?php echo $list['deliveryname']; ?></td>
                                                      <td><?php echo $list['deliverymobile']; ?></td>
                                                       <td><?php echo $list['deliveryemail']; ?></td>
                                                        <td><?php echo $list['bank_name']; ?></td>
                                                         <td><?php echo $list['account_no']; ?></td>
                                                         <td><?php echo $list['ifsc']; ?></td>
                                                    <td><?php echo "₹ ".$total; ?></td>
                                                    <!-- <td><?php //echo $commission."%"; ?></td> -->
                                                    <td><?php 
                                                        if ($pmethod == 1) { ?>
                                                            <span class='text-success'>Online</span><?php }else if($pmethod == 2) { ?><span class='text-primary'><?php echo $list['wallet']; ?></span> <?php } else { ?><span class='text-danger'>C.O.D</span> <?php } ?>
                                                    </td>
                                                    <td><?php $pstatus = $list['payment_status'];
                                                        if ($pstatus == 0) { ?>
                                                            <span class='text-danger'>Payment Not Made</span><?php } else { ?><span class='text-success'>Payment Done</span> <?php } ?>
                                                    </td>
                                                  <td><?php 

                                                       

                                                    if($list['deliver_status'] == 0){ ?>
                                                           <span style="color: white; padding: 5px; border-radius:7px; background-color: orange;">Pending</span>
                                                   <?php }else{ ?>
                                                   
                                                        <span style="color: white; background-color: green; border-radius: 5px; padding: 5px;">Delivered Completed</span>
                                                <?php   } ?></td>
                                                <td><?php if($list['admin_approve'] == 0){ ?>
                                                      <span style="font-weight: 700px; background-color:orange; color: white; padding: 5px;">Pending</span>
                                             <?php   }else{?>
                                                 <span style="font-weight: 700px; background-color:green; color: white; padding: 5px;">Approved</span>
                                                 <?php } ?>
                                             </td>
                                             <td><?php if($list['return_status'] == 1){ ?>
                                                      <span style="font-weight: 700px; background-color:orange; color: white; padding: 5px;">Pending</span>
                                             <?php   }elseif ($list['return_status'] == 2) {?>
                                                 <span style="font-weight: 700px; background-color:green; color: white; padding: 5px;">Completed</span>
                                                 <?php } ?>
                                             </td>
                                                    <td> 
                                                        <a href='<?php echo base_url("admin/delivery_panel/admin_approve/$list[id]"); ?>' class='btn btn-info btn-sm hoverable'>
                                                            <i class='fas fa-check'></i>
                                                        </a>
                                                        <a href='<?php echo base_url("admin/sales/waybill/$list[id]"); ?>' target="_blank" class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Print Bill">
                                                            <i class='fas fa-print'></i>
                                                        </a>
                                                    </td>
                                                    
                                                </tr>
                                        <?php  $total_sale+=$list['order_total']; $total_earning+=$commission_amt; } } ?>
                                    </tbody>
                                    <h4 class="text-center"><b class="text-info">Total Sale : ₹ <?php echo $total_sale;  ?></b></h4>
                                </table>
                            </div>
                        </div>
                   