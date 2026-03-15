<style>
    /* input:checked + .slider {
    background-color: #00a65a !important;
}
.slider.round {
    border-radius: 54px !important;
}
.slider {
  
    cursor: pointer !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    background-color: #dd4b39 !important;
    -webkit-transition: .4s !important;
    transition: .4s !important;
} */
</style>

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
                        	<!-- <div class="col-md-6">
                                <?php echo form_open_multipart('admin/masterkey/savecategory');?>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Category Name <span class='text-danger'>*</span></label>
                                    <div class="col-sm-12 col-md-6">
                                        <?php echo form_input(array('type'=>'text','name'=>'name','id'=>'cat_name','class'=>'form-control','placeholder'=>'Enter Category Name','required'=>'true'));?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label"> Category Image <br/><span class='text-danger'>(optional,but image is required to show category in homepage.So,choose wisely)</span></label>
                                    <div class="col-sm-12 col-md-6">                                        
                                        <?php echo form_upload(array('name'=>'image','class'=>'form-control','id'=>'image'));?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <?php echo form_submit(array('name'=>'save_cat','id'=>'save_cat','value'=>'Save Category','class'=>'form-control btn btn-success'));?>
                                    </div>
                                    <div class="col-md-4"></div>                                    
                                </div>
                                <?php echo form_close();?>
                            </div> -->
                        	<div class="col-md-12 table-responsive">
                            	 <table class="table data-table stripe hover nowrap table-bordered"> 
                                     <thead>
                                         <tr>
                                             <th style="background: #3f8ab9; color: white;">#</th>
                                              <th class="no-sort" style="background: #3f8ab9; color: white;">Amount</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Edit</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php 
                                          if($pmethod){ $i=0;
                                             foreach($pmethod as $list){$i++; ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                        <td><?php echo $list['amount'];?></td>
                                        <td>   <button class="btn btn-success btn-xs passingID" data-toggle="modal" data-target="#exampleModal" data-id=<?php echo $list['id'] ?> data-amt="<?php echo $list['amount'] ?>"  ><i class="fa fa-edit"></i></button></td>
                                            <!-- <td>
                               
                                            <label class="switch">
                                        <input type="checkbox" class="my_checker check" <?php if($list['active_status'] == '0'){echo '';}else{echo 'checked';} ?> value="<?php echo $list['id']; ?>">
                                        <span class="slider round"></span>
                                    </label></td> -->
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
     <!-- MODAL PART START -->
 <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalTitle">Delivery free on purchase price</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open_multipart('adminpanel/masterkey/updatedeliveryfreecharge'); ?>
            <div class="modal-body">
            <!-- <img id="imgkk" class="img-fluid"  alt="Responsive image" style="width:500px;height:250px;"> -->
            <div class="form-group row">
                                    <div class="col-sm-12">
                                        <lable>Delivery free on purchase price</lable>
                                        <input type="hidden" name="id" class="form-control" id="idk" placeholder="name@example.com">
                                        <input type="number" step="0.1" name="amount" class="form-control" id="amtt" placeholder="name@example.com">
                                    </div>
                                </div>

            <!-- <div class="form-group row">
                                    <div class="col-sm-12">
                                        <lable>Select Category image</lable>
                                        <input type="hidden" name="id"  class="form-control" id="idk" placeholder="name@example.com">
                                        <input type="file" name="image" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
                                    </div>
                                </div> -->
     

       
               

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <input type="submit" class="btn btn-primary" value="Update">
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<!-- MODAL PART ENDS-------------------->  
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
<script>
	
	$(document).ready(function(e) {
        $('body').on('click', '.passingID', function() {
            var ids = $(this).attr('data-id');
            var amt = $(this).attr('data-amt');
   

            $("#idk").val(ids);
            $("#amtt").val(amt);

          
        });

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
				var prompt = confirm('Are you sure want to active Payment method?');
			}
			else if(status == false){
				var prompt = confirm('Are you sure want to deactive Payment method?');
            }
            if(prompt){
                $.ajax({
					url:"<?php echo base_url('admin/masterkey/changeactivestatus');?>",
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
       $('body').one('click','.delete',function(){
            var id = $(this).data('value');
            // alert(id);
            var prompt = confirm("Are you Sure you want to delete?");
            if(prompt){
                
                $.ajax({
                    url:"<?php echo base_url('adminpanel/masterkey/delete_userstatus'); ?>",
                    method:"POST",
                    data:{id:id},
                    success:function(data){
                        
                        if(data == 1){
                             swal("Deleted !", "You clicked the button!", "success");
                        }
                        else{
                            swal("Oops!", "Something Error!", "error");
                        }
                    }
                });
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