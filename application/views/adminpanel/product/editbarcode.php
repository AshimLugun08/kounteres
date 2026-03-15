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
                                
                                <?php echo form_open_multipart('admin/product/updatebarcode');?>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Select Product<span class='text-danger'>*</span></label>
                                    <div class="col-sm-12 col-md-6">
                                        <?php echo form_dropdown(array('name'=>'prod_id','id'=>'prod_id','class'=>'form-control','required'=>'true'),$prodoption,$barcode['prod_id']); ?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Select Product Attribute<span class='text-danger'>*</span></label>
                                    <div class="col-sm-12 col-md-6">
                                    <select name="attr_value" id="attr_value" class="form-control">
                                        <option>-- Select Attribute --</option>
                                    </select>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-12 col-md-4 col-form-label">Enter Barcode<span class='text-danger'></span></label>
                                    <div class="col-sm-12 col-md-6">
                                        <?php echo form_input(array('name'=>'barcode','class'=>'form-control','id'=>'barcode','placeholder'=>'Enter Barcode','value'=>"$barcode[barcode]"));?>
                                    </div>
                                    <div class="col-md-2"></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                    <input type="hidden" name="barcode_id" id="barcode_id" value="<?php echo $barcode['id']; ?>">
                                    <input type="hidden" name="shop_id" id="shop_id" value="<?php echo $shopdetails['id']; ?>">
                                    <input type="hidden" class="form-control" value="<?= $barcode['barcode']; ?>" if() name="generate_barcode">
                                        <?php echo form_submit(array('name'=>'update_barcode','id'=>'save_barcode','value'=>'Update','class'=>'form-control btn btn-success'));?>
                                    </div>
                                    <div class="col-md-4"></div>                                    
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        	<div class="col-md-6 table-responsive">
                            	 <table class="table data-table stripe hover nowrap table-bordered"> 
                                     <thead>
                                         <tr>
                                             <th>#</th>
                                             <th class="no-sort">Product</th>
                                             <th class="no-sort">Attribute</th>
                                             <th class="no-sort">Barcode</th>
                                             <th class="no-sort">Image</th>
                                             <th class="no-sort">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($barcodelist)){ $i=0;
                                             foreach($barcodelist as $list){$i++; 
                                                $atta_value=json_decode($list['attr_value']);
                                                if(is_array($atta_value)){ 
                                                $name_array = $this->getattr_name($atta_value,$this);
                                                $attrval_name_comb = implode(' X ',$name_array);
                                                }else{ $attrvalue_data = $this->Master_model->getall_attributevalue(array('status'=>'1','id'=>$atta_value),'single'); 
                                                    $attrval_name_comb = $attrvalue_data['name'];
                                                }
                                             ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $list['product_name'];?></td>
                                            <td><?php echo $attrval_name_comb;?></td>
                                            <td><?php echo $list['barcode'];?></td>
                                            <td><?php if(!empty($list['image'])){ ?><img src="<?php echo file_url($list['image']);?>" class="img-fluid" alt="Barcode"><?php } ?></td>
                                            <td>
                                            <a href='<?php echo base_url("admin/product/editbarcode/$list[id]");?>' class='btn btn-info btn-sm hoverable' data-container="body" data-toggle="popover" data-placement="top" data-content="Edit">
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <!-- <a data-table='barcode' data-deleteid='<?php echo $list['id']; ?>' class='btn btn-danger btn-sm hoverable my_delete' data-container="body" data-toggle="popover" data-placement="top" data-content="Delete">
                                                <i class='fas fa-trash'></i>
                                            </a> -->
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
        </div>
    </section>    
<script>
    <?php
    function getattr_name($array,$e){ 
    if(!empty($array)){ 
        $name_array = array();
        foreach($array as $arr){
            $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
            $name_array[] = $attrvalue_data['name'];
        }
        return $name_array;
    }
} ?>
	
	$(document).ready(function(e) {
        var product_id=$('#prod_id').val();
        var shop_id=$('#shop_id').val();
		 $.ajax({
			 url:"<?php echo base_url('admin/inventory/get_attrvalue')?>",
			 method:"POST",
			 data:{id:product_id,shop_id:shop_id},
			 dataType:"JSON",
			 success: function(data)
			 {
                console.log(data);
				$('#attr_value').html(data);
                $('#attr_value').val('<?php echo $barcode['attr_value']; ?>');
			}
			 });

        $('.hoverable').mouseenter(function(){
            //$('[data-toggle="popover"]').popover();
            $(this).popover('show');                    
        }); 
        
        $('.hoverable').mouseleave(function(){
            $(this).popover('hide');
        });

        $('#prod_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Product --'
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
        $('body').on('change','#prod_id',function(){
		var product_id=$(this).val();
        var shop_id=$('#shop_id').val();
		 $.ajax({
			 url:"<?php echo base_url('admin/inventory/get_attrvalue')?>",
			 method:"POST",
			 data:{id:product_id,shop_id:shop_id},
			 dataType:"JSON",
			 success: function(data)
			 {
                console.log(data);
				$('#attr_value').html(data);
			}
			 });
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