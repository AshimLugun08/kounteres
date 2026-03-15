<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8"></div>
                            <div class="col-md-4" style='text-align:right;'>
                                <a href='<?php echo base_url('admin/report/orderlist');?>'><button class="btn btn-danger"><i class="right fas fa-angle-left"></i> BACK</button></a>
                            </div>
                        </div>
                    	
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                    <div class="col-md-12">
                        <?php //echo PRE; print_r($orderdetails);?>
                        <table class="table table-bordered">
                            
                            <?php if(!empty($orderdetails)){ $i=0;
							//echo PRE;print_r($orderdetails);die;
                               foreach($orderdetails as $o_details){ $i++;
								$shop=$this->db->get_where('shopdetail',array('id'=>$o_details['shop_id'],'status'=>'1'))->row_array();
							   ?>                               
                                <!-- Get table tr for the product -->
                               
                            <tr>
                                <th>#</th>
								<th>Delivery Date</th>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Product Quantity</th>
                                <th>Product Attribute</th>
                                <th>Product Image</th>                                                           
                            </tr>
                            <tr>
							
                                <td><?php  echo $i;?></td>
                                <td><?php echo $o_details['p_delivery'];?></td>
								<td><?php echo $o_details['p_pcode'];?></td>
                                <td><?php echo ucfirst($o_details['p_productname']);?></td>
                                <td><?php echo $o_details['p_quantity']; ?></td>
                                <td><?php echo $o_details['attr_name'];?></td>
                                <td><img src='<?php echo file_url("$o_details[p_image]");?>' width='200px' height="200px" alt='product_image' class="img-fluid"></td>
                                            
                            </tr>                            
                            <tr style='border:0px'>
                                <td colspan="6" style='border:0px'><hr/></td>
                            </tr>                               
                            <?php   } 
                                ?>
                            <?php } ?>
                        </table>
                    </div>  
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
     <style>
	.dishide{
		display:none;
	}
	</style>       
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
		$('.edit_qty').click(function(e){
			 $(this).closest('tr').find('.add_qty').removeClass('dishide');
			 $(this).closest('tr').find('.hide').removeClass('dishide');
			 $(this).closest('tr').find('.add').removeClass('dishide');
		});
		$('.hide').click(function(e){
			 $(this).closest('tr').find('.add_qty').addClass('dishide');
			 $(this).closest('tr').find('.hide').addClass('dishide');
			 $(this).closest('tr').find('.add').addClass('dishide');
		});  
		$('.add_qty').change(function(e){
			 var order_id= $(this).closest('tr').find('.order_id').val();
			 var p_pid= $(this).closest('tr').find('.p_pid').val();
			 var add_qty= $(this).closest('tr').find('.add_qty').val();
			 $.ajax({
				 url:"<?= base_url('admin/report/edit_orderpro') ?>",
				 type:"POST",
				 data:{order_id:order_id,p_pid:p_pid,add_qty:add_qty},
				 success: function(data){
					 console.log(data);
					 location.reload();
				 }
			 });
		});
		$('.remove').click(function(e){
			 var order_id= $(this).closest('tr').find('.order_id').val();
			 var p_pid= $(this).closest('tr').find('.p_pid').val();
			 var add_qty= $(this).closest('tr').find('.add_qty').val();
			 $.ajax({
				 url:"<?= base_url('admin/report/edit_orderpro') ?>",
				 type:"POST",
				 data:{order_id:order_id,p_pid:p_pid,add_qty:add_qty,remove:1},
				 success: function(data){
					  console.log(data);
					 location.reload();
			 	}
			 });
		}); 

              
    });
</script>