<table class="table table-bordered ">
    <thead>
        <tr class="bg-info text-center">
            <th class="table-plus" id="t-border">Sl No</th>
            <th id="t-border" style="text-align:center">Product</th>
            <th id="t-border" style="text-align:center">Attribute</th>
            <th id="t-border" style="text-align:center">Quantity</th>
            <th id="t-border" style="text-align:center">MRP</th>
            <th id="t-border" style="text-align:center">Disc. Price</th>
            <th id="t-border" style="text-align:center">Amount</th>
            <th id="t-border" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
    <?php
	$i=0;$total=0;
       if(is_array($ordertemp)){$i=0; $total=0;
        
            foreach($ordertemp as $ord) { $i++;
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
            <td style="color:#000" ><?php echo $ord['qty']; ?></td>
            <td style="color:#000" ><?php echo $ord['mrp']; ?></td>
            <td style="color:#000" ><?php echo $ord['rate']; ?></td>
            <td style="color:#000" ><?php echo $ord['amount']; ?></td>
            <td><button type="button" class="btn btn-SM btn-danger delete-temp" data-table="purchaseorder_temp" value="<?php echo $ord['id']; ?>"><i class="fa fa-trash"></i></button></td>
        </tr>
        <?php  $total += $ord['amount']; } } ?>
        <?php function getattr_name($array,$e){  
        if(!empty($array)){
            $name_array = array();
            foreach($array as $arr){
                $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                $name_array[] = $attrvalue_data['name'];
            }
            return $name_array;
        } } ?>
        <input type="hidden" id="temp_total" value="<?php echo $total; ?>">
    </tbody>
</table>
