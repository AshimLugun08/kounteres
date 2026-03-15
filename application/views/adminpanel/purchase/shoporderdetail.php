<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">
                     <div class="card-header bg-primary">
                    	<!-- <h3 class="card-title"> Purchase Order</a></h3> -->
                    </div> 
                    <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table data-table table-bordered">
                        <thead>
                            <tr class="flora">
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Attribute</th>
                                <th>HSN</th>
                                <th>Qty</th>
                                <th>MRP</th>
                                <th>Disc. Rate</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($shoporderdetail)){ $i=0;
                                foreach($shoporderdetail as $detail){$i++; 
                                    $atta_value = json_decode($detail['attr_value']);
                                    if (is_array($atta_value)) {
                                        $name_array = getattr_name($atta_value, $this);
                                        $attrval_name_comb = implode(' X ', $name_array);
                                    } else {
                                        $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                                        $attrval_name_comb = $attrvalue_data['name'];
                                    }
                                ?>
                            <tr class="<?php // if($i%2==1){echo 'table-dark';} else echo 'table-warning';?> ">
                                <td><?php echo $i;?></td>
                                <td><?php echo $detail['product_name'];?></td>
                                <td><?php echo $attrval_name_comb; ?></td>
                                <td><?php echo $detail['hsn'];?></td>
                                <td><?php echo $detail['qty'];?></td>
                                <td><?php echo $detail['mrp'];?></td>
                                <td><?php echo $detail['rate'];?></td>
                                <td><?php echo $detail['amount'];?></td>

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
        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');                    
        }); 
        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
        }); 
        $('.my_checker').change(function(){
            var pid = $(this).val();   
            var status = $(this).is(':checked'); 
            //console.log(status);
            
            if(status == true){
				var prompt = confirm('Please Confirm Do You Really Want to Plublish Product');
			}
			else if(status == false){
				var prompt = confirm('Please Confirm Do You Really Want to Unpublish Product');
            }
            if(prompt){
                $.ajax({
					url:"<?php echo base_url('admin/product/publishproduct');?>",
					method:"POST",
					data:{id:pid,status:status},
					success:function(data){
						location.reload();
					}
				});
            }else{
                if(status){
					$(this).prop('checked',false);	
				}else{
					$(this).prop('checked',true);
				}
				return false;
            }
        });
		
	function myConfirm() {
  var result = confirm("Want to delete?");
  if (result==true) {
	  return true;
  
  } else {
   return false;
  }
}
		$('body').on('click','#del_btn',function(){
				var id = $(this).attr('aria-qty');
				var table="gd_inventory_purchase";
				console.log(table);
				var check=myConfirm();
				if(check){
				$.ajax({
					type:"POST",
					url:"<?php echo base_url('admin/inventory/delete_rec')?>",
					data:{id:id,table:table},
					success: function(data)
					{
					alert(data);
					}	
					
					});
				}
				
				location.reload();
					
				});
        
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