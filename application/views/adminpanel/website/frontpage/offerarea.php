<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">
                    <!-- <div class="card-header">
                    	<h3 class="card-title"><?php echo $title; ?></h3>
                    </div> -->
                    <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table data-table stripe hover nowrap table-bordered"> 
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="no-sort">Heading</th>                                        
                                        <th class="no-sort">Image First</th>
                                         <th class="no-sort">Image Second</th>     
                                          <th class="no-sort">Image Third</th>     
                                           <th class="no-sort">Image Fourth</th>                                             
                                        <th class="no-sort">Date</th>
                                        <th class="no-sort">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($offerarea)){ $i=0;
                                        foreach($offerarea as $list){ $i++; ?>
                                <tr>
                                    
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $list['heading'];?></td>                                    
                                    <td width='20%'><img src="<?php echo file_url($list['image']);?>" width='100%' alt='cat_image'/></td>
                                    <td width='20%'><img src="<?php echo file_url($list['image1']);?>" width='100%' alt='cat_image'/></td>
                                    <td width='20%'><img src="<?php echo file_url($list['image2']);?>" width='100%' alt='cat_image'/></td>
                                    <td width='20%'><img src="<?php echo file_url($list['image3']);?>" width='100%' alt='cat_image'/></td>                                    
                                    
                                    <td>
                                      <?php echo $list['added_on']; ?>
                                    </td>
                                    <td>
                                        <a href='<?php echo base_url("admin/website/editoffer/$list[id]"); ?>' class='btn btn-success btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                            <i class='fas fa-edit'></i>
                                                        </a>
                                                         <a href='<?php echo base_url("admin/website/deleteoffer/$list[id]"); ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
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

        $('.subcat_entry').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Sub Category --'
            }
        });

        $('.subcat_entry').hide();
        $('.select2').hide();

        // $('.my_checker').change(function(){
        //     var pid = $(this).val();   
        //     var status = $(this).is(':checked'); 
        //     //console.log(status);
            
        //     if(status == true){
		// 		var prompt = confirm('Please Confirm Do You Really Want to Plublish Category In Grid');
		// 	}
		// 	else if(status == false){
		// 		var prompt = confirm('Please Confirm Do You Really Want to Unpublish Category In Grid');
        //     }
        //     if(prompt){
        //         $.ajax({
		// 			url:"<?php echo base_url('admin/website/publish_categorygrid');?>",
		// 			method:"POST",
		// 			data:{id:pid,status:status},
		// 			success:function(data){
		// 				location.reload();
		// 			}
		// 		});
        //     }else{
        //         if(status){
		// 			$(this).prop('checked',false);	
		// 		}else{
		// 			$(this).prop('checked',true);
		// 		}
		// 		return false;
        //     }
        // });

        $('.my_checker_2').change(function(){
              
            var status = $(this).is(':checked');                       
            if(status == true){
				var prompt = confirm('Please Confirm Do You Really Want to Publish Category');
			}else if(status == false){
				var prompt = confirm('Please Confirm Do You Really Want to Unpublish Category');
            }
                        
            if(status){
                $(this).val('1');	
            }else{
                $(this).val('0');
            }
            return false;
            
        });

        $('.design_type').change(function(){
            var design = $(this).val();
            var pid = $(this).data('pid');
            //console.log(pid);
            if(design != '-'){
                if(design != 'showproducts'){
                    $(this).closest('tr').find('.subcat_entry').show();
                    $(this).closest('tr').find('.select2').show();
                    //alert('as');
                }else{
                    $(this).closest('tr').find('.subcat_entry').hide();
                    $(this).closest('tr').find('.select2').hide();
                }
            }else{
                alert('Please Select A Proper Option !!');
                $(this).val('showproducts');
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