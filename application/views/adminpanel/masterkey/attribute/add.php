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
                        	<div class="col-md-6">
                                <?php echo form_open_multipart('admin/masterkey/save_attribute');?>
                                <div id='form_sect'>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Category<span class='text-danger'>*</span></label>
                                    <div class="col-sm-12 col-md-6">
                                        <?php $category_option[] = '-- Select Category --'; ?>
                                        <!-- $category -->
                                        <!-- <php echo form_dropdown(array('name'=>'cat_id','id'=>'cat_id','class'=>'form-control','required'=>'true'),$catoption); ?> -->
                                           <?php echo form_dropdown(array('name'=>'cat_id','id'=>'cat_id','class'=>'form-control','required'=>'true'),$category); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Attribute Name <span class='text-danger'>*</span></label>
                                    <div class="col-sm-12 col-md-6">
                                        <?php echo form_input(array('type'=>'text','name'=>'name','id'=>'cat_name','class'=>'form-control','placeholder'=>'Enter Attribute Name','required'=>'true'));?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Attribute Value <span class='text-danger'>(optional)</span></label>
                                    <div class="col-10 col-sm-10 col-md-4">
                                        <?php echo form_input(array('type'=>'text','name'=>'values[]','id'=>'cat_name','class'=>'form-control','placeholder'=>'Default Values'));?>
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2">
                                        <button type='button' class='form-control btn-danger in_popup_add_btn'><i class='fas fa-plus'></i></button>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                </div>
                                <!-- <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Attribute Image <br/><span class='text-danger'>(optional,but image is required to show subcategory in homepage.So,choose wisely)</span></label>
                                    <div class="col-sm-12 col-md-6">
                                        <?php echo form_upload(array('name'=>'image','class'=>'form-control','id'=>'image'));?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div> -->
                                <div class="form-group row mt-4">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <?php //echo form_hidden('type','simple');?>
                                        <?php echo form_submit(array('name'=>'save_cat','id'=>'save_cat','value'=>'Save Attribute','class'=>'form-control btn btn-success'));?>
                                    </div>
                                    <div class="col-md-4"></div>                                    
                                </div>
                                <?php echo form_close();?>
                                <small style="color:green">Note: One attibute have multiple attibute values!...you can edit and add multiple values</small>
                            </div>
                            
                        	<div class="col-md-6 table-responsive">
                            	 <table class="table data-table stripe hover nowrap table-bordered"> 
                                     <thead>
                                         <tr>
                                             <th style="background: #3f8ab9; color: white;">#</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Category</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Attribute Name</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Attribute Values</th>
                                             <!-- <th class="no-sort">Slug</th> -->
                                             <?php if($role=='1'){ ?>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Action</th>
                                             <?php } ?>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($attributelist)){ $i=0;
                                             foreach($attributelist as $list){$i++; ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $list['cat_name'];?></td>
                                            <td><?php echo $list['name'];?></td>
                                            <td><?php if(!empty($list['value'])){echo implode(', ',json_decode($list['value']));}else{ echo '--';}?></td>
                                            <?php if($role=='1'){ ?>
                                            <td>
                                            <a href='<?php echo base_url("admin/masterkey/edit_attribute/$list[id]");?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <a data-table='attribute' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
                                                <i class='fas fa-trash'></i>
                                            </a>
                                            </td>
                                            <?php } ?>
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

        $('body').on('click','.my_delete',function(e) {
            var table = $(this).data('table');
            var id = $(this).data('deleteid');
			//alert(dlt);
			var prompt = confirm("Are you Sure want to delete?please not delete if selected attribute is used during add product !");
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

        $('body').on('change','#section_id',function(){
            var section_id = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/masterkey/ajax_getcategory');?>",
                method: "POST",
                async:false,
                data: { section_id : section_id },                
                success :function(data){                    
                    $('#cat_id').html(data);                    
                }
            })
        });	

        $('body').on('click', '.in_popup_add_btn', function() {
            var content = $(this).closest('.row').html();
            //console.log(content);
            $(this).closest('#form_sect').append('<div class="form-group row newrow">' + content + '</div>');
            $('.newrow').find('.in_popup_add_btn').removeClass('btn-danger in_popup_add_btn').addClass('btn-success in_popup_remove_btn').html('<i class="fas fa-trash" aria-hidden="true"></i>').closest('.row').removeClass('newrow');
        });

        $('body').on('click', '.in_popup_remove_btn', function() {
            $(this).closest('.row').remove();
        });
				
    });
</script>