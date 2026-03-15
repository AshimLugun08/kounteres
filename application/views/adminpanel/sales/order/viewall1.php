<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- <div class="card-header pull-right bg-primary">
                        <a href='<?php echo base_url('admin/sales/get_order_details'); ?>'><span class='btn btn-danger'>BACK</span></a>
                    </div> -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered data-table text-center">
                                    <thead>
                                        <tr class="flora">
                                            <th>#</th>
                                            <th>Ordered ON</th>
                                            <th>Order Type</th>
                                            <th>Customer Name</th>
                                            <th>Order NO.</th>
                                            <!-- <th>Delivery Date</th>
                                            <th>Delivery Time</th> -->
                                            <th>Delivery Mobile no</th>
                                            <th>Delivery Address</th>
                                            <th>Shop Name</th>
                                            <th>Total Amount</th>
                                            <!-- <th>Admin Charge</th>
                                            <th>Shop Payment</th> -->
                                            <th>Payment Method</th>
                                            <th>Payment Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($orderlist)) {
                                            $i = 0;
                                            foreach ($orderlist as $list) { $i++; 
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
                                                    <td><?php echo $list['delivery_mobileno']; ?></td>
                                                    <!-- <td><?php //echo $list['delivery_date']; ?></td>
                                                    <td><?php //if(empty($list['delivery_time'])){ echo '-'; }else{ echo $list['delivery_time']; }?></td> -->
                                                    <td><?php echo $list['delivery_address']." , ".$list['cust_district']." , ".$list['cust_state']." - ".$list['delivery_pincode']; ?></td>
                                                    <td><?php echo $list['shopname']; ?></td>
                                                    <td><?php echo $total; ?></td>
                                                    <!-- <td><?php //echo $commission; ?></td> -->
                                                    

                                                    <td><?php 
                                                        if ($pmethod == 1) { ?>
                                                            <span class='text-success'>Online</span><?php }else if($pmethod == 2) { ?><span class='text-primary'><?php echo $list['wallet']; ?></span> <?php } else { ?><span class='text-danger'>C.O.D</span> <?php } ?>
                                                    </td>
                                                    <td><?php $pstatus = $list['payment_status'];
                                                        if ($pstatus == 0) { ?>
                                                            <span class='text-danger'>Payment Not Made</span><?php } else { ?><span class='text-success'>Payment Done</span> <?php } ?>
                                                    </td>
                                                    <td>
                                                        <a href='<?php echo base_url("admin/sales/orderproducts/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="View Order Details">
                                                            <i class='fas fa-eye'></i>
                                                       </a>
                                                        <a href='<?php echo base_url("admin/sales/waybill/$list[id]"); ?>' target="_blank" class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Print Bill">
                                                            <i class='fas fa-print'></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php } } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<script>
    $(document).ready(function(e) {
        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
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