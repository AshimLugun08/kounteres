<table class="table table-bordered ">
    <thead>
        <tr class="bg-info text-center">
            <th class="table-plus" id="t-border">Sl No</th>
            <th id="t-border" style="text-align:center">Product</th>
            <th id="t-border" style="text-align:center">Attribute</th>
            <th id="t-border" style="text-align:center">Quantity</th>
            <th id="t-border" style="text-align:center">Remark</th>
            <th id="t-border" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody class="text-center">
    <?php
	$i=0;$total=0;
       if(is_array($enquirytemp)){$i=0; $total=0;
        
            foreach($enquirytemp as $enq) { $i++;
                $atta_value=json_decode($enq['attr_value']);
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
            <td style="color:#000" ><?php echo $enq['product_name']; ?></td>
            <td style="color:#000" ><?php echo $attrval_name_comb; ?></td>
            <td style="color:#000" ><?php echo $enq['qty']; ?></td>
            <td style="color:#000" ><?php echo $enq['remark']; ?></td>
            <td><button type="button" class="btn btn-SM btn-danger delete-temp" data-table="enquirytemp" value="<?php echo $enq['id']; ?>"><i class="fa fa-trash"></i></button></td>
        </tr>
        <?php  } } ?>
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
