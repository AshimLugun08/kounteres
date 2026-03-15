<!-- <?php die; ?> -->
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
                        <h4><?php echo $productdata[0]['product_name'];?></h4><hr/>
                        <table class="table table-bordered table-responsive">                            
                            <tr>
                                <th>Product Name</th>
                                <th>Product Code</th>
                                <th>Category</th>
                                <th>SubCategory</th>
                                <th>LowCategory</th>
                       
                            </tr>                            
                            <tr>
                                <td>
                                    <?php echo form_input(array('name'=>'product_name','class'=>'form-control','id'=>'product_name','value'=>$productdata[0]['product_name'],'placeholder'=>'Enter Product Name'));?>
                                </td>
                                <td><?php echo $productdata[0]['pcode'];?></td>
                                <td>
                                <?php echo form_dropdown(array('name'=>'cat_id','id'=>"maincat_id",'class'=>'maincat_id form-control'),$maincatoption,$productdata[0]['cat_id']);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"subcat_id[]",'id'=>"subcat_id",'class'=>'form-control','multiple'=>'multiple'),$subcatoption);?>
                                </td>
                                <td>
                                <?php echo form_dropdown(array('name'=>"lowcat_id[]",'id'=>"lowcat_id",'class'=>'form-control','multiple'=>'multiple'),$lowcatoption);?>
                                </td>
                                <!-- <td>
                                <?php echo form_input(array('type'=>'number','name'=>'exp_delivery','class'=>'form-control','id'=>'exp_delivery','value'=>$productdata[0]['exp_delivery']));?>
                                </td>
                                <td>
                                <?php echo form_input(array('type'=>'number','step'=>'0.01','name'=>'shipping_chrg','id'=>'shipping_chrg','min'=>'0.00','value'=>'0.00','class'=>'form-control','value'=>$productdata[0]['shipping_chrg']));?>
                                </td>
                                <?php // if(!empty($productdata[0]['size_id'])){ ?>
                                <td>
                                <?php echo form_dropdown(array('name'=>"size_id[]",'id'=>"size_id",'class'=>'form-control','multiple'=>'multiple'),$sizeoption);?>
                                </td>
                                <?php // } if(!empty($productdata[0]['color_id'])){ ?>
                                <td>
                                <?php echo form_dropdown(array('name'=>"color_id[]",'id'=>"color_id",'class'=>'form-control','multiple'=>'multiple'),$coloroption);?>
                                </td> -->
                                <?php // } ?>
                            </tr> 
                            <tr>
                                <th>Image</th> 
                                <th colspan="3">
                                    Product Description
                                </th> 
                                <th colspan="1">
                                    Available location
                                </th>                                                               
                            </tr>
                            <tr>
                                <td width='20%'>
                                    <img src='<?php echo file_url($productdata[0]['path']);?>' alt='<?php echo $productdata[0]['product_name'];?>' width="100%"/>
                                    <?php echo form_upload(array('name'=>"variant_image[]",'class'=>'form-control'));?>
                                </td>
                                <td colspan='3'>                                    
                                    <?php $t = json_decode($productdata[0]['property_id'],true);echo form_hidden("egger_id[]",$t[0]);?>
                                    <?php echo form_hidden('pid',$productdata[0]['id']);?>
                                    <textarea name="desp" id="" class='form-control' cols="30" rows="10"><?php echo $productdata[0]['desp'];?></textarea>
                                </td> 
                                <td colspan='1'> 
                                <label>State</label><br> 
                                <?php echo form_dropdown(array('name'=>"state_id[]",'id'=>"state_id",'class'=>'form-control','multiple'=>'multiple'),$stateoption);?><br>
                                <label>District</label>  <br>
                                
                                <?php echo form_dropdown(array('name'=>"district_id[]",'id'=>"district_id",'class'=>'form-control','multiple'=>'multiple'),$districtoption);?><br>
                                <label>Pincode</label>  <br>
                                
                                <?php echo form_dropdown(array('name'=>"citypin[]",'id'=>"citypin",'class'=>'form-control','multiple'=>'multiple'),$cityoption);?><br>                                 
                                <?php $sel_state=json_decode($productdata[0]['state_id']);
                                      $sel_district=json_decode($productdata[0]['district_id']); ?>
                                <div class="row">
                                <div class="col-md-6">
                                <p><b>State</b></p>
                                <?php foreach($sel_state as $ss){  $sname=$this->db->get_where('area',array('id'=>$ss))->row_array();?>
                                
                                <p><?php echo $sname['name']; ?></p>
                                <?php } ?>
                                </div>
                                <div class="col-md-6">
                                <p><b>District</b></p>
                                <?php foreach($sel_district as $sd){  $dname=$this->db->get_where('area',array('id'=>$sd))->row_array();?>
                                <p><?php echo $dname['name']; ?></p>
                                <?php } ?>
                                </div>
                                </div>
                                 </td>                               
                            </tr> 
                            <tr>
                                <td colspan="6">
                                <!--<button type='button' class="float-right btn btn-secondary m-2 model_btn" data-toggle="modal" data-target=".bd-example-modal-lg" data-pid="<?php echo $productdata[0]['id'];?>" data-locid="<?php echo $productdata[0]['variant_location']; ?>">
                                    <i class="fas fa-plus"></i> Add Variant Quantity
                                </button>-->
                                </td>
                            </tr>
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
                                    <?php //echo form_dropdown(array('name'=>'attr_id[]','id'=>'attr_id','class'=>'attr_id form-control','required'=>'true'),$attribute_option,$attribute); ?>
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
                                <div class="col-sm-12 col-md-1 text-center">
                                    <input type='hidden' class="hid_val" value='<?php echo $it;?>'/>
                                    <?php if($it == 0){?>
                                    <button type='button' class="btn btn-success addsecbtn"><i class="fas fa-plus"></i></button>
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
                                        <th>Enter Price</th>
                                        <th>Enter Offer Price</th>
                                        <th>Enter Discount</th>
                                        <th>Available</th>
                                        <th>Primary</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if(!empty($productdata)){
                                    foreach($productdata as $prod_detail){ 
                                        $attrvalue_id = json_decode($prod_detail['price_attrvalue']);                                        
                                        $name_array = getattr_name($attrvalue_id,$this);
                                        $attrval_name_comb = implode(' X ',$name_array);                
                                    ?>
                                    <tr>
                                        <td>
                                        <input type='hidden' name='attr_pricevalue[]' value='<?php echo $prod_detail['price_attrvalue'];?>'>
                                        <b><?php echo ucwords($attrval_name_comb);?></b>
                                        </td>
                                        <td><input type='number' min='0' step='0.01' name='attr_price[]' class="form-control attr_price" placeholder='Enter Price in Rs' required value="<?php echo $prod_detail['attr_pricevalue'];?>" /></td>
                                        <td><input type='number' min='0' step="any" name='' class="form-control attr_offerprice"  required value="<?php echo $prod_detail['attr_offerpricevalue'];?>" /></td>
                                        <td><input type='number' min='0' step="any" name='attr_discount[]' class="form-control attr_discount" placeholder="Enter Discount in %" required value="<?php echo $prod_detail['attr_discount'];?>" /></td>
                                        
                                        
                                        <td>
                                        <label class="switch">
                                            <input type="checkbox" class="check_status check" <?php if($prod_detail['avail_status'] == '1'){ echo 'checked';}?>>
                                            <span class="slider round"></span>
                                        </label>
                                        <input type='hidden' name='avail_status[]' class="add_avail_status" value="<?php echo $prod_detail['avail_status'];?>"/>
                                        </td>
                                        <td>                                        
                                        <input type='radio' name='common_name' class="common_radio" <?php if($prod_detail['attr_primary'] == '1'){ echo 'checked';}?>/>
                                        <input type='hidden' name='attr_primary[]' class="add_avail" <?php if($prod_detail['attr_primary'] == '1'){ echo 'value="1"';}else{ echo 'value="0"';}?> >
                                        <?php //echo $prod_detail['attr_primary'];?></td>
                                    </tr>
                                <?php }
                                }?>
                                <?php function getattr_name($array,$e){                                    
                                    if(!empty($array)){
                                        if(is_array($array)){
                                            $name_array = array();
                                            foreach($array as $arr){
                                                $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                                                $name_array[] = $attrvalue_data['name'];
                                            }
                                            return $name_array;
                                        }else{
                                            $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$array,'status'=>'1'),'single');
                                            $name_array[] = $attrvalue_data['name'];
                                            return $name_array;
                                        }                                        
                                    }
                                }?>                                    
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

    <script>	
    $(document).ready(function(e) {  
        
        $('#subcat_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Sub Category --'
            }
        });
        $('#lowcat_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Low Category --'
            }
        });    
        $('#state_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple state --'
            }
        });     
        $('#district_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple district --'
            }
        });
        $('#size_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Size --'
            }
        });
        $('#color_id').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Color --'
            }
        });
        $('.attr_value').each(function(i,e){
            $(e).select2({
                placeholder: {
                    id: '', // the value of the option
                    text: '-- Select Multiple Attribute Value--'
                }
            })
        });
        $('#citypin').select2({
            placeholder: {
                id: '', // the value of the option
                text: '-- Select Multiple Pincode --'
            }
        }); 

        // $('#addonmenu_id_<?php //echo $product['id'];?>').select2({
        //     placeholder: {
        //         id: '', // the value of the option
        //         text: '-- Select Multiple Toppings --'
        //     }
        // });
        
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

        $('body').on('change','#maincat_id',function(){
            var catid = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getsubcategory');?>",
                method: "POST",
                async:false,
                data: { catid : catid },
                dataType: "json",
                success :function(data){
                    //console.log(data); 
                    $('#subcat_id').html(data.subcat);
                    $('#size_id').html(data.size);
                    $('#color_id').html(data.color);
                    //$('#addonmenu_id_<?php echo $product['id'];?>').html(data.addonmenu);                    
                }
                
            })
           
        }); 

        $('body').on('click','.model_btn',function(){
            var pid = $(this).data('pid');
            var locid = $(this).data('locid');
            $('#set_pid').val(pid);
            $('#set_locid').val(locid);
        });      	

        $('#maincat_id').trigger('change');
        var subcat = new Array();
        <?php $subcat = json_decode($productdata[0]['subcat_id']);
            if(!empty($subcat)){
                foreach($subcat as $key=>$s){?>
        subcat[<?php echo $key?>] = <?php echo $s; ?>;
        <?php    }
            }
        ?>
        $('#maincat_id').trigger('change');
        var size = new Array();
        <?php $size = json_decode($productdata[0]['size_id']);
            if(!empty($size)){
                foreach($size as $key=>$s){?>
        size[<?php echo $key?>] = <?php echo $s; ?>;
        <?php    }
            }
        ?> 
        $('#maincat_id').trigger('change');
        var color = new Array();
        <?php $color = json_decode($productdata[0]['color_id']);
            if(!empty($color)){
                foreach($color as $key=>$c){?>
        color[<?php echo $key?>] = <?php echo $c; ?>;
        <?php    }
            }
        ?>    
        $('#size_id').val(size);
        $('#color_id').val(color);

        $('body').on('change','#subcat_id',function(){
            var catid = $('#maincat_id').val();
            var subcat = $(this).val();
            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getlowcategory');?>",
                method: "POST",
                async:false,
                data: { subcat:subcat,catid:catid },
                dataType: "json",
                success :function(data){    
                                 
                    $('#lowcat_id').html(data.lowcat);                   
                }
            })
        });
        
        $('#subcat_id').val(subcat).trigger('change');
        var lowcat = new Array();
        <?php $lowcat = json_decode($productdata[0]['lowcat_id']);
            if(!empty($lowcat)){
                foreach($lowcat as $key=>$l){?>
        lowcat[<?php echo $key?>] = <?php echo $l; ?>;
        <?php    }
            }
        ?>             
        $('#lowcat_id').val(lowcat);    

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
        $('body').on('change','#state_id',function(){
            var stateid = $(this).val();

            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getdistrict'); ?>",
                method: "POST",
                async:false,
                data: {stateid:stateid},
                dataType: "json",
                success :function(data){ 
                    console.log(data);                  
                    $('#district_id').html(data.district);                   
                }
            })
        });
        $('body').on('change','#district_id',function(){
            var districtid = $(this).val();
            var stateid = $('#state_id').val();

            $.ajax({
                url: "<?php echo base_url('admin/product/ajax_getcity'); ?>",
                method: "POST",
                async:false,
                data: {districtid:districtid,stateid:stateid},
                dataType: "json",
                success :function(data){                  
                    $('#citypin').html(data.city);                   
                }
            })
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
