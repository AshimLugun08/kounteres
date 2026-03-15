<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border">
                        <div class="card-title"><?php echo $title ;?> </div>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo base_url('adminpanel/stock/insertstock') ;?>" enctype="multipart/form-data" method="post" accept-charset="utf-8">                        	
                            <div class="form-group row">
                                <label class="col-md-1">Date <span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                    <input type="datetime" name="made_on"  value="<?php echo date('Y-m-d H:i:s');?>" class="form-control" required readonly>
                                </div> 
                                <label class="col-md-1">Barcode</label>
                                <div class="col-md-2">
                                <input type="text" id="barcode" class="form-control" placeholder="Scan Product">
                                </div>
                                <label class="col-md-1">Product <span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                    <select name="pid" id="product_id" class="form-control">
                                        <option value="">Select Product</option>
                                        <?php 
                                            if(is_array($product)){
                                                foreach($product as $data){
                                            ?>
                                            <option value="<?php echo $data['id'] ;?>"><?php echo $data['product_name'] ;?></option>
                                            <?php } } ?>  
                                    </select>
                                </div>
                                 <label class="col-md-1" style="display:none"> </label>
                                <!-- <label class="col-md-1">HSN/SAC </label> -->
                                <div class="col-md-2"  style="display:none">
                                   <input type="hidden" step="any" name="hsn" id="hsn" class="form-control" placeholder="Enter HSN Code">
                                </div>
                                <label class="col-md-1 mt-2">Select Attribute <span class="text-danger">*</span></label>
                                <div class="col-md-2 mt-2">
                                <select name="attr_value" id="attr_value" class="form-control">
                                    <option value="">Select Attribute</option>    
                                </select>
                                </div>
                                
                               
                            </div>
                            <div class="form-group row">
                         
                            <label class="col-md-1 mt-2" style="display:none">Batch No. <span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2" style="display:none">
                                <select name="batch_id" id="batch_id" class="form-control">
                                    <option value="">Select Batch</option>    
                                </select>
                                </div>
                           <!--  <label class="col-md-1 mt-2">R.V <span class="text-danger">*</span></label>
                                <div class="col-md-2">
                                <input type="number" step="any" name="rv" id="rv" placeholder="Enter R.V" class="form-control" readonly>
                                </div> -->
                                <!-- <label class="col-md-1 mt-2">Profit <span class="text-danger">*</span></label>
                                <div class="col-md-2 mt-2"> -->
                                <input type="hidden" step="any" name="profit" id="profit" placeholder="Enter Profit" class="form-control" readonly>
                                <!-- </div> -->
                                  <label class="col-md-1 mt-2">MRP <span class="text-danger">*</span> </label>
                                <!-- <label class="col-md-1 mt-2">MRP <br> (NON-Club Price)<span class="text-danger">*</span> </label> -->
                                <div class="col-md-2 mt-2">
                                <input type="text" name="mrp" id="mrp" placeholder="Enter MRP" class="form-control" readonly>
                                </div>
                           
                                                              <label class="col-md-1 mt-2">offer Price<span class="text-danger">*</span></label>
                                <!-- <label class="col-md-1 mt-2">Club Price<span class="text-danger">*</span></label> -->
                                 <!-- <label class="col-md-1 mt-2">Disc (%)<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="text" name="disc" id="disc" placeholder="Enter Disc (%)" class="form-control">
                                </div> -->
                                <div class="col-md-2 mt-2">
                                <input type="text" name="online_price" id="online_price" placeholder="Enter Price" class="form-control" readonly>
                                </div>
                                <label class="col-md-1 mt-2">Disc (%)<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="text" name="disc" id="disc" placeholder="Enter Disc (%)" class="form-control">
                                </div>
                                <label class="col-md-1 mt-2">GST Rate <span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                <select name="gstrate" id="gstrate" class="form-control" readonly>
                                        <option value="">Select GST</option>
                                        <?php 
                                            if(!empty($gst)){
                                                foreach($gst as $g){
                                            ?>
                                            <option value="<?php echo $g['rate'] ;?>"><?php echo $g['gst_name'] ;?></option>
                                            <?php } } ?>  
                                    </select>
                                </div>
                                <label class="col-md-1 mt-2" style="display:none">TAX<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2" style="display:none">
                                <select name="tax" id="tax" class="form-control">
                                        <option value="include">Included</option>
                                        <option value="exclude">Excluded</option>     
                                    </select>
                                </div>
                                
                                
                                <input type="hidden" name="gsttype" id="gsttype" value="CGST">
                          
                            </div>
                            <div class="form-group row">
                            <!-- <label class="col-md-1 mt-2">Purchase Rate<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2"> -->
                                <input type="hidden" name="rate" id="rate" placeholder="Enter Rate" class="form-control">
                                <!-- </div> -->
                                <!-- <label class="col-md-1 mt-2">Disc (%)<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="text" name="disc" id="disc" placeholder="Enter Disc (%)" class="form-control">
                                </div> -->
                                <!-- <label class="col-md-1 mt-2">Base Price<span class="text-danger">*</span> </label> -->
                                <!-- <div class="col-md-2 mt-2"> -->
                                <input type="hidden" name="base_price" id="base_price" value="0" placeholder="Enter Base Price" class="form-control">
                                <!-- </div> -->
                                <!-- <label class="col-md-1">Online Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                    <input type="text" name="online_price" id="online_price" placeholder="Enter Club Price" class="form-control">
                                </div> -->
                                <!-- <label class="col-md-1">Store Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2"> -->
                                    <input type="hidden" name="store_price" id="store_price" value="0" placeholder="Enter Store Price" class="form-control">
                                <!-- </div> -->
                                <!-- <label class="col-md-1">Member Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2"> -->
                                    <input type="hidden" name="member_price" id="member_price" placeholder="Enter Member Price" class="form-control">
                                <!-- </div> -->
                                <label class="col-md-1">Stock Quantity </label>
                                <div class="col-md-2">
                                    <input type="text" name="stockquantity" id="stockquantity" placeholder="Stock Quantity" class="form-control" readonly style="cursor:not-allowed;">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                            <label class="col-md-1 mt-2">Add Quantity <span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="text" name="quant" value="" id="stock" placeholder="Quantity" class="form-control" required>
                                </div>
                                <label class="col-md-1 mt-2">Manufacturing Date<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="date" name="mfd" id="mfd" max="<?php echo date('Y-m-d', strtotime('-1day')); ?>" class="form-control">
                                </div>
                                <label class="col-md-1 mt-2">Expiry Date</label>
                                <div class="col-md-2 mt-2">
                                    <input type="date" name="expiry" id="expiry" min="<?php echo date('Y-m-d', strtotime('+1day')); ?>" class="form-control">
                                </div>
                            </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5"></div>
                                <div class="col-sm-2 mb-2">
                                <input type="hidden" name="shop_id" id='shop_id' value="<?php echo $shop_id; ?>">
                                <input type="hidden" name="role" id='role' value="<?php echo $this->session->userdata('role'); ?>">
                                <input type="submit" name="add_stock" value="Add Stock" class="btn btn-success btn-block btn-sm">
                            </div>
                        </form>                   
                    </div>
                </div>
            </div>
        </div>
    </div>  
</section>
<script>
$(document).ready(function(){
    $('#barcode').change(function() {
            var barcode = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/shop/scanproduct') ?>",
                method: "POST",
                async:false,
                data: {
                    barcode: barcode
                },
                dataType:"JSON",
                success: function(data) {
                    if (data != 0) {
                        $('#product_id').val(data.prod_id);
                        $('#product_id').trigger('change');
                            setTimeout(function(){
                            $('#attr_value').val(data.attr_value);
                            $('#attr_value').trigger('change');
                        },500);
                    $('#barcode').val('');
                    $('#barcode').focus();
                    }else{
                        alert("Invailid Barcode !!");
                        $('#barcode').val('');
                    }
                }
            });
        });
        
    $('#attr_value').change(function(){
        // var product_id = $('#product_id').val();
        // var attr_value = $(this).val();
        // var shop_id = $('#shop_id').val();
        var pid = $('#product_id').val();
        var attr_value = $(this).val();
     
        var shop_id = $('#shop_id').val();
        $.ajax({
            //    url:"<php echo base_url('adminpanel/stock/batch_data')?>",
                 url:"<?php echo base_url('adminpanel/stock/get_batch')?>",
               method:"POST",
               dataType:'json',
               data:{pid:pid,attr_value:attr_value,shop_id:shop_id},
               success:function(data){
                    $('#rv').val(data['rv']);
                    $('#profit').val(data['profit']);
                    $('#pv').val(data['pv']);
                    $('#mrp').val(data['mrp']);
                    $('#rate').val(data['rate']);
                    $('#base_price').val(data['base_price']);
                    $('#online_price').val(data['online_price']);
                    $('#store_price').val(data['store_price']);
                    $('#member_price').val(data['member_price']);
                    $('#disc').val(data['disc']);
                    $('#stockquantity').val(data['quant']);
                    // if(batch_no!="new_batch"){
                    // $('#tax').attr('readonly',true);
                    // $('#disc').attr('readonly',true);
                    // $('#rate').attr('readonly',true);
                    // $('#base_price').attr('readonly',true);
                    // }else{
                    // $('#tax').removeAttr('readonly',true);
                    // $('#disc').removeAttr('readonly',true);
                    // $('#rate').removeAttr('readonly',true);
                    // $('#base_price').removeAttr('readonly',true);
                    // }
               }
          });
        // $.ajax({
        //        url:"<?php echo base_url('adminpanel/stock/get_batch')?>",
        //        method:"POST",
        //        data:{pid:product_id,attr_value:attr_value,shop_id:shop_id},
		// 	   dataType:"JSON",
        //        success:function(data){
        //             $('#batch_id').html(data);
        //        }
        //   });
    });  var pid = $('#product_id').val();
        var attr_value = $('#attr_value').val();
        var batch_no=$(this).val();
        var shop_id = $('#shop_id').val();
    $('#batch_id').change(function(){
      
        $.ajax({
               url:"<?php echo base_url('adminpanel/stock/batch_data')?>",
               method:"POST",
               dataType:'json',
               data:{pid:pid,attr_value:attr_value,batch_no:batch_no,shop_id:shop_id},
               success:function(data){
                    $('#rv').val(data['rv']);
                    $('#profit').val(data['profit']);
                    $('#pv').val(data['pv']);
                    $('#mrp').val(data['mrp']);
                    $('#rate').val(data['rate']);
                    $('#base_price').val(data['base_price']);
                    $('#online_price').val(data['online_price']);
                    $('#store_price').val(data['store_price']);
                    $('#member_price').val(data['member_price']);
                    $('#disc').val(data['disc']);
                    $('#stockquantity').val(data['quant']);
                    // if(batch_no!="new_batch"){
                    // $('#tax').attr('readonly',true);
                    // $('#disc').attr('readonly',true);
                    // $('#rate').attr('readonly',true);
                    // $('#base_price').attr('readonly',true);
                    // }else{
                    // $('#tax').removeAttr('readonly',true);
                    // $('#disc').removeAttr('readonly',true);
                    // $('#rate').removeAttr('readonly',true);
                    // $('#base_price').removeAttr('readonly',true);
                    // }
               }
          });
    });
    $('#product_id').change(function(e){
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
        $('#product_id').change(function(e){
		var product_id=$(this).val();
        var shop_id=$('#shop_id').val();
		 $.ajax({
			 url:"<?php echo base_url('admin/stock/get_hsn')?>",
			 method:"POST",
			 data:{pid:product_id,shop_id:shop_id},
			 dataType:"JSON",
			 success: function(data)
			 {
				$('#hsn').val(data['hsn']);    
                $('#gstrate').val(data['gst_rate']);  
			}
			 });
		 });

});
</script>