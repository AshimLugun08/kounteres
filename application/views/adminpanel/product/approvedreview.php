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
                                <th style="background: #3f8ab9; color: white;">#</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Product Name</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Product image</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Customer Name</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Comment</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Product Ratings</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Rating Date/Time</th>
                                <th class="no-sort" style="background: #3f8ab9; color: white;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($approvedproduct)){ $i=0;
                                foreach($approvedproduct as $list){ $i++;
                                    $path=(array)json_decode($list['path'],true);        
                                ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $list['product_name'];?></td>
                                 <td><?php if(!empty($path)){ ?><img src="<?php echo file_url($path['0']);?>" alt='product_img' width='50px' height='50px'/><?php } ?></td>
                               
                                <td><?php echo $list['name'];?></td>
                                <td><?php echo $list['comment'];?></td>
                                <td><?php echo $list['rate'];?></td>
                               
                                <td><?php echo date('Y-m-d h:i:s A',strtotime($list['created_at']));?></td>
                               
                               
                                <td width='10%'>
                               <!-- <a  data-table='rating' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-success btn-sm hoverable my_approved' >
                                    <i class='fas fa-check'></i>
                                </a> -->
                                <a data-table='rating' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete' >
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
         $('body').on('click','.my_approved',function(e) {
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
            //alert(dlt);
            var prompt = confirm("Are you Sure? You want to Approve Your Review.");
            if(prompt){
                $.ajax({
                    url:"<?php echo base_url('admin/masterkey/aprroved_review') ;?>",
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