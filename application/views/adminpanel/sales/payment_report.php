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
                                            <th>Payment Date</th>
                                            <th>Order NO.</th>
                                            <th>Order Amount</th>
                                            <th>Transfer Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($reportlist)) {
                                            $i = 0;
                                            foreach ($reportlist as $list) { $i++; 
                   ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $list['added_on']; ?></td>
                                                    <td><?php echo $list['order_no']; ?></td>
                                                    <td><?php echo $list['order_total']; ?></td>
                                                    <td><?php echo $list['transfer_amt']; ?></td>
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