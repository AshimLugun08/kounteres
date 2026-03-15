<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><?php echo $title; ?></h3>
                    </div>
                    <div class="card-body">
                        <table class="table data-table table-bordered">
                            <thead>
                                <tr class="flora">
                                    <th>#</th>
                                    <th class="no-sort">Date</th>
                                    <th>P. E. No.</th>
                                    <th>P. R. No.</th>
                                    <th>Supplier</th>
                                    <th>Mobile</th>
                                    <th>Gross Amount</th>
                                    <th>Transport Chrg.</th>
                                    <th>Roundoff</th>
                                    <th>Total Amount</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($responselist)) {
                                    $i = 0;
                                    foreach ($responselist as $list) {
                                        $i++; ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo "Date :" . $list['date'] . "<br> Time :" . $list['time']; ?></td>
                                            <td><?php echo $list['enquiry_no']; ?></td>
                                            <td><?php echo $list['p_r_no']; ?></td>
                                            <td><?php echo $list['supplier_name']; ?></td>
                                            <td><?php echo $list['supplier_mobile']; ?></td>
                                            <td><?php echo $list['gross_amt']; ?></td>
                                            <td><?php echo $list['transport']; ?></td>
                                            <td><?php echo $list['round_off']; ?></td>
                                            <td><?php echo $list['total_amt']; ?></td>
                                            <td><a href="<?php echo base_url('admin/purchase/responsedetail/') . $list['id'] ?>"><button class="btn btn-sm btn-warning"><i class="fa fa-info"></i></button></a>
                                                <a class="btn btn-sm btn-danger" onClick="myConfirm();" id="del_btn" aria-qty="<?php echo $list['id'] ?>"><i class="fa fa-trash"></i></a>
                                            </td>

                                        </tr>
                                <?php }
                                } ?>

                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    event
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
    });
</script>