<table class="table table-bordered text-center table-responsive">
<thead>
    <tr>
        <th>Attribute Name</th>
        <th style="display:none">Barcode</th>
        <!-- <th>Attribute M.R.P <br> (Non-Club Price)</th>
        <th>Attribute OfferPrice <br> (Club Price)</th> -->
                <th>Attribute M.R.P </th>
        <th>Attribute OfferPrice</th>
        <!-- <th>Profit</th>
        <th>R.V</th> -->
        <!-- <th>P.V</th> -->
         <th>Discount/Cashback(%)</th>
        <th>Initial Stock Qty.</th>
        <th>Available</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
    <?php if(!empty($price_attribute)){
        foreach($price_attribute as $attrval){
        if(is_array($attrval)){ 
            $name_array = getattr_name($attrval,$this);
            $attrval_name_comb = implode(' X ',$name_array);
            $attrval_comb = implode(' X ',$attrval);
            $attrval_json = json_encode($attrval);
        ?>
    <tr>
        <td><b><?php echo ucwords($attrval_name_comb);?></b></td>
        <td style="display:none">
        <input type="text" name='barcode[]' class="form-control barcode" placeholder="Enter Barcode">
        </td>
        <td>
        <input type='hidden' name='attr_pricevalue[]' value='<?php echo $attrval_json;?>'>
        <input type="number" min="0" step="0.01" name="attr_price[]" class="form-control attr_price" placeholder="Enter Price in Rs" > 
        </td>
        <td>
            <input type="hidden" name="attr_primary[]" value="1">
        <input type="number" min="0"  step="any" name='attr_offerprice[]' class="form-control attr_offerprice" placeholder="Enter Offer Price in Rs" >
        </td>
       <!--  <td>
        <input type="number" min="0"  step="any" name='attr_profit[]' class="form-control attr_profit" placeholder="Enter Profit in Rs" >
        </td> -->
       <!--  <td>
        <input type="number" min="0"  step="any" name='attr_rv[]' class="form-control attr_rv" placeholder="Enter R.V. in Rs" ></td> 
        <input type="hidden" min="0" step="any" name="attr_pv[]" class="form-control attr_pv" placeholder="Enter P.V. in Rs" >
        -->
        <td> 
        <input type="number" min='0' step="any" name='attr_discount[]' class="form-control attr_discount" placeholder="Enter Discount in %" >
        </td>      
        <td>
        <input type="number" min="0" step="0.01"  name="attr_stock_qty[]" class="form-control attr_stock_qty" placeholder="Enter Stock Qty." >
        </td>
        <td>
        <label class="switch">
            <input type="checkbox" class="check_status check">
            <span class="slider round"></span>
        </label>
        <input type='hidden' name='avail_status[]' class="add_avail_status" value="0"/>
        </td>
        <td>
            <span class="btn btn-danger remove_attrprice"><i class="fas fa-trash"></i></span>
        </td>
    </tr>
    <?php }else{ $attrvalue_data = $this->Master_model->getall_attributevalue(array('status'=>'1','id'=>$attrval),'single');?>
    <tr>
        <td><b><?php echo ucwords($attrvalue_data['name']);?></b></td>
        <td style="display:none">
        <input type="text" name='barcode[]' class="form-control barcode" placeholder="Enter Barcode" >
        </td>
        <td>
        <input type='hidden' name='attr_pricevalue[]' value='<?php echo json_encode($attrvalue_data['id']);?>'>
        <input type="hidden" name="attr_primary[]" value="1">
        <input type="number" min='0' step='0.01' name='attr_price[]' class="form-control attr_price" placeholder='Enter Price in Rs' > 
        </td>
        <td>
        <input type="number" min='0'  step="any" name='attr_offerprice[]' class="form-control attr_offerprice" placeholder="Enter Offer Price" >
        </td>
        <!-- <td>
        <input type="number" min="0"  step="any" name='attr_profit[]' class="form-control attr_profit" placeholder="Enter Profit in Rs" >
        </td> -->
        <!-- <td>
        <input type="number" min="0"  step="any" name='attr_rv[]' class="form-control attr_rv" placeholder="Enter R.V. in Rs" >
        </td> -->

        <!-- <input type="hidden" min="0" step="any" name="attr_pv[]" class="form-control attr_pv" placeholder="Enter P.V. in Rs" > -->
   
        <td>
        <input type="number" min='0' step="any" name='attr_discount[]' class="form-control attr_discount" placeholder="Enter Discount in %" >
        </td>     
        <td>
        <input type="number" min='0' step='0.01' name='attr_stock_qty[]' class="form-control attr_stock_qty" placeholder='Enter Stock Qty. ' >
        </td>
        <td>
        <label class="switch">
            <input type="checkbox" class="check_status check">
            <span class="slider round"></span>
        </label>
        <input type='hidden' name='avail_status[]' class="add_avail_status" value="0"/>
        </td>
        <td>
            <span class="btn btn-danger remove_attrprice"><i class="fas fa-trash"></i></span>
        </td>
    </tr>
    <?php   }
        }
    }else{ ?>
    <tr>
        <td class="text-center" colspan="4"><span class='text-danger'>Please Select Checkbox to Enter Price Of Product.</span></td>
    </tr>
    <?php }?> 
    <?php function getattr_name($array,$e){
        if(!empty($array)){
            $name_array = array();
            foreach($array as $arr){
                $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                $name_array[] = $attrvalue_data['name'];
            }
            return $name_array;
        }
    } ?>
</tbody>
</table>