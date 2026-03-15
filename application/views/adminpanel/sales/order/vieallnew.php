<div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered data-table text-center">
                                    <thead>
                                        <tr class="flora">
                                            <th style="background: #3f8ab9; color: white;">#</th>
                                            <th style="background: #3f8ab9; color: white;">Ordered ON</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Order Type</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Customer Name</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Order NO.</th>
                                            <!-- <th>Delivery Date</th>
                                            <th>Delivery Time</th> -->
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Customer Address</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Delivery Mobile no</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Shop Name</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Total Amount</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Tax(inc. gst)</th>
                                            <!-- <th class="no-sort">Admin Charge</th> -->
                                            <!-- <th class="no-sort">Shop Payment</th> -->
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Payment Method</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Payment Status</th>
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Ship Rocket </th>
                                           <!--  <th class="no-sort">Delivery Status</th> -->
                                            <th class="no-sort" style="background: #3f8ab9; color: white;">Action</th>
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
                                                    <td class="<?php if($list['delivery_type']=='pickup'){ echo "text-info";}else{echo "text-success";} ?>"><?php echo ucfirst($list['delivery_type']); ?></td>
                                                    <td><?php echo ucfirst($list['custname']); ?></td>
                                                    <td><?php echo $list['order_no']; ?></td>
                                                    <!-- <td><?php //echo $list['delivery_date']; ?></td>
                                                    <td><?php //if(empty($list['delivery_time'])){ echo '-'; }else{ echo $list['delivery_time']; }?></td> -->
                                                    
                                                    <td><?php echo $list['delivery_address']." , ".$list['cust_district']." , ".$list['cust_state']." - ".$list['delivery_pincode']; ?></td>
                                                    <td><?php echo $list['delivery_mobileno']; ?></td>
                                                    <td><?php echo $list['shopname']; ?></td>
                                                    <td><?php echo "₹ ".$total; ?></td>
                                                    <td><?php if($list['tax'] == '0.00' || empty($list['tax'])){ 
                                                           $tax_tot=$this->Sales_model->calculate_taxoforder($list['id']);
                                                           echo $tax_tot;

                                                    }else{
                                                        echo $list['tax'];
                                                    } ?></td>
                                                    <!-- <td><?php //echo $commission."%"; ?></td> -->
                                                    <td><?php 
                                                        if ($pmethod == 1) { ?>
                                                            <span class='text-success'>Online</span><?php }else if($pmethod == 2) { ?><span class='text-primary'><?php echo $list['wallet']; ?></span> <?php } else { ?><span class='text-danger'>C.O.D</span> <?php } ?>
                                                    </td>
                                                    <td><?php $pstatus = $list['payment_status'];
                                                        if ($pstatus == 0) { ?>
                                                            <span class='text-danger'>Payment Not Made</span><?php } else { ?><span class='text-success'>Payment Done</span> <?php } ?>
                                                    </td>
                                                  <!--   <td><?php 

                                                       

                                                    if($query['delivery_status'] == 0){ ?>
                                                           <span style="color: white; background-color: yellow">Pending</span>
                                                   <?php }else{ ?>
                                                        <span style="color: white; background-color: green">Delivered Completed</span>
                                                <?php   } ?></td>-->
                                                <td><?php if(!empty($list['rorder_id'])){ ?><b>Order ID : <?php echo $list['rorder_id'] ?></b><BR><b>Shipment ID : <?php echo $list['rshipment_id'] ?></b> <?php } ?></td>
                                                    <td> 
                                                        <a href='<?php echo base_url("admin/sales/orderproducts/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="View Order Details">
                                                            <i class='fas fa-eye'></i>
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
                   