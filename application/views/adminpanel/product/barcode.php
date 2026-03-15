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
                                             <th style="background: #3f8ab9; color: white;">#</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Product</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Attribute</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Barcode</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Image</th>
                                             <th class="no-sort" style="background: #3f8ab9; color: white;">Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         <?php if(!empty($barcodelist)){ $i=0;
                                        //  echo PRE;print_r($barcodelist);die;
                                             foreach($barcodelist as $list){ $i++; 
                                                 $atta_value=json_decode($list['attr_value']);
                                                if(is_array($atta_value)){ 
                                                $name_array =getattr_name($atta_value,$this);
                                                $attrval_name_comb = implode(' X ',$name_array);
                                               }
                                                else{ 
                                                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status'=>'1','id'=>$atta_value),'single'); 
                                                   
                                                    $attrval_name_comb = $attrvalue_data['name'];
                                                }
                                             ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $list['product_name'];?></td>
                                            <td><?php echo $attrval_name_comb; ?></td>
                                            <td><?php echo $list['barcode'];?></td>
                                            <td><?php if(!empty($list['barcode_img'])){ ?><img src="<?php echo file_url($list['barcode_img']);?>" class="img-fluid" alt="Barcode"><?php } ?></td>
                                            <td>
                                            <?php if(!empty($list['barcode_img'])){ ?>
                                            <button type="button" class="btn btn-success printbtn" data-id="<?php echo $list['id']; ?>"><i class="fa fa-print"></i></button>
                                            <?php } ?>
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
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-center">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Print Barcode</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo base_url('admin/product/printbarcode'); ?>" method="POST">
        <input type="hidden" name="barcode_id" id="barcode_id">
        <label>Enter Print Qty <span class="text-danger">*</span></label>
        <input type="number" name="printqty" placeholder="Quantity" id="printqty" class="form-control" required>
        <input type="submit" name="submit" class="btn btn-sm btn-success m-3" value="Submit">
        </form>
      </div>
      
    </div>
  </div>
</div>  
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
} 
?>  
<script>
	$(document).ready(function(e) {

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
        $('body').on('click','.printbtn',function(e){
            var id=$(this).data('id');
            if(id!='' || id!=NaN){
                $('#barcode_id').val(id);
                $('#exampleModal').modal('show');
            }
            else{
                $('#exampleModal').modal('hide');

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
			 url:"<?php echo base_url('admin/inventory/get_attrvalue'); ?>",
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