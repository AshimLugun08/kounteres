<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><?php echo $title; ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-responsive">
                                <table class="table data-table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sl No</th>
                                            <th>Date</th>
                                            <th>Invoice No.</th>
                                            <th>Supplier</th>
                                            <th>Customer</th>
                                            <th>Gross Amt.</th>
                                            <th>Round Off</th>
                                            <th>Transport Chrg.</th>
                                            <th>Total Amt.</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($purchaseorderlist)) {
                                            $i = 0;
                                            foreach ($purchaseorderlist as $list) {
                                                $i++; ?>
                                                <tr class="<?php //if($i%2==1){echo 'table-dark';} else echo 'table-warning';
                                                            ?> ">
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "Date : ".$list['date']."<br>"."Time :".$list['time']; ?></td>
                                                    <td><?php echo $list['invoice_no']; ?></td>
                                                    <td><?php echo $list['supplier_name']; ?></td>
                                                    <td><?php echo $list['shopname'] ?></td>
                                                    <td><?php echo $list['gross_amt']; ?></td>
                                                    <td><?php echo $list['round_off']; ?></td>
                                                    <td><?php echo $list['transport']; ?></td>
                                                    <td><?php echo $list['total']; ?></td>
                                                    <td>
                                                        <?php if($list['status']=='1'){ echo '<span class="text-success">Success</span>';
                                                         }elseif($list['status']=='2'){ echo '<span class="text-warning">Pending</span>';
                                                        }elseif($list['status']=='3'){ echo '<span class="text-denger">Rejected</span>';
                                                         } ?>
                                                    </td>
                                                    <td><a href="<?php echo base_url('admin/purchase/purchaseorderdetail/').md5($list['id']); ?>" class="btn btn-sm btn-info fa fa-eye"></a>
                                                    <a href="<?php echo base_url('admin/purchase/gst_invoice/').md5($list['id']); ?>" class="btn btn-sm btn-success fa fa-print"></a>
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

    });
</script>