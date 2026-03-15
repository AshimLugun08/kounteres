<table class="table table-bordered ">
    <thead>
        <tr class="bg-info text-center">
            <th class="table-plus" id="t-border">Sl No</th>
            <th id="t-border" style="text-align:center">P-Code</th>
            <th id="t-border" style="text-align:center">Product</th>
            <th id="t-border" style="text-align:center">Attribute</th>
            <th id="t-border" style="text-align:center">Quantity</th>
            <th id="t-border" style="text-align:center">MRP</th>
            <th id="t-border" style="text-align:center">Rate</th>
            <th id="t-border" style="text-align:center">GST</th>
            <th id="t-border" style="text-align:center">taxable</th>
            <th id="t-border" style="text-align:center">Amount</th>
            <th id="t-border" class="datatable-nosort" width="5%">Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
    <?php
	$i=0;$total=0;
       if(!empty($responsetemp)){$i=0; $total=0;
            foreach($responsetemp as $temp){$i++;
                $atta_value=json_decode($temp['attr_value']);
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
            <td style="color:#000" ><?php echo $temp['pcode']; ?></td>
            <td style="color:#000" ><?php echo $temp['product_name']; ?></td>
            <td style="color:#000" ><?php echo $attrval_name_comb; ?></td>
            <td style="color:#000" ><?php echo $temp['qty']; ?></td>
            <td style="color:#000" ><?php echo $temp['mrp']; ?></td>
            <td style="color:#000" ><?php echo $temp['rate']; ?></td>
            <td style="color:#000" ><?php if($responselist['gsttype']=='IGST'){ echo "IGST : ".($temp['gstrate']*100)."% : ".$temp['gstvalue']; }
                                 else{ echo "CGST : ".(($temp['gstrate']*100)/2)."% : ".($temp['gstvalue']/2)."<br> SGST : ".(($temp['gstrate']*100)/2)."% : ".($temp['gstvalue']/2); } ?>
            </td>
            
            <td style="color:#000" ><?php echo $temp['taxable']; ?></td>
            <td style="color:#000" ><?php echo $temp['amount']; ?></td>
            <td>
                <button type="button" class="btn btn-sm btn-danger delete-temp" data-table="responsetemp" value="<?php echo $temp['id']; ?>"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
        <?php $total+=$temp['amount']; } } ?>
     
        <input type="hidden" id="temp_total" value="<?php echo $total;?>">
    </tbody>
</table>
