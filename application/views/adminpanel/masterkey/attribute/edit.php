<section class="content">
      <div class="container-fluid">
    	<div class="row">
        	<div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <span class="float-right"><a href='<?php echo base_url('admin/masterkey/attribute');?>'><button type="button" class="btn btn-sm btn-danger">BACK</button></a></span>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <?php echo form_open_multipart('admin/masterkey/update_attribute');?>
                            <div id='form_sect'>
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-4 col-form-label">Category<span class='text-danger'>*</span></label>
                                <div class="col-sm-12 col-md-6">
                                    <?php echo form_dropdown(array('name'=>'cat_id','id'=>'cat_id','class'=>'form-control','required'=>'true'),$catoption,$oneattribute['cat_id']); ?>
                                </div>
                                <div class="col-md-2"></div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-4 col-form-label">Attribute Name <span class='text-danger'>*</span></label>
                                <div class="col-sm-12 col-md-6">
                                    <?php echo form_input(array('type'=>'text','name'=>'name','id'=>'cat_name','class'=>'form-control','placeholder'=>'Enter Attribute Name','required'=>'true','value'=>$oneattribute['name']));?>
                                </div>
                                <div class="col-md-2"></div>
                            </div>                            
                            <?php if(!empty($oneattribute['value'])){
                                $attributes = json_decode($oneattribute['value']);
                                $attributes_id = json_decode($oneattribute['attrvalue_id']);
                                foreach($attributes as $key=>$value){ ?>
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-4 col-form-label">Attribute Value <span class='text-danger'>(optional)</span></label>
                                <div class="col-10 col-sm-10 col-md-4">
                                    <input type="hidden" name='attrvalue_id[]' value='<?php echo $attributes_id[$key];?>' />
                                    <?php echo form_input(array('type'=>'text','name'=>'values[]','id'=>'cat_name','class'=>'form-control','placeholder'=>'Default Values','value'=>$value));?>
                                </div>
                                <div class="col-2 col-sm-2 col-md-2">
                                    <button type='button' class='form-control btn-success in_popup_remove_btn'><i class='fas fa-trash'></i></button>
                                </div>
                                <div class="col-md-2"></div>
                            </div>
                            <?php }
                            }?>
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-4 col-form-label">Attribute Value <span class='text-danger'>(optional)</span></label>
                                <div class="col-10 col-sm-10 col-md-4">
                                    <input type="hidden" name='attrvalue_id[]' value='-1' />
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
                                    <?php echo form_hidden('edit_id',$oneattribute['id']);?>
                                    <?php echo form_submit(array('name'=>'save_cat','id'=>'save_cat','value'=>'Update Attribute','class'=>'form-control btn btn-success'));?>
                                </div>
                                <div class="col-md-4"></div>                                    
                            </div>
                            <?php echo form_close();?>
                        </div>   
                        <div class="col-md-2"></div>                     	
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
            console.log(content);
            $(this).closest('#form_sect').append('<div class="form-group row newrow">' + content + '</div>');
            $('.newrow').find('.in_popup_add_btn').removeClass('btn-danger in_popup_add_btn').addClass('btn-success in_popup_remove_btn').html('<i class="fas fa-trash" aria-hidden="true"></i>').closest('.row').removeClass('newrow');
        });

        $('body').on('click', '.in_popup_remove_btn', function() {
            $(this).closest('.row').remove();
        });
				
    });
</script>