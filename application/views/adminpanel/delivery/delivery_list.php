
<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">                    
                    <!-- /.card-header -->
                    <div class="card-body">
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
                                            <th class="no-sort">PickUp/Delivery Address</th>
                                            <th class="no-sort">Delivery Mobile no</th>
                                            <th class="no-sort">Shop Name</th>
                                            <th class="no-sort">Total Amount</th>
                                            <th class="no-sort">Payment Method</th>
                                            <th class="no-sort">Payment Status</th>
                                            <th class="no-sort">Delivery Status</th>
                                            <th class="no-sort">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 0;$total_sale=0;$total_earning=0;$total=0;$commission=0;
                                        if (!empty($orderlist)) {
                                                  
                                            foreach ($orderlist as $list) {
                                                $i++; 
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
                                                    <!-- <td><?php //echo $commission."%"; ?></td> -->
                                                    <td><?php 
                                                        if ($pmethod == 1) { ?>
                                                            <span class='text-success'>Online</span><?php }else if($pmethod == 2) { ?><span class='text-primary'><?php echo $list['wallet']; ?></span> <?php } else { ?><span class='text-danger'>C.O.D</span> <?php } ?>
                                                    </td>
                                                    <td><?php $pstatus = $list['payment_status'];
                                                        if ($pstatus == 0) { ?>
                                                            <span class='text-danger'>Payment Not Made</span><?php } else { ?><span class='text-success'>Payment Done</span> <?php } ?>
                                                    </td>
                                                  <td><?php 

                                                       

                                                    if($list['deliver_status'] == 0){ ?>
                                                           <span style="color: white; padding: 5px; border-radius:7px; background-color: orange;">Pending</span>
                                                   <?php }else{ ?>
                                                   
                                                        <span style="color: white; background-color: green; border-radius: 5px; padding: 5px;">Delivered Completed</span>
                                                <?php   } ?></td>
                                                    <td> 
                                                        <a href='<?php echo base_url("admin/delivery_panel/delivery_status/$list[deliveryid]"); ?>' class='btn btn-info btn-sm hoverable'>
                                                            <i class='far fa-check-circle'></i>
                                                        </a>
                                                        <a href='<?php echo base_url("admin/sales/waybill/$list[id]"); ?>' target="_blank" class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Print Bill">
                                                            <i class='fas fa-print'></i>
                                                        </a>
                                                    </td>
                                                    
                                                </tr>
                                        <?php  $total_sale+=$list['order_total']; $total_earning+=$commission_amt; } } ?>
                                    </tbody>
                                    <h4 class="text-center"><b class="text-info">Total Sale : ₹ <?php echo $total_sale;  ?></b></h4>
                                </table>
                            </div> 
                    </div>
                </div>
            </div>
        </div>
        </div>
        {elapsed_time}
    </section>    
<script>
	$(document).ready(function(e) {
        $('.hider').hide();
        $('.shower').show();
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
            var that = $(this);
            console.log(status);
            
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
						//location.reload();
                        if(status == true){
                            // hide delete
                            that.closest('tr').find('.my_delete').addClass('hider').hide();
                            that.closest('tr').find('.my_delete').removeClass('shower');
                        }else if(status == false){
                            // show delete
                            that.closest('tr').find('.my_delete').addClass('shower').show();
                            that.closest('tr').find('.my_delete').removeClass('hider');
                        }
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
        $('.my_checker2').change(function(){
            var pid = $(this).val();   
            var status = $(this).is(':checked'); 
            var that = $(this);
            console.log(status);
            
            if(status == true){
				var prompt = confirm('Please Confirm Do You Really Want to Plublish as Best Selling Product');
			}
			else if(status == false){
				var prompt = confirm('Please Confirm Do You Really Want to Unpublish from Best selling Product');
            }
            if(prompt){
                $.ajax({
					url:"<?php echo base_url('admin/product/publishproductbestsell');?>",
					method:"POST",
					data:{id:pid,status:status},
					success:function(data){
						//location.reload();
                        if(status == true){
                            // hide delete
                            that.closest('tr').find('.my_delete').addClass('hider').hide();
                            that.closest('tr').find('.my_delete').removeClass('shower');
                        }else if(status == false){
                            // show delete
                            that.closest('tr').find('.my_delete').addClass('shower').show();
                            that.closest('tr').find('.my_delete').removeClass('hider');
                        }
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
        $('body').on('click','.my_delete',function(e) {
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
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
    });
</script>
<!-- <div class="row">
                           
                        </div>
                    -->