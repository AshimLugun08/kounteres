
               <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table table-bordered data-table text-center">
                                    <thead>
                                        <tr class="flora">
                                            <th>#</th>
                                            <th>Ordered ON</th>
                                            <th class="no-sort">Order Type</th>
                                            <th class="no-sort">Customer Name</th>
                                            <th class="no-sort">Order NO.</th>
                                            <!-- <th>Delivery Date</th>
                                            <th>Delivery Time</th> -->
                                            <th class="no-sort">Customer Address</th>
                                            <th class="no-sort">Delivery Mobile no</th>
                                            <th class="no-sort">Shop Name</th>
                                            <th class="no-sort">Total Amount</th>
                                            <th class="no-sort">tax(inc. gst on order)</th>
                                            <!-- <th class="no-sort">Admin Charge</th> -->
                                            <!-- <th class="no-sort">Shop Payment</th> -->
                                            <th class="no-sort">Payment Method</th>
                                            <th class="no-sort">Payment Status</th>
                                             <th class="no-sort">Delivery Status</th>
                                             <th class="no-sort">Ship Rocket </th>
                                            <th class="no-sort">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 0;$total_sale=0;$total_earning=0;$total=0;$commission=0;
                                        if (!empty($orderlist)) {
                                       
                                            foreach ($orderlist as $list) { $i++; 
                                                // print_r($list);die;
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
                                                    <td>
                                                        <?php
                                                         if((int)$list['tax'] == (int)'0.00' || empty($list['tax'])){ 
                                                           $tax_tot= $this->Sales_model->calculate_taxoforder($list['id']);
                                                           if(!empty( $tax_tot) || $tax_tot == true){
                                                           echo $tax_tot;
                                                           }else{
                                                            echo '0.00';
                                                           }

                                                    }else{
                                                        echo $list['tax'];
                                                    }
                                                     ?></td>
                                                    <!-- <td><?php //echo $commission."%"; ?></td> -->
                                                    <td><?php 
                                                        if ($pmethod == 1) { ?>
                                                            <span class='text-success'>Online</span><?php }else if($pmethod == 2) { ?><span class='text-primary'><?php echo $list['wallet']; ?></span> <?php } else { ?><span class='text-danger'>C.O.D</span> <?php } ?>
                                                    </td>
                                                    <td><?php $pstatus = $list['payment_status'];
                                                        if ($pstatus == 0) { ?>
                                                            <span class='text-danger'>Payment Not Made</span><?php } else { ?><span class='text-success'>Payment Done</span> <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if($list['delivery_status'] == 1){ ?>
                                                            <button class="btn btn-sm btn-secondary">ORDER RECEIVED</button>

                                                     <?php   }  ?>
                                                    </td>
                                                    <td><?php if(!empty($list['rorder_id'])){ ?><b>Order ID : <?php echo $list['rorder_id'] ?></b><BR><b>Shipment ID : <?php echo $list['rshipment_id'] ?></b> <?php } ?></td>
                                                    <td>
                                                        <a href='<?php echo base_url("admin/sales/orderdispatch/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' onclick="return confirm('Are you sure want to Dispatch Selected Order?')" data-container="body" data-toggle="popover" data-placement="top" data-content="View Order Details">
                                                           ORDER DISPATCH
                                                        </a>
                                                        <a href='<?php echo base_url("admin/sales/orderproducts/$list[id]"); ?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="View Order Details">
                                                            <i class='fas fa-eye'></i>
                                                        </a>
                                                        <a href='<?php echo base_url("admin/sales/waybill/$list[id]"); ?>' target="_blank" class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Print Bill">
                                                            <i class='fas fa-print'>Print</i>
                                                        </a>
                                                    </td>
                                                </tr>
                                        <?php  $total_sale+=$list['order_total']; $total_earning+=$commission_amt; } } ?>
                                    </tbody>
                                   <!--  <h4 class="text-center"><b class="text-info">Total Sale : ₹ <?php echo $total_sale;  ?></b></h4> -->
                                </table>
                            </div>
                        </div>

<?php 

?>

<script>

    $(document).ready(function(e) {
        $('.hoverable').mouseenter(function() {
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');
        });
        $('.hoverable').mouseleave(function() {
            $(this).popover('hide');
        });
        $('#search_ledger').click(function() {
            var from = $('#start_date').val();
            var to = $('#end_date').val();
            if(from == '' || to == ''){
                alert('Select Mandatory Field');
            }else{
                $.ajax({
                    url: "<?php echo base_url('admin/sales/filter_orderstatus_list'); ?>",
                    method: "POST",
                    data: {
                        from: from,
                        to: to,
                    },
                    success: function(data) {
                        console.log(data);
                        $('.box-body').html(data);
                        $('#ledgerlist').val(data);
                        createDatatable();
                    }
                });
            } 
        });
        function createDatatable(){
            var table=$('.data-table').DataTable({
                scrollCollapse: true,
                autoWidth: false,
                responsive: true,
                dom: 'Bfrtip',
                     buttons: [
                           'excel','pdf','print' ],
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
        }
        var table=$('.data-table').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            dom: 'Bfrtip',
                 buttons: [
                       'excel','pdf','print' ],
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