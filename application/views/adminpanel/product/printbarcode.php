

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" moznomarginboxes mozdisallowselectionprint>
    <head>
        <meta charset="UTF-8">
        <style type="text/css" media="print">
			@page {
					margin:0 10px;
					/*size:8.27in 11.69in ;
					/*height:3508 px;
					width:2480 px;
					/*size: auto;   auto is the initial value */
					/*margin:0;   this affects the margin in the printer settings 
			  		-webkit-print-color-adjust:exact;*/
			}
			@media print{
				table {page-break-inside: avoid;}
				#buttons{
						display:none;
				}
				#codes{
					margin-top:0px;
					margin-left:-45px;
  				}
			}
		</style>
    </head>
    
    <body>
    	<div id="codes" style=" height:auto; margin:10px auto;">
		 <!-- \\width:600px; -->
		<?php if(!empty($barcodedata)){
                for($i=0;$i<$printqty;$i++){ ?>
           <!-- <div style="height:30px; width:299px; float:left; margin-top:20px;"> -->
			  <!-- <div style="height:	25; width:299px; float:left; margin-top:20px;"> -->
				<div style="height:	25; width:249px; float:left; margin-top:10px;">
				<table style="width:80%; height:50%;  margin-left:30px; text-align:center">
					<!-- <tr style="height:7px">
						<th align="center"><?= $barcodedata['product_name'] ?></th>
                    </tr> -->
                     <tr >
					 <!-- style="height:20px" -->
						    <!-- <tr style="height:56.7px;width:94.5px;"> -->
					 
						<td style="text-align:center; padding:0 2px;"><img style="height:56px;width:95px;" src="<?php echo file_url($barcodedata['barcode_img']); ?>"></td>
                    </tr>
					<!-- <tr style="height:5px">
						<td style="text-align:center; font-family:Arial, Helvetica, sans-serif;"><?php echo $barcodedata['barcode']; ?></td>
                    </tr> -->
					<tr style="height:2px">
						<th style="text-align:center; font-family:Arial, Helvetica, sans-serif;">
						<?php $atta_value=json_decode($barcodedata['attr_value']);
                                                if(is_array($atta_value)){ 
                                                $name_array =getattr_name($atta_value,$this);
                                                $attrval_name_comb = implode(' X ',$name_array);
                                               }
                                                else{ 
                                                    $attrvalue_data = $this->Master_model->getall_attributevalue(array('status'=>'1','id'=>$atta_value),'single'); 
                                                   
                                                    $attrval_name_comb = $attrvalue_data['name'];
                                                }
												?>
												MRP : <s><?php echo round($barcodedata['attr_price']); ?></s> <?php echo round($barcodedata['attr_offerprice']); ?> (<?php echo $attrval_name_comb; ?>)
						</th>
                    </tr>
                </table>                    
              </div>
            <?php  } }  ?>
        <div style="clear:both;"></div>
        </div>
         	<div id="buttons" style="width:999px; margin:10px auto;">
             	<center>
                  	<button type="button" id="buttons" class="btn btn-danger" onclick="window.print();" 
                    	style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;" >Print</button>
                        <a href="javascript:window.history.go(-1);"><button type="button"  id="buttons" style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;">Back</button></a>
             	</center>
         	</div>
    </body>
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
</html>