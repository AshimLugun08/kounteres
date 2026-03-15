<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">                    
                    <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="no-sort">Product Name</th>
                                <th>Product Category</th>
                                <th>Product Sub. & Low Cate</th>
                                <th>Price</th>
                                <th>Offer Price</th>
                                <th>Discount</th>
                                <th>Image</th>                                
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($productlist)){ $i=0;
                            //echo PRE;print_r($productlist);die;
                                foreach($productlist as $list){$i++;?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $list['product_name'];?></td>
                                <td><?php echo $list['catname'];?></td>
                                <td><?php echo implode(' , ',$list['lowcatname']);?></td>
                                <td><?php echo $list['attr_pricevalue'];?></td>
                                <td><?php echo $list['attr_offerpricevalue'];?></td>
                                <td><?php echo $list['attr_discount'].'%';?></td>
                                <td><img src="<?php echo file_url($list['path']);?>" alt='product_img' width='50px' height='50px'/> 
                                <!-- <a href="<?php echo base_url("admin/product/addimage/$list[id]") ?>" class="fa fa-plus text-danger">&nbsp;Image</a>   -->
                            </td>                               
                                <td width='10%'>
                                <!-- <a href='<?php echo base_url("admin/product/editproduct/$list[id]");?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                    <i class='fas fa-edit'></i>
                                </a> -->
                                
                                <a href='#' data-table='product' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete <?php if($list['publish_status'] == '0'){ echo 'shower';}else{echo 'hider';}?>' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
                                    <i class='fas fa-trash'></i>
                                </a>
                                
                                </td>
                            </tr>
                            <?php }
                            }?>
                            
                        </tbody>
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

        $('.my_delete').click(function(e) {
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