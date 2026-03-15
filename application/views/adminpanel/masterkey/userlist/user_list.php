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
                                              <!-- <th class="no-sort">Customer</th> -->
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Name</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Email</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Mobile</th>
                                              <th class="no-sort" style="background: #3f8ab9; color: white;">Password</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Address</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">State</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">City</th>
                                             <!-- <th class="no-sort">Bankname</th>
                                             <th class="no-sort">Account no</th>
                                             <th class="no-sort">IFSC</th>
                                             <th class="no-sort">Saving Type</th>
                                             <th class="no-sort">Camera Image</th>
                                             <th class="no-sort">Jpg Image</th>
                                             <th class="no-sort">Pdf</th> -->
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($userlist)){ $i=0;
                                             foreach($userlist as $list){$i++; ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                             <!-- <td width='20%'><img src="<?php echo file_url($list['image_path']);?>" width="100%" alt='cat_image'/></td> -->
                                            <td><?php echo $list['name'];?></td>
                                            <td><?php echo $list['email'];?></td>
                                            <td><?php echo $list['mobile_no'];?></td>
                                            <td><?php echo $list['vp'];?></td>
                                            <td><?php echo $list['address'];?></td>
                                            <td><?php echo $list['state'];?></td>
                                            <td><?php echo $list['city'];?></td>
                                            <!-- <td><?php echo $list['bankname'];?></td>
                                            <td><?php echo $list['accountno'];?></td>
                                            <td><?php echo $list['ifsc'];?></td>
                                            <td><?php echo $list['saving_type'];?></td>
                                            <td><img src="../../<?php echo $list['upload_camera'];?>" width="70px;"></td>
                                            <td><img src="../../<?php echo $list['upload_jpg'];?>" width="70px;"></td>
                                            <td><a href="../../<?php echo $list['upload_pdf'];?>"><i class="fa fa-file-pdf-o" style="font-size:48px;color:red"></i></a></td>
                                           -->
                                            <td>
                                            <?php if($role=='1'){ ?>
                                            <!-- <a href='<?php echo base_url("admin/masterkey/editcategory/$list[id]");?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                <i class='fas fa-edit'></i>
                                            </a> -->
                                              <button  class="btn btn-sm btn-danger delete" data-value="<?php echo $list['id'] ;?>"><i class="fa fa-trash"></i> Block </button>
                                            <?php } ?>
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
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
<script>
	
	$(document).ready(function(e) {
        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');                    
        }); 

        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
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
                             location.reload();
                        }
                        else{
                            swal("Oops!", "Something Error!", "error");
                            location.reload();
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