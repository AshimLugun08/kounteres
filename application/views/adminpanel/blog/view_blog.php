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
                                <th class="no-sort">Title</th>
                                <th class="no-sort">Blog Description</th>
                                <th class="no-sort">Image</th>
                                
                                <th class="no-sort">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($blog_list)){ $i=0;
                                foreach($blog_list as $list){ $i++;
                                    $path=(array)json_decode($list['image'],true);        
                                ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $list['title'];?></td>
                                <td><?php echo $list['desc'];?></td>
                               
                                <td><?php if(!empty($path)){ ?><img src="<?php echo file_url($path['0']);?>" alt='product_img' width='100px' height='50px'/><?php } ?></td>
                                
                                <td width='10%'>
                                
                                <a data-table='blog' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-placement="top">
                                    <i class='fas fa-trash'></i>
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