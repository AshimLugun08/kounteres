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
                                            <th>P-code</th>
                                            <th>Product Name</th>
                                            <th>Attribute</th>
                                            <th>Qty.</th>
                                            <th>MRP</th>
                                            <th>Rate</th>
                                            <th>GST(%)</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($orderdetail)) {
                                            $i = 0;
                                            foreach ($orderdetail as $list) { $i++;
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
                                                    <td><?php echo $list['pro_code']; ?></td>
                                                    <td><?php echo ucfirst($list['product_name']); ?></td>
                                                    <td><?php echo ucfirst($attrval_name_comb); ?></td>
                                                    <td><?php echo $list['qty']; ?></td>
                                                    <td><?php echo $list['mrp']; ?></td>
                                                    <td><?php echo $list['rate']; ?></td>
                                                    <td><?php echo ($list['gstrate']*100)."%"; ?></td>
                                                    <td><?php echo $list['amount']; ?></td>
                                                </tr>
                                        <?php } } 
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