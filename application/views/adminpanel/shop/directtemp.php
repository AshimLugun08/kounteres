<table class="table table-bordered ">
    <thead>
        <tr class="bg-info text-center">
            <th class="table-plus" id="t-border">Sl No</th>
            <th id="t-border" style="text-align:center">Product</th>
            <th id="t-border" style="text-align:center">Attribute</th>
            <th id="t-border" style="text-align:center">Quantity</th>
            <!-- <th id="t-border" style="text-align:center">Batch No.</th> -->
            <!-- <th id="t-border" style="text-align:center">M.F.D</th>
            <th id="t-border" style="text-align:center">Expiry</th> -->
            <th id="t-border" style="text-align:center">MRP</th>
            <th id="t-border" style="text-align:center">Disc .Price</th>
            <th id="t-border" style="text-align:center">Amount</th>
            <th id="t-border" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
    <?php
$total=$total_profit=0;
       if(!empty($directtemp)){	$i=0;
            foreach($directtemp as $ord) { $i++;
                $atta_value=json_decode($ord['attr_value']);
                if (is_array($atta_value)) {
                    $name_array = getattr_name($atta_value, $this);
                    $attrval_name_comb = implode(' X ', $name_array);
                } else {
                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status' => '1', 'id' => $atta_value), 'single');
                    $attrval_name_comb = $attrvalue_data['name'];
                }         
        ?>
        <tr bgcolor="#FFFFFF">                                     
            <td style="color:#000" class="table-plus"><?php echo $i; ?></td>
            <td style="color:#000" ><?php echo $ord['product_name']; ?></td>
            <td style="color:#000" ><?php echo $attrval_name_comb; ?></td>
            <td style="color:#000" ><span class="pqty"><?php echo $ord['qty']; ?></span>&nbsp;&nbsp;
            <!-- <a class="text-success fa fa-pencil edit_qty"></a><span><input type="number" value="<?php //echo $ord['qty']; ?>" data-ddid="<?php //echo $ord['id']; ?>" class="form-control-xs enter_qty dishide" style="width:30%;">&nbsp;&nbsp;<button type="button" class="btn btn-sm btn-success upd_qty dishide" value="<?php //echo $ord['id']; ?>">OK</button></span> -->
        </td>
            <td style="color:#000;display:none;" ><?php echo $ord['batch_no']; ?></td>
            <td style="color:#000;display:none;" ><?php echo $ord['batch_mfd']; ?></td>
            <td style="color:#000;display:none;" ><?php echo $ord['batch_expiry']; ?></td>
            <td style="color:#000" ><?php echo $ord['mrp']; ?></td>
            <td style="color:#000" ><?php echo $ord['rate']; ?></td>
            <td style="color:#000" ><?php echo $ord['amount']; ?></td>
            <td><button type="button" class="btn btn-SM btn-danger delete-temp" data-table="directorder_temp" value="<?php echo $ord['id']; ?>"><i class="fa fa-trash"></i></button></td>
        </tr>
        <?php  $total += $ord['amount'];
               $total_profit += ($ord['profit']*$ord['qty']);
    
    } } ?>
        <?php function getattr_name($array,$e){  
        if(!empty($array)){
            $name_array = array();
            foreach($array as $arr){
                $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                $name_array[] = $attrvalue_data['name'];
            }
            return $name_array;
        } } ?>
        <input type="hidden" name="total_profit" id="total_profit" value="<?php echo $total_profit; ?>">
        <input type="hidden" id="temp_total" value="<?php echo $total; ?>">
    </tbody>
</table>
