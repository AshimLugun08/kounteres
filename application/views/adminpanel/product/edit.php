<!-- <php die; ?> -->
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
                    <div class="col-md-12">
                        <?php echo form_open_multipart('admin/product/update_product','id="myform"'); ?>

                        <input type="hidden" name="pid" value=<?php echo $productdata[0]['id']; ?>>
                        <h4><?php echo $productdata[0]['product_name'];?></h4><hr/>
                        <table class="table table-bordered table-responsive" width="100%">                            
                            <tr>
                                <th>Product Name</th>
                                <th>Product Code</th>
                                <th style="display:none">Category</th>
                                <th>Category</th>
                                <th>SubCategory</th>
                                <th>GST</th>
                                <!-- <th>Manufacture Date</th>
                                <th>Expiry Date</th> -->
                                <th>Delivery Charge</th>
                       
                            </tr>                            
                            <tr>
                                <td>
                                    <?php echo form_input(array('name'=>'product_name','class'=>'form-control','id'=>'product_name','value'=>$productdata[0]['product_name'],'placeholder'=>'Enter Product Name'));?>
                                </td>
                                <td><?php echo $productdata[0]['pcode'];?></td>
                                <td style="display:none">
                                <?php echo form_dropdown(array('name'=>'cat_id','id'=>"maincat_id",'class'=>'maincat_id form-control'),$maincatoption);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"subcat_id",'id'=>"subcat_id",'class'=>'subcat_id form-control'),$subcatoption,$productdata[0]['subcat_id']);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"lowcat_id",'id'=>"lowcat_id",'class'=>'form-control'),$lowcatoption,$productdata[0]['lowcat_id']);?>
                                <!-- ,'multiple'=>'multiple' -->
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"gst_rate",'id'=>"lowcat_id",'class'=>'form-control'),$gstrateoption,$productdata[0]['gst_rate']);?>
                                <!-- ,'multiple'=>'multiple' -->
                            </td>
                                <!-- <td>
                                <php echo form_input(array('type'=>'date','name'=>'exp_delivery','class'=>'form-control','id'=>'exp_delivery','value'=>$productdata[0]['exp_delivery']));?>
                                  </td>
                              <td>
                                <php echo form_input(array('type'=>'date','name'=>'exp_delivery','class'=>'form-control','id'=>'exp_delivery','value'=>$productdata[0]['exp_delivery']));?>
                                  </td> -->
                                  <td>
                                <?php echo form_input(array('type'=>'number','name'=>'delivery_charge','class'=>'form-control','id'=>'exp_delivery','value'=>$productdata[0]['delivery_charge']));?>
                                  </td>
                                <!-- <td>
                                <php echo form_input(array('type'=>'number','step'=>'0.01','name'=>'shipping_chrg','id'=>'shipping_chrg','min'=>'0.00','value'=>'0.00','class'=>'form-control','value'=>$productdata[0]['shipping_chrg']));?>
                                </td>
                                <php // if(!empty($productdata[0]['size_id'])){ ?>
                                <td>
                                <php echo form_dropdown(array('name'=>"size_id[]",'id'=>"size_id",'class'=>'form-control','multiple'=>'multiple'),$sizeoption);?>
                                </td>
                                <php // } if(!empty($productdata[0]['color_id'])){ ?>
                                <td>
                                <php echo form_dropdown(array('name'=>"color_id[]",'id'=>"color_id",'class'=>'form-control','multiple'=>'multiple'),$coloroption);?>
                                </td> -->
                                <!-- <php  } ?> -->
                            </tr> 
                            <tr>
                              
                                <th colspan="10">
                                    Product Description
                                </th> 
                                <tr colspan="10">
                                    <td colspan="11">
                                    <div class="form-group row">
                                    <!-- <label class="col-sm-12 col-md-2 col-form-label">Product Description<span class="text-danger">*</span> </label> -->
                                    <div class="col-md-12">
                                        <?php echo form_textarea(array('name' => 'desp', 'id' => 'product_desp', 'class' => 'form-control ckeditor'),$productdata[0]['desp']); ?>
                                    </div>
                                </div>
                                    </td>
                                </tr>
                                                                                          
                            </tr>
                            <tr>
                              
                              <th colspan="10">
                                 Update Product Image
                              </th> 
                              <tr colspan="10">
                                  <td colspan="11">
                                  <div class="form-group row">
                                  <!-- <label class="col-sm-12 col-md-2 col-form-label">Product Description<span class="text-danger">*</span> </label> -->
                                        <!-- <div class="form-group row"> -->
                                <label class="col-sm-12 col-md-2 col-form-label">Product Images<span class="text-danger">*</span></label>
                                    <div class="col-sm-12 col-md-4">
                                        <fieldset class='scheduler-border' id='attri_section'>
                                            <div class="copy_div">
                                                <div class="row">
                                                    <div class="col-sm-11">
                                                        <input type="file" name="variant_image[]" class="form-control bsf upload-file" id="imgall" onchange="readURL(this);" >
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <button type='button' class="btn btn-success btn-sm addbsf" data-max-size="102400"><i class="fas fa-plus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    <!-- </div> -->
                            </div>
                            <small><b>Note: Here you can replace all product image!(to change single image go to product list > Action > add images icon! </b></small>
                              </div> 
                                  </td>
                              </tr>
                                                                                        
                          </tr>
                            <!-- <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Product Images<span class="text-danger">*</span></label>
                                    <div class="col-sm-12 col-md-4">
                                        <fieldset class='scheduler-border' id='attri_section'>
                                            <div class="copy_div">
                                                <div class="row">
                                                    <div class="col-sm-11">
                                                        <input type="file" name="variant_image[]" class="form-control bsf upload-file" id="imgall" onchange="readURL(this);" required>
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <button type='button' class="btn btn-success btn-sm addbsf" data-max-size="102400"><i class="fas fa-plus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                            </div> -->
            
                            <!-- <tr>
                                <td width='20%'>
                                <php echo form_input(array('name'=>'product_name','class'=>'form-control','id'=>'product_name','value'=>$productdata[0]['product_name'],'placeholder'=>'Enter Product Name'));?>
                                    
                                </td>
                            
                                                            
                            </tr>  -->
                        
                        </table>  
                        
                        <fieldset class='scheduler-border' id='attri_section'>
                            <?php if(!empty($productdata[0]['attr_id'])){
                                $attribute_jsonarray = json_decode($productdata[0]['attr_id']);
                                $attributevalue_jsonarray = json_decode($productdata[0]['attr_value']);
                                $it = -1;
                                foreach($attribute_jsonarray as $attribute){ $it++;$attrvalue_option = array();
                                ?>
                            <div class="copy_div">
                            <div class="form-group row">
                                <label class="col-sm-12 col-md-2 col-form-label">Attribute<span class='text-danger'>*</span></label>
                                <div class="col-sm-12 col-md-3">   
                                    <select name="attr_id[]" id="attr_id" class="attr_id form-control" required>
                                        <option value="">-- Select Attribute --</option>                                                                      
                                    <?php
                                    if(!empty($attributelist)){
                                        foreach($attributelist as $attr){
                                            
                                            $attribute_option[$attr['id']] = $attr['name']; ?>
                                        <option value="<?php echo $attr['id'];?>" <?php if($attribute == $attr['id']){ echo 'selected';}elseif(in_array($attr['id'],$attribute_jsonarray) && $attribute != $attr['id']){ echo ' disabled';}?> ><?php echo $attr['name']; ?></option>
                                    <?php }
                                    }?>
                                    </select>

                                </div>
                                <div class="col-sm-12 col-md-4 attr_valuepart">                                    
                                    <?php 
                                    $attrvalue_option[''] = '-- Select Attribute Value --';
                                    $attrvaluelist = $this->Master_model->getall_attributevalue(array('attr_id'=>$attribute,'status'=>'1'),'all');
                                    if(!empty($attrvaluelist)){
                                        foreach($attrvaluelist as $attrvalue){
                                            $attrvalue_option[$attrvalue['id']] = $attrvalue['name'];
                                        }
                                    }                                                  
                                    ?>
                                    <?php echo form_dropdown(array('name'=>"attr_value[$it][]",'id'=>"attr_value_$it",'class'=>'form-control attr_value','multiple'=>true),$attrvalue_option,$attributevalue_jsonarray[$it]); ?>
                                </div>
                                <div class="col-sm-12 col-md-1 text-center" style="visibility: hidden;">
                                    <input type='hidden' class="hid_val" value='<?php echo $it;?>'/>
                                    <?php if($it == 0){?>
                                    <button type='button' class="btn btn-success addsecbtn" ><i class="fas fa-plus"></i></button>
                                    <?php }else{?>
                                    <button type='button' class="btn btn-danger removesectbtn"><i class="fas fa-trash"></i></button>
                                    <?php } ?>
                                </div>
                                <div class="col-sm-12 col-md-1">Select For Price Variant</div>
                                <div class="col-sm-12 col-md-1 text-center">
                                    <?php $priced_attrribute = json_decode($productdata[0]['price_attr']);?>
                                    <input type='checkbox' name="<?php echo "price_variant[$it]"; ?>" class="form-control price_variant" value='1' <?php if(in_array($attribute,$priced_attrribute)){ echo 'checked';}else{ echo '';}?>/>
                                </div>
                            </div>                            
                            </div>
                            <?php }  } ?>
                            </fieldset>
                       
                            <button type="button" id='generate_table' class="btn btn-secondary">Re-generate Price Entry Table</button>
                            <fieldset class='' id="price_table" style="margin-top:20px !important">
                                <table class="table table-bordered">
                                <thead>
                                    <tr>
                                    <th>Attribute Name</th>
                               <!--      <th>Barcode</th> -->
                                    <th>Attribute M.R.P <br> (Non-Club Price)</th>
                                    <th>Attribute OfferPrice <br> (Club Price)</th>
                                   <!--  <th>Profit</th>
                                    <th>R.V</th> -->
                                    <!-- <th>P.V</th> -->
                                    <th>Discount/Cashback(%)</th>
                                    <th>Available</th>
                                    <th>Primary</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                if(!empty($productdata)){
                                    foreach($productdata as $prod_detail){ 
                                        $attrvalue_id = json_decode($prod_detail['price_attr']);   

                                        $name_array = getattr_name($attrvalue_id,$this);   
                                        // foreach ($name_array as $key => $value) {
                                        //    $attrval_name_comb= $value['name'];
                                        // }
                                        $attrval_name_comb = implode('X',$name_array);   
                                    ?>
                                    <tr>
                                        <td>
                                        <input type='hidden' name='attr_pricevalue[]' value='<?php echo $prod_detail['price_attr'];?>'>
                                        <b><?php echo ucwords($attrval_name_comb);?></b>
                                        </td>
                                      <!--   <td>
                                        <input type='text' name='barcode[]' value='<?php echo $prod_detail['barcode'];?>' placeholder='Enter Barcode' class="form-control barcode"> </td> -->
                                        <td><input type="number" min='0' step='0.01' name='attr_price[]' class="form-control attr_price" placeholder='Enter Price in Rs' required value="<?php echo $prod_detail['attr_pricevalue'];?>"></td>
                                        <td><input type="number" min='0'  step="any" name='attr_offerprice[]' class="form-control attr_offerprice" placeholder="Enter Offer Price" required value="<?php echo $prod_detail['attr_offerpricevalue'];?>"></td>
                                        <!-- <td><input type="number" min="0"  step="any" name='attr_profit[]' class="form-control attr_profit" placeholder="Enter Profit in Rs" required value="<?php echo $prod_detail['attr_profit'];?>"></td>
                                        <td><input type="number" min="0"  step="any" name='attr_rv[]' class="form-control attr_rv" placeholder="Enter R.V. in Rs" required value="<?php echo $prod_detail['attr_rv'];?>">
                                        <input type="hidden" min="0" step="any" name="attr_pv[]" class="form-control attr_pv" placeholder="Enter P.V. in Rs" required value="<?php echo $prod_detail['attr_pv'];?>"></td>  -->
                                        <td><input type="number" min='0' step="any" name='attr_discount[]' class="form-control attr_discount" placeholder="Enter Discount in %" required value="<?php echo $prod_detail['attr_discount'];?>"></td> 
                                        <td>
                                        <label class="switch">
                                            <input type="checkbox" class="check_status check" <?php if($prod_detail['avail_status'] == '1'){ echo 'checked';}?>>
                                            <span class="slider round"></span>
                                        </label>
                                        <input type='hidden' name='avail_status[]' class="add_avail_status" value="<?php echo $prod_detail['avail_status'];?>"/>
                                        </td>
                                        <td>   
                                        <input type="hidden" name="attr_primary[]" value="<?php echo $prod_detail['attr_primary']; ?>">                                     
                                        <input type='radio' name='common_name' class="common_radio" <?php if($prod_detail['attr_primary'] == '1'){ echo 'checked';}?>/>
                                        <input type='hidden' name='attr_primary[]' class="add_avail" <?php if($prod_detail['attr_primary'] == '1'){ echo 'value= 1';}else{ echo 'value= 0';}?> >
                                         <!-- <?php echo $prod_detail['attr_primary'];?> --></td>
                                    </tr>
                                <?php }
                                }?>
                                <?php function getattr_name($array,$e){   
                                   if (!empty($array)) {
                                          $name_array = array();
                                          foreach ($array as $arr) {
                                              $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');

                                              $name_array[] = $attrvalue_data;
                                          }
                                          return $name_array;
                                      }
                                     // else{
                                     //    $attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
                                     //    $name_array[] = $attrvalue_data['name'];
                                     //     echo PRE;
                                     //     print_r($name_array);die;
                                     //    return $name_array;
                                     // }

                                    // if(!empty($array)){
                                    //     if(is_array($array)){
                                    //         $name_array = array();
                                    //         foreach($array as $arr){
                                    //             $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                                                 
                                    //             $name_array[] = $attrvalue_data['name'];

                                    //         }
                                    //         return $name_array;
                                    //     }else{
                                    //         $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$array,'status'=>'1'),'single');
                                    //         $name_array[] = $attrvalue_data['name'];
                                    //         return $name_array;
                                    //     }
                                                                            
                                    // }
                                } ?>                                    
                                </tbody>
                                </table>
                            </fieldset>         
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <button class='btn btn-danger form-control'>Update Product</button>
                            </div>
                            <div class="col-md-2"></div>
                        </div>
                        </form>
                    </div>  
                    </div>
                </div>
            </div>
        </div>
        </div>
        {elapsed_time}
    </section> 
    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Quantity Variant</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">                                            
                <form method="POST" action="<?php echo base_url('admin/product/save_variantqty');?>">
                    <div class="form-group">
                        <label for="recipient-name" class="col-form-label">Select Quantity:</label>
                        <?php echo form_dropdown(array('name' => "variant_id", 'id' => "variant_id", 'class' => 'form-control','required'=>'true'), $quantityoption);?>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">Price:</label>
                        <?php echo form_input(array('type' => 'number', 'step' => '0.01', 'name' => "variant_price", 'id' => 'variant_price','placeholder'=>'Enter Price :','min' => '0.00', 'class' => 'form-control','required' => 'true'));?>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">Discount:</label>
                        <?php echo form_input(array('type' => 'number', 'step' => '1.00', 'name' => "discount", 'id' => 'discount', 'min' => '0', 'class' => 'form-control', 'placeholder' => 'Enter Discount:', 'required' => 'true')); ?>
                    </div> 
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">Product In Stock:</label>
                        <?php echo form_input(array('type' => 'number', 'step' => '1.00', 'name' => 'variant_stock_qty', 'id' => 'variant_stock_qty', 'min' => '0.00', 'class' => 'form-control', 'required' => 'true','placeholder'=>'Enter Stock Qty.','value' => '1')); ?>
                    </div> 
                    <div class="form-group">
                        <?php echo form_input(array('type'=>'hidden','name'=>'pid','class'=>'set_pid','id'=>'set_pid'));?>
                        <?php echo form_input(array('type'=>'hidden','name'=>'location_id','class'=>'set_locid','id'=>'set_locid'));?>                                                    
                        <?php echo form_submit(array('class'=>'btn btn-danger form-control','value'=>'Save'));?>                        
                    </div>           
                </form>
            </div>
            </div>
        </div>
    </div>
    <script>
            $('body').on('change','#subcat_id',function(){
            var subcatid = $(this).val();
            //    console.log(data); 
            // alert(subcatid)
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getlowcategoryup');?>",
                method: "POST",
                async:false,
                data: { subcat : subcatid },
                dataType: "json",
                success :function(data){
                    console.log(data); 
                    $('#lowcat_id').html(data.lowcat);
                    $('#size_id').html(data.size);
                    $('#color_id').html(data.color);
                    //$('#addonmenu_id_<?php echo $product['id'];?>').html(data.addonmenu);                    
                }
                
            })
           
        }); 

        $('body').on('click', '.addbsf', function() {
        var html = '<div class="row bsf_row"><div class="col-sm-11"><br><input type="file" name="variant_image[]" class="form-control bsf">  </div>  <div class="col-sm-1"><br><button type="button" class="btn btn-danger btn-sm removebsf"><i class="fas fa-trash"></i></button></div><hr></div>';
        $(this).closest('.copy_div').append(html);
    });
    $('body').on('click', '.removebsf', function() {
        $(this).closest('.row').remove();
    });

      
    $(document).ready(function(e){ 
        $('.attr_value').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Attribute value --'
            }
        }); 
        $('body').on('change','.attr_offerprice',function(){
            var offer_price = $(this).closest('tr').find('.attr_offerprice').val();
            var pro_price =$(this).closest('tr').find('.attr_price').val();
            var disc_price=pro_price-offer_price;
            if(pro_price!=0){
                disc=(disc_price/pro_price)*100;
                disc=disc.toFixed(2);
                $(this).closest('tr').find('.attr_discount').val(disc); 

            }else{
                alert('First Enter Product Price');
                $('.attr_offerprice').val('');
            }
        });
        $('body').on('keyup','.attr_discount',function(){
            var pro_price =$(this).closest('tr').find('.attr_price').val();
            var disc=($(this).closest('tr').find('.attr_discount').val())/100;
            if(pro_price!=0){
            var  disc_amt=pro_price*disc;
            var offer_price=pro_price-disc_amt;
                $(this).closest('tr').find('.attr_offerprice').val(offer_price); 

            }else{
                alert('First Enter Product Price');
                $('.attr_offerprice').val('');
                $('.attr_discount').val('');
            }
        });
        $('body').on('click','.model_btn',function(){
            var pid = $(this).data('pid');
            var locid = $(this).data('locid');
            $('#set_pid').val(pid);
            $('#set_locid').val(locid);
        });

       
        
        

        $('.my_delete').click(function(e) {
            var table = $(this).data('table');
            var vid = $(this).data('variantid');
            var pid = $(this).data('productid');
            var lid = $(this).data('locationid');
			//alert(dlt);
			var prompt = confirm("Are you Sure? You want to delete.");
			if(prompt){
				$.ajax({
					url:"<?php echo base_url('admin/product/delete_variant') ;?>",
					method:"POST",
					data:{table:table,vid:vid,pid:pid,lid:lid},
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

        $('body').on('click','.model_submit',function(){
            
        });

        $('body').on('keyup', '.barcode', function() {
            var barcode=$(this).val();
            var that=$(this);
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_checkbarcode'); ?>",
                method: "POST",
                data: {
                    barcode: barcode
                },
                success: function(data) {
                    if(data==true){
                        alert('Barcode Already Exist !!');
                        that.val('');
                    }
                }
            });
        });
        $('body').on('change','.attr_id',function(){            
            var attrid = $(this).val();
            var index = $(this).closest('.copy_div').find('.hid_val').val();            
            var that = $(this);    
            disableoption()       
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getattributevalue');?>",
                method: "POST",
                async:false,
                data: { attrid : attrid ,index:index},                
                success :function(data){                    
                    that.closest('.copy_div').find('.attr_valuepart').html(data); 
                    that.closest('.copy_div').find('.attr_value').select2({
                        placeholder: {
                            id: '', // the value of the option
                            text: '-- Select Multiple Attribute Value--'
                        }
                    }); 
                    that.closest('.copy_div').find('.attr_value').trigger('change');
                    that.closest('.copy_div').find('.price_variant').show();                                   
                }
            })            
        });	

        $('body').on('click','.addsecbtn',function(){            
            var content = $(this).closest('.copy_div').html();  
            var check_count = 0;                    
            $('#attri_section').append('<div class="copy_div new_part"><hr>'+content+'</div>');
            $('.new_part').find('.attr_valuepart').html(' <select name="attr_value[0][]" id="attr_value" class="form-control attr_value"> <option value=" ">-- Select Attribute Value --</option> </select>');
            $('.new_part').find('.addsecbtn').removeClass('btn-success addsecbtn').addClass('btn-danger removesectbtn').html('<i class="fas fa-trash"></i>');
            $('.removesectbtn').each(function(i,e){
                check_count = Number(check_count)+1;
            });
            $('.new_part').find('.hid_val').val(check_count);
            $('.new_part').find('.price_variant').attr('disabled','true');
            $('.new_part').find('.price_variant').attr('name','price_variant['+check_count+']');
            $('.new_part').closest('.copy_div').removeClass('new_part');
            disableoption();
        });

        $('body').on('click','.removesectbtn',function(){
            $(this).closest('.copy_div').remove();
            var setter_val = 0;
            $('#attri_section').find('.copy_div').each(function(i,e){
                $(e).find('.hid_val').val(setter_val);
                $(e).find('.price_variant').attr('name','price_variant['+setter_val+']');
                setter_val = Number(setter_val)+1;
            });
            disableoption();
        });
        $('body').on('keyup', '.attr_offerprice', function() {
            var offer_price = Number($(this).closest('tr').find('.attr_offerprice').val());
            var pro_price = Number($(this).closest('tr').find('.attr_price').val());
            var disc_price = pro_price - offer_price;
            // alert(offer_price+'---'+pro_price);
            if (pro_price == 0) {
                alert('First Enter Product Price');
                $(this).closest('tr').find('.attr_offerprice').val('');

            }else if(offer_price > pro_price) {
                alert('Offer Price Not Greater then Price');
                $(this).closest('tr').find('.attr_offerprice').val('');
            }else{
                disc = (disc_price / pro_price) * 100;
                disc = disc.toFixed(2);
                $(this).closest('tr').find('.attr_discount').val(disc);
            }
        });

        $('body').on('click','.common_radio',function(){
            $('.add_avail').val('0');
            $(this).closest('td').find('.add_avail').val('1');
        });
        $('body').on('click','.price_variant',function(){
            $('#generate_table').trigger('click');
        })
        // $('body').on('click','.price_variant',function(){
        //     if($(this).prop('checked') == true){
        //         $(this).val('1');
        //     }else{
        //         $(this).val('0');
        //     }
        // });

        $('body').on('change','.attr_value',function(){
            var selected = $(this).val();
            if(selected == ''){
                $(this).closest('.copy_div').find('.price_variant').prop('checked', false);
                $(this).closest('.copy_div').find('.price_variant').attr('disabled',true);
            }else{
                $(this).closest('.copy_div').find('.price_variant').removeAttr('disabled');
            }            
        });

        $('body').on('click','#generate_table',function(){
            var attribute_value = [];
            $('.price_variant').each(function(i,e){
                if($(e).prop('checked') == true){
                    attribute_value.push($(e).closest('.copy_div').find('.attr_value').val());
                }
            });
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getpricetable');?>",
                method: "POST",
                async:false,
                data: { attribute_value : attribute_value},                
                success :function(data){                    
                    //console.log(data);
                    $('#price_table').html(data);
                    $('#price_table').show();
                }
            })
        });

        $('body').on('click','.remove_attrprice',function(){
            $(this).closest('tr').remove();
        });

        $('body').on('change','.check_status',function(){
            if($(this).prop('checked') == true){
                $(this).closest('tr').find('.add_avail_status').val('1');
            }else if($(this).prop('checked') == false){
                $(this).closest('tr').find('.add_avail_status').val('0');
            }
        });
            
    });
    function disableoption(){
        $('.attr_id').find('option').removeAttr('disabled');
        $('.attr_id').each(function(){
            val=$(this).val();
            if(val != ' '){
                $('.attr_id').not(this).find('option[value="'+val+'"]').attr('disabled',true);
            }
        });
    }

</script>      
