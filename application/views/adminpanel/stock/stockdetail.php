<div class="container-fluid">
    <style>
        .btn-group{
            margin-left: 20%;
            margin-bottom: -6%;
        }
        .dishide{
            display: none;
        }
    </style>
    <div class="card">
        <div class="card-header bg-primary"><span style="color:#FFFFFF"><?php echo $title; ?></span>
        </div>
        <div class="card-body">
            <div class='table-responsive'>
                <table class="display table table-bordered data-table" style="width:100%;">
                    <thead>
                        <tr class="flora" style="border:2px solid black; border-color:#0E3EC1;">
                            <th style="background: #3f8ab9; color: white;">SL.No</th>
                            <!-- <th>Batch No.</th> -->
                            <th style="background: #3f8ab9; color: white;">Product Name</th>
                            <th style="background: #3f8ab9; color: white;">Attribute</th>
                            <th style="background: #3f8ab9; color: white;">Qty</th>
                           <!--  <th>R.V</th> -->
                            <!-- <th>Profit</th>
                            <th>MRP</th>
                            <th>Rate</th> -->
                         
                            <!-- <th>Base Price</th> -->
                            <th style="background: #3f8ab9; color: white;">MRP </th>
                            <!-- <th>Store Price</th>-->
                            <th style="background: #3f8ab9; color: white;">Offer Price</th> 
                            <th style="background: #3f8ab9; color: white;">Disc(%)</th>
                            <th style="background: #3f8ab9; color: white;">Manufacturing Date</th>
                            <th style="background: #3f8ab9; color: white;">Expiry Date</th>
                            <th style="background: #3f8ab9; color: white;">Added On</th>
                            <th style="background: #3f8ab9; color: white;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        if (!empty($stockdetail)) {
                            $i = 0;
                            foreach ($stockdetail as $list) {
                                ++$i; 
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
                                    <!-- <td><?php echo $list['batch_no']; ?></td> -->
                                    <td><?php echo $list['product_name']; ?></td>
                                    <td><?php echo $attrval_name_comb; ?></td>
                                    <td><?php echo $list['quant']; ?></td>
                                   <!--  <td><?php echo $list['rv']; ?></td> -->
                                    <!-- <td><?php echo $list['profit']; ?></td>
                                    <td><?php echo $list['mrp']; ?></td>
                                    <td><?php echo $list['rate']; ?></td> -->
                             
                                    <!-- <td><?php echo $list['base_price']; ?></td> -->
                                    <td><?php echo $list['mrp']; ?></td>
                                    <td><?php echo $list['online_price']; ?></td>
                                    <td><?php echo $list['disc']; ?></td>
                                    <!-- <td><?php //echo $list['store_price']; ?></td> -->
                                  
                                    <td><?php echo $list['mfd']; ?></td>
                                    <td><?php echo $list['expiry']; ?></td>
                                    <td><?php echo $list['made_on']; ?></td>
                                    <td>
                                       <a href="<?php echo base_url('admin/stock/editstock/'.md5($list['stock_id'])) ?>" class="btn btn-sm btn-success fa fa-edit"></a> 
                                      <a href='#' data-table='stock_detail' data-deleteid='<?php echo $list['id']; ?>' data-deletedstock_id='<?php echo $list['stock_id']; ?>' class='btn btn-sm btn-danger hoverable my_delete fas fa-trash'></a>
                                
                                    </td>
                                </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>

        </div>
        <div class="card-footer"></div>

    </div>
</div>
<?php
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

<div class="container"></div>
<script>
    $(document).ready(function() {
        var table=$('.data-table').DataTable({
			scrollCollapse: true,
			autoWidth: false,
			responsive: true,
            dom: 'Bfrtip',
      			 buttons: [
          			   'excel','pdf','print'
       		 ],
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
        $('body').on('click','.my_delete',function(e) {
         
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
            // var stock_id = $(this).data('deletedstock_id');

			//alert(dlt);
			var prompt = confirm("Are you Sure? You want to delete.");
			if(prompt){
				$.ajax({
					url:"<?php echo base_url('admin/masterkey/delete_status') ;?>",
					method:"POST",
					data:{table:table,id:id},
                  
					success:function(data){
						if(data){
                            location.reload();
                        }
					}
				});
			}else{
                return false;
            }
        });
    });
</script>