
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" moznomarginboxes  >
    <head>
        <meta charset="UTF-8">
        <title>Invoice</title>
        <style type="text/css" media="print">
			@page {
					margin:0 10px;
					size:8.27in 11.69in ;
					/*height:3508 px;
					width:2480 px;
					/*size: auto;   auto is the initial value */
					/*margin:0;   this affects the margin in the printer settings 
			  		-webkit-print-color-adjust:exact;*/
			}
			@media print{
				#buttons,
                .to-hide{
						display:none;
				}
				.invoice{
					margin-top:20px;
					margin-bottom:40px;
  				}
                .invoice-table{
                    height: 700px !important;
                }
			}
		</style>
        <style>
            table td,
            table th{
                padding: 5px;
                vertical-align: top;
            }
            .info-table table td{
                border-left: 0;
                border-right: 0;
                border-top:0;
            }
            .info-table table tr:last-child td{
                border-bottom:0;
            }
            .invoice-table{
                height: 700px !important;
            }
            .invoice-table td{
                border-top:0;
                border-bottom:0;
            }
        </style>
    </head>
    
    <body  onafterprint="setTimeout(myFunction, 1000)">
<?php 
$hsns=$this->db->query("SELECT  `hsn`,`taxable`,`gstvalue`,`gstrate`,`amount` FROM `sm_purchaseorder_detail` WHERE `po_id`='$purchaseorder[id]' GROUP by `hsn`")->result_array();
//echo PRE;print_r($hsns);die;
?>
        <?php
            for($loop=0;$loop<1;$loop++){
                if($loop==0){
                    $text="(ORIGINAL FOR RECIPIENT)";
                }
                elseif($loop==1){
                    $text="(DUPLICATE FOR TRANSPORTER)";
                }
                else{
                    $text="(TRIPLICATE FOR SUPPLIER)";
                }
                $seller_area=$this->db->query("SELECT t1.name AS state, t2.name AS district FROM sm_area t1, sm_area t2 WHERE t1.id=$seller[state_id] AND t2.id=$seller[district_id]")->row_array();
                $buyer_area=$this->db->query("SELECT t1.name AS state, t2.name AS district FROM sm_area t1, sm_area t2 WHERE t1.id=$buyer[state_id] AND t2.id=$buyer[district_id]")->row_array();
            
        ?>
        <div class="invoice" style="width:1000px;">
        <span>
            <img src="<?php echo file_url('assets/website/images/logo.png'); ?>" alt="Swasticare Mart" style="width: 230px; height:90px float:left;">
            <center><font size="+1">Tax Invoice</font></center>
            </span>
            <div style="font-style: italic; float: right; margin-top: -20px; margin-right: 35px;" id="text"><?php echo $text; ?></div>
            <table align="center" width="95%" height="300" border="1" cellpadding="2" cellspacing="0" class="info-table" >
                <tr height="30">
                    <td rowspan="7" width="50%" style="padding: 0 ">
                        <table width="100%" height="100%" border="1" cellpadding="2" cellspacing="0">
                            <tr>
                                <td>
                                    <font size="+1"><?php echo $seller['name']; ?><br /></font>
                                    Ph : <?php echo $seller['mobile']; ?><br />
                                    Email : <?php echo $seller['email']; ?><br />
                                    <?php if($seller['gst_no']!=''){echo "GSTIN - ".$seller['gst_no']; }?><br />
                                    Address :<?php echo $seller['shop_address'];  ?><br/>
                                    District : <?php echo $seller_area['district'] ?><br /><!-- , Code : ".$seller['state_id'] -->
                                    State : <?php echo $seller_area['state'] ?><br />
                                    
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Buyer<br />
                                    <font size="+1"><?php echo $buyer['name']; ?><br /></font>
                                    Ph : <?php echo $buyer['mobile']; ?><br />
                                    Email : <?php echo $seller['email']; ?><br />
                                    <?php if($buyer['gst_no']!=''){echo "GSTIN - ".$buyer['gst_no']; }?><br />
                                    Address : <?php echo $buyer['shop_address']; ?><br />
                                    District : <?php echo $buyer_area['district'] ?><br />
                                    State : <?php echo $buyer_area['state'] ?><br />
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="25%">Invoice No : <b><?php echo $purchaseorder['invoice_no']; ?></b></td>
                    <td>Dated : <b><?php echo date('d-m-Y',strtotime($purchaseorder['date'])); ?></b></td>
                </tr>
                <tr height="30">
                    <td>Delivery Note</td>
                    <td>Mode/Terms of Payment</td>
                </tr>
                <tr height="30">
                    <td>Supplier's Ref</td>
                    <td>Other Reference(s)</td>
                </tr>
                <tr height="30">
                    <td>Buyer's Order No.</td>
                    <td>Dated</td>
                </tr>
                <tr height="30">
                    <td>Despatch Document No.</td>
                    <td>Delivery Note Date</td>
                </tr>
                <tr height="30">
                    <td>Despatched through</td>
                    <td>Destination</td>
                </tr>
                <tr>
                    <td colspan="2">Terms of Delivery<br />
                        <ol style="width:350px; font-weight:300; font-size:13px; display: none;">
                            <li>All Disputes are subject to Ranchi Jurisdiction only.</li>
                            <li>Goods once sold will not be exchanged or returned.</li>
                            <li>Damaged Goods to be returned within 30 Days.</li>
                            <li>Any kind of goods returned 10% will be deducted.</li>
                            <li>Our responsibility ceases once the consignment is dispatched from the shop.</li>
                        </ol>
                    </td>
                </tr>
            </table>
            <table align="center" width="95%" height="700" border="1" cellpadding="0" cellspacing="0" class="invoice-table" >
            	<tr height="20">
                	<th align="center" width="5%" >S.No.</th>
                	<th align="center" width="35%">Description of Product</th>
                	<th align="center" width="10%">HSN/SAC</th>
                    <th align="center" width="10%">GST</th>
                	<th align="center" width="10%">Quantity</th>
                	<th align="center" width="12%">Rate</th>
                	<!-- <th align="center" width="12%">Per</th>-->
                    <th align="center" width="10%">Disc.(%)</th>
                    <th align="center" width="15%">Taxable</th>
                	<th align="center" width="15%">Amount</th>
                </tr>
                <?php
					if(!empty($purchaseorderdetail)){	
						foreach($purchaseorderdetail as $detail){
                            $taxable=$quantity=0;$gstvalue=0;
						$i=0;	
				?>
                <tr height="30">
                	<td align="center"><?php echo ++$i."."; ?></td>
                	<td style="padding-left:5px;padding-right:5px;">
						<?php
                                echo $detail['product_name'].'-'
                               ."<br />".$detail['pro_code'];
						?>
                    </td>
                	<td align="center"><?php echo $detail['hsn']; ?></td>
                    <td align="center"><?php if($purchaseorder['gsttype']=="IGST"){ echo $detail['gstrate']*100; } else{ echo ($detail['gstrate']*100)*2; } ?>%</td>
                	<td align="center"><?php echo $detail['qty']; ?></td>
                	<td align="center"><?php echo $detail['rate']; ?></td>
                    <!-- <td align="center"><?php //echo $detail['uom']; ?></td>
                    <td align="center"><?php //echo $detail['discount']; ?></td> -->
                  
                	<?php /*?><td align="center"><?php echo $product['discount']; ?></td>
                    <?php 
						if($gst){
					?>
                	<td align="center"><?php echo $product['gst_rate']."%"; ?></td>
                    <?php 
						}
					?><?php */ ?>
                    <td align="center"></td>
                    <td align="center"><?php echo $detail['taxable']; ?></td>
                	<td align="center"><?php echo $detail['amount']; ?></td>
                </tr>
        
                <?php	
							$quantity+=$detail['qty'];
							$taxable+=$detail['taxable'];
							$gstvalue+=$detail['gstvalue'];
                            
						}
					}
                    while($i<10){
				?>
                <tr class="blank" height="30">
                	<td></td><td></td><td></td><td></td><td></td>
                    <td></td><td></td><td></td><td></td>
                </tr>
                <?php 
                         $i++;
                    }
                    if($gstvalue!=0){ 	
					 if($purchaseorder['gsttype']!="IGST"){
				     
				?>
                <tr height="20">
                	<td></td>
                    <td align="right">CGST</td><?php /*?><td></td>
					<?php  if($gst){ echo "<td></td>";}?><?php */?>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td align="left"><?php echo ($gstvalue/2); ?></td>
                </tr>
                <tr height="20">
                	<td></td>
                    <td align="right">SGST</td><?php /*?><td></td>
					<?php  if($gst){ echo "<td></td>";}?><?php */?>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td align="left"><?php echo ($gstvalue/2); ?></td>
                </tr>
                <?php 
				     }
                     else{ 		
				?>
                <tr height="20">
                	<td></td>
                    <td align="right">IGST</td><?php /*?><td></td>
					<?php  if($gst){ echo "<td></td>";}?><?php */?>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td align="left"><?php echo $gstvalue; ?></td>
                </tr>
                <?php 
					 	}
					  } 
					  if($purchaseorder['round_off']!=0){ 
				?>
                <tr height="20">
                	<td></td>
                    <td align="center">Round Off</td><?php /*?><td></td>
					<?php  if($gst){ echo "<td></td>";}?><?php */?>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td align="center"><?php echo $purchaseorder['round_off']; ?></td>
                </tr>
                <?php } ?>
                <?php if($purchaseorder['transport']!=0){ ?>
                <tr height="20">
                	<td></td>
                    <td align="center">Transport</td><?php /*?><td></td>
					<?php  if($gst){ echo "<td></td>";}?><?php */?>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td align="center"><?php echo $purchaseorder['transport']; ?></td>
                </tr>
                <?php } ?>
                <tr height="20">
                	<th></th>
                    <th align="center">Total</th><th></th><th></th><th align="center"><?php echo $quantity; ?></th>
					<?php /*?><?php  if($gst){ echo "<th></th>";}?>
                    <th></th><?php */?><th></th><th></th><th></th>
                    <th align="center"><?php echo $purchaseorder['total']; ?></th>
                </tr>
                <tr height="20">
             		<td colspan="8">Amount Chargeable (in words) :
                		<font size="+1"><?php echo $this->amount->to_words($purchaseorder['total'])." Only";?></font> 
               		</td>
             	</tr>
            </table>
            <table align="center" width="95%" border="1" cellpadding="0" cellspacing="0" >
            <?php 
               if($purchaseorder['gsttype']!=''){
            ?>
                <tr>
                    <th align="center" rowspan="2">HSN/SAC</th>
                    <th align="center" rowspan="2">Taxable<br />Value</th>
                    <?php if($purchaseorder['gsttype']!="IGST"){ ?>
                    <th align="center" colspan="2">Central Tax</th>
                    <th align="center" colspan="2">State Tax</th>
                    <?php }else{ ?>
                    <th align="center" colspan="2">Integrated Tax</th>
                    <?php } ?>
                    <th align="center" rowspan="2">Total</th>
                </tr>
                <tr>
                    <?php if($purchaseorder['gsttype']!='IGST'){ ?>
                    <th align="center">Rate</th>
                    <th align="center">Amount</th>
                    <th align="center">Rate</th>
                    <th align="center">Amount</th>
                    <?php }else{ ?>
                    <th align="center">Rate</th>
                    <th align="center">Amount</th>
                    <?php } ?>
                </tr>
                <?php
                      $amount=$taxable=$gst_value=$total=0;
                     foreach($hsns as $hsn){
                ?>
                <tr>
                    <td align="center"><?php echo $hsn['hsn']; ?></td>
                    <td align="right"><?php echo $hsn['taxable']; ?></td>
                    <?php if($purchaseorder['gsttype']!="IGST"){ ?>
                    <td align="right"><?php echo (($hsn['gstrate']/2)*100).'%'; ?></td>
                    <td align="right"><?php echo $this->amount->toDecimal($hsn['gstvalue']/2); ?></td>
                    <td align="right"><?php echo (($hsn['gstrate']/2)*100).'%'; ?></td>
                    <td align="right"><?php echo $this->amount->toDecimal($hsn['gstvalue']/2); ?></td>
                    <?php }else{ ?>
                    <td align="right"><?php echo (($hsn['gstrate']/2)*100).'%'; ?></td>
                    <td align="right"><?php echo $this->amount->toDecimal($hsn['gstvalue']); ?></td>
                    <?php } ?>
                    <td align="right"><?php echo $this->amount->toDecimal($hsn['gstvalue']); ?></td>
                </tr>
                <?php
                         $taxable+=$hsn['taxable'];
                         $gst_value+=$hsn['gstvalue'];
                         $amount+=$hsn['gstvalue'];
                 }
                ?>
                <tr>
                    <th align="center">Total</th>
                    <th align="right"><?php echo $taxable; ?></th>
                    <?php if($purchaseorder['gsttype']!="IGST"){ ?>
                    <th align="right"></th>
                    <th align="right"><?php echo $gst_value/2; ?></th>
                    <th align="right"></th>
                    <th align="right"><?php echo $gst_value/2; ?></th>
                    <?php }else{ ?>
                    <th align="right"></th>
                    <th align="right"><?php echo $gst_value; ?></th>
                    <?php } ?>
                    <th align="right"><?php echo $amount; ?></th>
                </tr>
            <?php } ?>
                <tr>
                    <td colspan="7" style="border-bottom: 0; padding:10px;">Tax Amount (in words) : Indian Rupees. <?php echo $this->amount->to_words($amount); ?> Only</td>
                </tr>
                <tr>
                    <td colspan="3" style="border: 0; border-left:1px solid; padding:0 10px; ">
                        Our Bank Details:<br>
                    	Bank Name : <?php echo $seller['bank_id']; ?><br />
                    	Bank A/C : <?php echo $seller['acc_no']; ?><br />
                        Bank IFSC : <?php echo $seller['ifsc']; ?><br>
                        A/C Name : <?php echo $seller['name']; ?>
                    </td>
                    <td colspan="4" style="border: 0; border-right:1px solid;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="border: 0; border-left:1px solid; padding:0 10px; ">
                        <?php if($seller['gst_no']!=''){echo "GSTIN - ".$seller['gst_no']; } ?></td>
                    <td colspan="4" align="right" rowspan="2">
                        <strong>for <?php echo $seller['name']; ?></strong><br /><br/><br/>
                        Authorised Signatory
                    </td>
                </tr>
                <tr>
                    <td colspan="3" width="50%" style=" text-align: justify; padding:0 10px; border: 0; border-left:1px solid;">
                        <h4 style="padding: 0; margin: 0;">Declaration: </h4>
                        <p style="padding: 0; margin: 0;">We declare that this invoice shows the actual price of the goods describe and that all particulars are true and Correct.</p>
                    </td>
                </tr>
            </table>
            <center>This is Computer Generated Invoice</center>
            <br /><hr class="to-hide" /><br />
        </div>
        <?php } ?>
        <div id="buttons" style="width:1000px;">
            <input type="hidden" id="print_page" value="1">
            <center>
                <button type="button" class="btn btn-danger" onclick="window.print();" 
                    style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;" >Print</button>
              		<!-- <button type="button" class="btn btn-info" onclick="sendMail('<?php //echo $inv_id; ?>');"
                    	style="background-color:#10B4E6;  height:30px; width:120px; border-radius:5px; color:#FFFFFF; font-size:14px;" >Send Mail</button> -->
                <button type="button" onclick="closeThis('<?php //echo $pre; ?>');" class="btn btn-default"
                    style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;">Close</button>
            </center>
        </div>
		<script src="../bootstrap/js/jquery.js" type="text/javascript"></script>
        <script language="javascript">
        	function closeThis(str){
				var page=str;
				if(page=='report'){
					window.location="../reports?pagename=report";
				}	
				else{
					window.location="../invoice?pagename=invoice";	
				}
			}
			function sendMail(str){
				var id=str;
				var email=prompt("Enter Email-id!");
				if(email!=''){
					var atpos = email.indexOf("@");
					var dotpos = email.lastIndexOf(".");
					if (atpos<1 || dotpos<atpos+2 || dotpos+2>=email.length){
						alert("Not a valid Email-id!");
					}else{
						$.ajax({
							type: "POST",
							url: "../ajax_returns.php",
							data:{id:id,email:email,sendMail:'sendMail'},
							dataType: 'json',
							success: function(data)
							{
								var msg=data['msg'];
								alert(msg);
							}
						});
					}
				}
				else{
					alert("Enter Email-id to send Mail!");	
				}
			}
            function myFunction() {
                var page=document.getElementById("print_page").value;
                var text='';
                if(page==0){
                    text="(ORIGINAL FOR RECIPIENT)";
                    document.getElementById("print_page").value=1;
                    document.getElementById("text").innerHTML=text;
                }
                else if(page==1){
                    text="(DUPLICATE FOR TRANSPORTER)";
                    document.getElementById("print_page").value=2;
                    document.getElementById("text").innerHTML=text;
                    window.print();
                }
                else{
                    text="(TRIPLICATE FOR SUPPLIER)";
                    document.getElementById("print_page").value=0;
                    document.getElementById("text").innerHTML=text;
                    window.print();
                }
                
            }
        </script>
    </body>
</html>