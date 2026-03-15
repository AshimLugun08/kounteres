<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <!-- <div class="card-header pull-right bg-primary">
                        <a href='<?php echo base_url('admin/shop/directorderdetail'); ?>'><span class='btn btn-danger'>BACK</span></a>
                    </div> -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered data-table text-center">
                                    <thead>
                                        <tr class="flora">
                                            <th>#</th>
                                            <th>Ordered ON</th>
                                            <th>Customer Name</th>
                                            <th>Mobile No.</th>
                                            <th>Order NO.</th>
                                            <th>Shop Name</th>
                                            <th>Total Amount</th>
                                            <th>Payment Method</th>
                                            <th>Payment Status</th>

                                           
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($order)) {
                                            $i = 0;
                                            foreach ($order as $list) { $i++;    
                                            ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['date']; ?></td>
                                                    <td><?php echo ucfirst($list['cust_name']); ?></td>
                                                    <td><?php echo ucfirst($list['cust_mob']); ?></td>
                                                    <td><?php echo $list['order_no']; ?></td>
                                                    <td><?php echo $list['shopname']; ?></td>
                                                    <td><?php echo $list['total']; ?></td>
                                                    <td><?php $pay_mth=$list['payment_method']; 
                                                    if($pay_mth=='cash'){
                                                        echo '<span class="text-warning">'.$pay_mth.'</span>';
                                                    }elseif($pay_mth=='online'){
                                                        echo '<span class="text-primary">'.$pay_mth.'</span>';
                                                    }else{
                                                        echo '<span class="text-info">'.$pay_mth.'</span>'; 
                                                    }
                                                    ?></td>
                                                    <td>
                                                        <?php $pay_status=$list['payment_status'];
                                                    if($pay_status==1){
                                                        echo '<span class="text-success">Payment Success</span>';
                                                    }elseif($pay_status==0){
                                                        echo '<span class="text-danger">Payment Not Made</span>';
                                                    }
                                                    ?>
                                                    </td>
                                                    <?php
                                                    if($pay_status==1){ ?>
                                                    <td>
                                                        <a href='<?php echo base_url("admin/shop/directorderdetail/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="View Order Details">
                                                            <i class='fas fa-eye'></i>
                                                        </a>
                                                        <a target="_blank" href='<?php echo base_url("admin/shop/directprint/$list[id]"); ?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Print Bill">
                                                            <i class='fas fa-print'></i>
                                                        </a>
                                                    </td>
                                                    <?php }elseif($pay_status==0){ ?>
                                                        <td>
                                                        <a href='<?php echo base_url("admin/shop/paynow/".md5($list['id'])); ?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Pay Now">
                                                        <i class="fas fa-rupee-sign"></i>Pay Now
                                                        </a>
                                                        <a href='<?php echo base_url("admin/shop/deletefailedpaymentorder/".md5($list['id'])); ?>' class='btn btn-danger btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Cancel Order">
                                                        <i class="fas fa-ban"></i>Cancel Order
                                                        </a>
                                                    </td>

                                                    <?php } ?>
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