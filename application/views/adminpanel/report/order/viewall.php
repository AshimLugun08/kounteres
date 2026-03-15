<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">   
                    <!-- <div class="card-header pull-right">
                    	<a href='<?php //echo base_url('admin/report/userlist');?>'><span class='btn btn-danger'>BACK</span></a>
                    </div>                  -->
                    <div class="card-body">
                    <div class="row">
                    <div class="col-md-12 table-responsive"> 
                        <table class="table data-table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer Name</th>
                                <th>Order NO</th>
                                <th>Order Date</th>
                                <!-- <th>Delivery Time</th> -->
                                <th>Delivery Address</th>
                                <th>Pincode</th>
                                <!-- <th>Delivery Zone</th> -->
                                <th>Delivery State</th>
                                <th>Amount to Pay</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if(!empty($orderdatalist)){ $i=0;
                            //echo PRE;print_r($orderdatalist);die;
                                foreach($orderdatalist as $list){$i++;
                            ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo ucfirst($list['name']);?></td>
                                <td><?php echo $list['order_no'];?></td>
                                <td><?php echo $list['added_on'];?></td>
                                <!-- <td><?php //if(empty($list['delivery_time'])){ echo '-'; }else{ echo $list['delivery_time']; }?></td> -->
                                <td><?php echo $list['delivery_address'];?></td>                                
                                <td><?php echo $list['delivery_pincode'];?></td>                                
                                <!-- <td><?php //echo $list['delivery_zone'];?></td>                                 -->
                                <td><?php echo $list['delivery_state'];?></td>                                
                                <td><?php echo $list['order_total'];?></td>
                                <td><?php $pmth = $list['payment_method']; if($pmth == 0){?>
                                <span class='text-danger'>Cash</span><?php }else{ ?><span class='text-success'>Online</span> <?php }?>
                                </td>                                   
                                <td><?php $pstatus = $list['payment_status']; if($pstatus == 0){?>
                                <span class='text-danger'>Payment Not Made</span><?php }else{ ?><span class='text-success'>Payment Done</span> <?php }?>
                                </td>                                
                                <td>
                                <?php if($pstatus == 0){?>
                                <!-- <a href='<?php echo base_url("admin/report/orderdetail/$list[id]");?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit In Order">
                                    <i class='fa fa-pencil'></i>
                                </a>
                                <button class='btn btn-danger btn-sm hoverable delete' data-id="<?php echo $list['id']; ?>" data-container="body" data-toggle="popover" data-placement="top" data-content="Delete This Order">
                                    <i class='fas fa-times-circle'></i>
                                    </button> -->
                                <?php } ?>
                                <a href='<?php echo base_url("admin/report/orderdetail/$list[id]");?>' class='btn btn-info btn-sm hoverable mt-1' data-container="body" data-toggle="popover" data-placement="top" data-content="View Order Details">
                                    <i class='fas fa-eye'></i>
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

        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');                    
        }); 
        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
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

        $('.delete').click(function(e){
			var id=$(this).closest('tr').find('.delete').data('id');
			var x=confirm('Really You Want to Delete This Order !!'); 
			if(x == true){
				$.ajax({
					url:"<?php echo base_url("admin/report/deleteorder/")?>"+id,
					type:"POST",
					data:{id:id},
					success:function(data){
						console.log(data);
						if(data=='1'){
							alert('Order Deleted Successfully !!!');
							location.reload();
						}
						else{
							alert('Order Not Deleted !!!');
							location.reload();
						}
					}
				});
			}
			
        });

        
    });
</script>