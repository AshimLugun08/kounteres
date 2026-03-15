
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" moznomarginboxes mozdisallowselectionprint>
    <head>
        <meta charset="UTF-8">
        <title>Invoice</title>
        <style type="text/css" media="print">
			@page {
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
				#invoice{
					margin-top:15px;
					margin-right:0px;
					margin-left:0px;
					color: #000;

  				}
			}
		</style>
        <style>
        
            #invoice{
                /* margin: 0 auto; */
                /* border: 1px solid black; */
                /* padding: 2px; */

            }
        </style>
    </head>
    <body>
		
	<div id="invoice" style="width:390px; height:auto; margin:0px 10px;">
		<table style="margin:5px; width:100%;  height:auto;" cellpadding="1" cellspacing="0">
		<tr>
			<td colspan="6" style="text-align: center;"><span style="font-weight:900; font-size:15px; line-height:20px;">TAX INVOICE</span><br><span style="font-weight:900; font-size:35px; line-height:20px;">Little Chilies</span></td>
		</tr>
		<tr style="border-bottom: 1px solid black;  border-collapse: collapse; ">
			<td colspan="6" align="center">
				<font style="font-size:12px; font-weight:700; font-family:Arial, Helvetica, sans-serif; line-height:0px;"><?php echo $order['shopname']; ?><br /></font>
                <font style="font-size:11px; font-weight:700; font-family:Arial, Helvetica, sans-serif; line-height:0px;"><?php echo $order['shop_address'].",".$order['shop_district']." ".$order['shop_state']." - ".$order['shop_pincode']; ?><br></font>
				<font style="font-size:11px; font-weight:700; font-family:Arial, Helvetica, sans-serif; line-height:0px;"><?php if(!empty($order['shop_mobile'])){ echo "Phone : ".$order['shop_mobile']; } ?></br></font>
                <font style="font-size:11px; font-weight:700; font-family:Arial, Helvetica, sans-serif; line-height:0px;"><?php if(!empty($order['shop_email'])){ echo "Email ID : ".$order['shop_email']; } ?></br></font>
                <font style="font-size:15px; font-weight:900; font-family:Arial, Helvetica, sans-serif; line-height:0px;"><?php if(!empty($order['shop_gst'])){ echo "GSTIN : ".$order['shop_gst']; } ?></br></font>
			</td>
		</tr>
		<tr>
			<td align="left" colspan="3" style="font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;"><!-- MemberID:-  <?php //echo $order['member']; ?> --></td>
			<td align="right" colspan="3" style="font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;">Bill No:- <?php echo str_replace('ORDER-','',$order['order_no']); ?></td>
		</tr>
		<tr>
			<td align="left" colspan="3" style="font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;">Name :- <?php echo $order['cust_name'] ?></td>
			<td align="right" colspan="3" style="font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;">Date :- <?php echo date( 'd/m/Y',strtotime($order['date'])); ?></td>
		</tr>
		<tr style="border-bottom: 1px solid black;  border-collapse: collapse; ">
			<td align="left" colspan="3" style="font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;">Mobile :- <?php echo $order['cust_mob'] ?></td>
			<td align="right" colspan="3" style="font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;">Time :- <?php echo date( 'h:i A',strtotime($order['time'])); ?></td>
		</tr>
		<tr>
			<td colspan="6">
			<table  style="font-size:12px;  font-family:Arial, Helvetica, sans-serif;" cellpadding="0" cellspacing="0">
			<tr height="25" style="border-bottom: 1px solid black;  border-collapse: collapse; ">
				<th width="2%" style="font-weight:900;text-align:right; ">#</th>
				<th align="left" width="48%" style="font-weight:900; padding-left:5px;">Description</th>
				<th width="15%" style="font-weight:900; text-align:center;">MRP</th>
				<th align="center" width="10%" style="font-weight:900; text-align:center;">Qty.</th>
				<th align="center" width="10%" style="font-weight:900; text-align:center;">Rate</th>
				<th align="center" width="15%" style="font-weight:900; text-align:center;">Amount</th>
			</tr>
			<?php
					if(!empty($order_product)){	$i=0;
						$t_mrp=$t_profit=$t_qty=$t_price=$t_gstvalue=$t_taxable=0;
						foreach($order_product as $detail){ $i++;
				?>
			<tr height="25" style="font-size:12px; border-bottom: 1px solid black;  border-collapse: collapse; font-weight:900;">
			<td width="2%" style="text-align: left;"><?php echo $i; ?></td>
			<td width="48%"style="padding-left:5px; text-align: left;"><?php echo ucwords($detail['product_name']); ?></td>
				<td width="10%" style="text-align: left;"><?php echo $detail['mrp']; ?></td>
				<td width="5%" style="text-align: left;"><?php echo round($detail['qty']); ?></td>
				<!-- <td><?php //$disc_amt=($detail['mrp']-$detail['rate']); 
				//$disc_perc=($disc_amt/$detail['mrp'])*100;
				//echo $this->amount->toDecimal($disc_perc)."%";?></td> -->
				<td width="15%" style="text-align: left;"><?php echo $this->amount->toDecimal($detail['rate']); ?></td>
				<td width="15%" style="text-align: right;"><?php echo $this->amount->toDecimal($detail['amount']); ?></td>
			</tr>
			<?php	
							$t_qty+=$detail['qty'];
							$t_taxable+=$detail['taxable'];
							$t_mrp+=($detail['mrp']*$detail['qty']);
							$t_price+=$detail['amount'];
							$t_gstvalue+=$detail['gstvalue'];
							$t_profit+=$detail['profit']*$detail['qty'];    
						}
					} 
				?>
				<tr height="50" style="border-bottom: 1px solid black;  border-collapse: collapse;">
					<th width="50%" colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Item Qty. :  <?php echo $t_qty; ?></th>
					<th width="50%" colspan="3" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><span>BILL DISC :- <?php echo $this->amount->toDecimal($t_mrp-$t_price); ?></span><br><span> G.TOTAL :-  <?php echo $this->amount->toDecimal($t_price); ?></span></th>
				</tr>
				<tr height="50" style="border-bottom: 1px solid black;  border-collapse: collapse;">
					<th width="30%" colspan="3" align="left" style="font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">GST Summary <br> TOTAL GST : 0.00</th>
					<th width="70%" colspan="3" align="left" style="font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><i>TOTAL SAVING :- <?php echo $this->amount->toDecimal($t_mrp-$t_price); ?></i></th>
				</tr>
				<tr height="20" style="border-bottom: 1px solid black;  border-collapse: collapse;">
					<td colspan="6"><b style="font-size:12px; font-weight:900;">Rs. <?php echo strtoupper($this->amount->to_words($t_price))." Only"; ?></b></td>	
				</tr>
				<!-- <tr>
					<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total Qty.</th>
					<th colspan="3" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo $t_qty; ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total Taxable</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(+)".$this->amount->toDecimal($t_mrp-$t_gstvalue); ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total Amount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(+)".$this->amount->toDecimal($t_mrp); ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total SGST</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(+)".$this->amount->toDecimal($t_gstvalue/2); ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total CGST</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(+)".$this->amount->toDecimal($t_gstvalue/2); ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total GST</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(+)0.00"; ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Total Disc. Amount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(-)".$this->amount->toDecimal($t_mrp-$t_price); ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;">Net Payable Amount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif; font-weight:900;"><?php echo "(₹)".$this->amount->toDecimal($t_price); ?></th>
				</tr>
			<tr style="border-top: 1px solid black; border-bottom: 1px solid black;  border-collapse: collapse;">
				<td colspan="5" style="padding:1px !important; font-size:12px; font-weight:900; font-family:Arial, Helvetica, sans-serif;">You Have Saved Rs.<?php echo $this->amount->toDecimal($t_mrp-$t_price); ?> in this visit.</td>
			</tr> -->
			<tr  style="font-size:12px; font-family: serif;">
				<td colspan="6" style="font-weight:900;">
					<b style="padding:1px !important;  ">Terms & Conditions :</b>
					<p style="padding:1px !important; margin:1px !important; ">1. Goods once sold would not be returned and cash refund.</p>
				</td>
			</tr>
			<tr>
				<th colspan="6" style="font-weight:700; font-size:11px; font-family:Arial, Helvetica, sans-serif;">E &.O.E &nbsp;&nbsp;&nbsp;&nbsp;For "<?php echo $order['shopname']; ?>"</th>
			</tr>
			<tr align="center">
				<th colspan="6" style="font-weight:700; font-size:16px; font-style:italic; font-family:cursive;">!!! Thanks !!! Visit Again !!!</th>
			</tr>
		</table>
			</td>
		</tr>
	</table>

	</div>	
	<div class="clear:both"></div>
	<div id="buttons" style="width:288px; margin-top:10px;">
            <input type="hidden" id="print_page" value="1">
            <center>
                <button type="button" class="btn btn-danger" onclick="window.print();" style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;" >Print</button>
                <button type="button" onclick="Previous()" class="btn btn-default"  style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;">Close</button>
            </center>
        </div>
        <script language="javascript">
        	function Previous() {
            window.history.back();
        }
        </script>
    </body>
</html>