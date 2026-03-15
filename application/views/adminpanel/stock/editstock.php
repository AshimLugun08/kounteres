<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border">
                        <div class="card-title"><?php echo $title ;?> </div>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo base_url('adminpanel/stock/updatestock') ;?>" enctype="multipart/form-data" method="post" accept-charset="utf-8">                        	
                            <div class="form-group row">
                                <label class="col-md-1">Date <span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                    <input type="datetime" name="made_on"  value="<?php echo date('Y-m-d H:i:s');?>" class="form-control" required readonly>
                                </div> 
                                <label class="col-md-1">Product <span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                    <select name="pid" id="product_id" class="form-control" readonly>
                                        <option value="">Select Product</option>
                                        <?php 
                                            if(is_array($product)){
                                                foreach($product as $data){
                                             if($data['id'] == $stockdetail['pid']  ){ ?>

                                            <option value="<?php echo $data['id'] ;?>" selected><?php echo $data['product_name'] ;?></option>
                                            <?php }else{ ?>

                                                <option value="<?php echo $data['id'] ;?>" ><?php echo $data['product_name'] ;?></option>
                                           <?php } } } ?>  
                                    </select>
                                </div>
                                <!-- <label class="col-md-1 mt-2">Select Attribute <span class="text-danger">*</span></label>
                                <div class="col-md-2 mt-2">
                                <select name="attr_value" id="attr_value" class="form-control">
                                    <option value="">Select Attribute</option>    
                                </select> -->
                                <!-- </div> -->
                           <!--  <label class="col-md-1">R.V. <span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                <input type="number" step="any" name="rv" id="rv" value="<php echo $stockdetail['rv']; ?>"  class="form-control" required>
                                </div> -->
                              <!--   <label class="col-md-1">Profit<span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                <input type="number" step="any" name="profit" id="profit" value="<php echo $stockdetail['profit']; ?>"  class="form-control" required>
                                </div> -->
                               
                                <!-- <input type="hidden" step="any" name="pv" id="pv" value="<php echo $stockdetail['pv']; ?>"  class="form-control" required> -->
                                
                           
                      
                            </div>
                                <div class="form-group row">  
                                         <label class="col-md-1 mt-2">MRP<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                <input type="text" name="mrp" id="mrp" value="<?php echo $stockdetail['mrp']; ?>" class="form-control" required readonly>
                                </div>
                                <label class="col-md-1 mt-2">offer Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                <input type="text" name="online_price" id="online_price" value="<?php echo $stockdetail['online_price']; ?>" class="form-control" required readonly>
                                </div>
                                <label class="col-md-1 mt-2">Disc (%)<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="text" name="disc" id="disc"  value="<?php echo $stockdetail['rate']; ?>" placeholder="Enter Disc (%)" class="form-control" required readonly>
                                </div>
                                <label class="col-md-1 mt-2">GST Rate <span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <?php $ress=$this->db->get_where('product',array('id'=>$stockdetail['pid']))->row_array(); ?>
                                <select name="gstrate" id="gstrate" class="form-control" readonly>
                                        <option value="">Select GST</option>
                                        <?php 
                                            if(!empty($gst)){
                                                foreach($gst as $g){
                                            if($ress['gst_rate']== $g['rate']){ ?>

                                            <option value="<?php echo $g['rate'] ;?>" selected><?php echo $g['gst_name'] ;?></option>
                                            <?php }else{ ?> 
                                                <option value="<?php echo $g['rate'] ;?>"><?php echo $g['gst_name'] ;?></option>
                                        <?php }  } } ?>  
                                    </select>
                                </div>
                       
                            
                                <!-- <label class="col-md-1">GST Rate <span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                <select name="gstrate" id="gstrate" class="form-control" required>
                                    <option value="">Select GST</option>
                                        <php 
                                            if(!empty($gst)){
                                                foreach($gst as $g){ ?>
                                            <option value="<php echo $g['rate'] ;?>" <php if($g['rate']==$stockdetail['gstrate']){ echo "selected";} ?>><?php echo $g['gst_name'] ;?></option>
                                            php } } ?>  
                                    </select>
                                </div> -->
                                <!-- <label class="col-md-1">TAX<span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                <select name="tax" id="tax" class="form-control">
                                        <option value="include" <php if($stockdetail['tax']=="include") { echo "selected"; }?>>Included</option>
                                        <option value="exclude" <php if($stockdetail['tax']=="exclude") { echo "selected"; }?>>Excluded</option>     
                                    </select>
                                </div> -->
                                <!-- <label class="col-md-1">Purchase Rate<span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                <input type="text" name="rate" id="rate" value="<php echo $stockdetail['rate']; ?>" placeholder="Enter Rate" class="form-control" required>
                                </div> -->
                            </div>
                
                            <div class="form-group row">  
                            <label class="col-md-1 t-2">Quantity <span class="text-danger">*</span> </label>
                                <div class="col-md-2 t-2">
                                    <input type="text" name="quant" value="<?php echo $stockdetail['quant']; ?>" id="stock" placeholder="Quantity" class="form-control" required>
                                </div>
                            <label class="col-md-1 mt-2">Manufacturing Date<span class="text-danger">*</span> </label>
                                <div class="col-md-2 mt-2">
                                    <input type="date" name="mfd" id="mfd" max="<?php echo date('Y-m-d', strtotime('-1day')); ?>" value="<?php echo $stockdetail['mfd']; ?>" class="form-control">
                                </div>
                                <label class="col-md-1 mt-2">Expiry Date</label>
                                <div class="col-md-2 mt-2">
                                    <input type="date" name="expiry" id="expiry" value="<?php echo $stockdetail['expiry']; ?>" min="<?php echo date('Y-m-d', strtotime('+1day')); ?>" class="form-control">
                                </div>          
                               
                             
                                <!-- <label class="col-md-1">Base Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                <input type="text" name="base_price"  value="<?php echo $stockdetail['base_price']; ?>" id="base_price" placeholder="Enter Base Price" class="form-control" required>
                                </div> -->
                            
                            </div>
                            <div class="form-group row">
                                <!-- <label class="col-md-1">Online Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2">
                                    <input type="text" name="online_price" value="<?php //echo $stockdetail['online_price']; ?>" id="online_price" placeholder="Enter Online Price" class="form-control">
                                </div> -->
                                <!-- <label class="col-md-1">Store Price<span class="text-danger">*</span> </label>
                                <div class="col-md-2"> -->
                                    <input type="hidden" name="store_price" id="store_price" value="<?php echo $stockdetail['store_price']; ?>" placeholder="Enter Store Price" class="form-control">
                                <!-- </div> -->
                                <!-- <label class="col-md-1">Member Price<span class="text-danger">*</span></label>
                                <div class="col-md-2"> -->
                                    <input type="hidden" name="member_price" id="member_price" placeholder="Enter Member Price" value="<?php echo $stockdetail['member_price']; ?>" class="form-control">
                                <!-- </div> -->
                              
                            </div>
                            </div>
                            <div class="row">
                                <div class="col-md-5"></div>
                                <div class="col-sm-2 mb-2">
                                    <input type="hidden" name="id" value="<?php echo $stockdetail['id']; ?>">
                                    <input type="hidden" name="shop_id" value="<?php echo $stockdetail['shop_id']; ?>">
                                    <input type="hidden" name="role" value="<?php echo $stockdetail['role']; ?>">
                                <input type="submit" name="update_stock" value="Update Stock" class="btn btn-success btn-block btn-sm">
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
    $('#attr_value').change(function(){
        var product_id = $('#product_id').val();
        var attr_value = $(this).val();
        var shop_id = $('#shop_id').val();
        $.ajax({
               url:"<?php echo base_url('adminpanel/stock/get_batch')?>",
               method:"POST",
               data:{pid:product_id,attr_value:attr_value,shop_id:shop_id},
			   dataType:"JSON",
               success:function(data){
                    $('#batch_id').html(data);    
               }
          });
    });
    $('#batch_id').change(function(){
        var pid = $('#product_id').val();
        var attr_value = $('#attr_value').val();
        var batch_no=$(this).val();
        var shop_id = $('#shop_id').val();
        $.ajax({
               url:"<?php echo base_url('adminpanel/stock/batch_data')?>",
               method:"POST",
               dataType:'json',
               data:{pid:pid,attr_value:attr_value,batch_no:batch_no,shop_id:shop_id},
               success:function(data){
                   console.log(data);
                    $('#bv').val(data['bv']);
                    $('#mrp').val(data['mrp']);
                    $('#rate').val(data['rate']);
                    $('#base_price').val(data['base_price']);
                    $('#online_price').val(data['online_price']);
                    $('#store_price').val(data['store_price']);
                    $('#member_price').val(data['member_price']);
                    $('#disc').val(data['disc']);
                    $('#gstrate').val(data['gstrate']);
                    $('#stockquantity').val(data['quant']);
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
			}
			 });
		 });

});
</script>