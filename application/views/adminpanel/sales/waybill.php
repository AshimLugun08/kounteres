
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
  				}
			}
		</style>
        <style>
        	.bleft{
				border-left:1px solid #999;
			}
        	.bbottom{
				border-bottom:1px solid #999;
			}
        	.bright{
				border-right:1px solid #999;
			}
        	.btop{
				border-top:1px solid #999;
			}
            #invoice{
                /* margin: 0 auto; */
                /* border: 1px solid black; */
                /* padding: 2px; */
            }
        </style>
    </head>
    
    <body>
	<div id="invoice" style="width:288px; margin:10px auto;">
		<table style="border: 1px solid black;  border-collapse: collapse;" cellpadding="1" cellspacing="0" width="288px">
		<tr>
			<td colspan="4" style="border: 1px solid black;  border-collapse: collapse; text-align: center;"><h4 style="margin: 0; padding:0;">Sinfokart<img src="<?php echo base_url('assets/images/logo.png'); ?>"  style="width:200px; height:70px"></h4></td>
		</tr>
		<tr>
			<td colspan="4" align="center" style="border: 1px solid black;  border-collapse: collapse;"> <font style="font-size:12px; font-family:Arial, Helvetica, sans-serif"><?php echo $order['shopname']; ?><br /></font>
                <font style="font-size:11px; font-family:Arial, Helvetica, sans-serif"><?php echo $order['shop_mobile']; ?></br></font>
                <font style="font-size:11px; font-family:Arial, Helvetica, sans-serif;"><?php echo $order['shop_address'].",".$order['shop_district']."<br>".$order['shop_state']." - ".$order['shop_pincode']; ?></td>
		</tr>
		<tr>
			<!-- <td colspan="3" style="border-left: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">MemberID:-  <?php //echo $order['member']; ?></td> -->
			<td colspan="2" style="border-right: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Bill No:- <?php echo str_replace('ORDER-','',$order['order_no']); ?></td>
			<td colspan="2" style="border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">GST No:- 20888AAAAAAADEMO</td>
		</tr>
		<tr>
			<td colspan="3" style="border-left: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Name :- <?php echo $order['custname'] ?></td>
			<td colspan="2" style="border-right: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Date :- <?php echo date( 'd/m/y',strtotime($order['added_on'])); ?></td>
		</tr>
		<tr>
			<td colspan="3" style="border-left: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Mobile:- <?php echo $order['custmobile'] ?></td>
			<td colspan="2" style="border-right: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Time :- <?php echo date( 'h:i A',strtotime($order['added_on'])); ?></td>
		</tr>
		<tr>
			<td colspan="5" style="border-left: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Delivery Address:- <?php echo $order['delivery_address'].", ".$order['cust_district'].", ".$order['cust_state']." - ".$order['delivery_pincode']; ?></td>
			
		</tr>
		<tr>
			<td colspan="5">
			<table style="border-top: 1px solid black;  border-collapse: collapse; font-size:12px; font-family:Arial, Helvetica, sans-serif;" cellpadding="0" cellspacing="0">
			<tr align="center">
				<th style="border-top: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black;  border-collapse: collapse;">Qty.</th>
				<th style="border: 1px solid black;  border-collapse: collapse;">MRP</th>
				<th style="border: 1px solid black;  border-collapse: collapse;">Dis%</th>
				<th style="border: 1px solid black;  border-collapse: collapse;">Rate</th>
				<th style="border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;  border-collapse: collapse;">Amount</th>
			</tr>
			<?php
					if(!empty($order_product)){	$i=0;
						// echo PRE;print_r($order_product);die;
						$t_mrp=$t_profit=$t_qty=$t_price=$t_gstvalue=0;$delivery_c=0;

						foreach($order_product as $detail){ $i++;
							// echo PRE;
							// print_r($detail);die;
				?>
			<tr align="left">
				<th colspan="5" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php echo $i.". ".ucwords($detail['productname']); ?></th>
			</tr>
			<tr align="center" style="font-size:12px;">
				<td ><?php echo $detail['quantity']; ?></td>
				<td><?php echo $detail['mrp']; ?></td>
				<td><?php $disc_amt=($detail['mrp']-$detail['price']); 
				// $disc_perc = ($disc_amt/$detail['mrp'])*100;
				$disc_perc = ($disc_amt*100)/$detail['mrp'];
				echo $this->amount->toDecimal($disc_perc)."%";?></td>
				<td><?php echo $this->amount->toDecimal($detail['price']); ?></td>
				<td><?php $amount=$detail['price']*$detail['quantity']; echo $this->amount->toDecimal($amount); ?></td>
			</tr>
			<?php	
							$t_qty+=$detail['quantity'];
							$t_mrp+=($detail['mrp']*$detail['quantity']);
							$t_price+=$amount;
							$delivery_c+=$detail['delivery_charge'];
							// $t_gstvalue+=$detail['gstvalue'];
							$t_profit+=$detail['profit']*$detail['quantity'];    
						}
					} 
				?>
			<tr style="border-top: 1px solid black;  border-collapse: collapse;">
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Total Qty.</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php echo $t_qty; ?></th>
			</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Total Amount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php echo $this->amount->toDecimal($t_mrp); ?></th>
				</tr>
				<!-- <tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Total Profit</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php echo $this->amount->toDecimal($t_profit); ?></th>
				</tr> -->
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Total Disc. Amount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php echo $this->amount->toDecimal($t_mrp-$t_price); ?></th>
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Delivery Charge</th>
				
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php echo $this->amount->toDecimal($order['delivery_rate']); ?></th>
				<!-- <th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><php echo $this->amount->toDecimal($delivery_c); ?></th> -->
				</tr>
				<tr>
				<!-- <th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Coupon Code</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><php 
				if(!empty($coupondata)){
                 
                   echo $coupondata['couponcode'];
			

				}
			 ?></th> -->
				</tr>
				<tr>
				<!-- <th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Coupon Discount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><php 
				if(!empty($coupondata)){
                 
                   echo $coupondata['discount']."%";
			

				}
			 ?></th> -->
				</tr>
				<tr>
				<th colspan="3" align="left" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">Net Payable Amount</th>
				<th colspan="2" align="right" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;"><?php // echo $this->amount->toDecimal($t_price);
				echo $order['order_total']; ?></th>
				</tr>
			<tr style="border-top: 1px solid black; border-bottom: 1px solid black;  border-collapse: collapse;">
				<td colspan="5" style="padding:1px !important; font-size:12px; font-family:Arial, Helvetica, sans-serif;">You Have Saved Rs.<?php echo $this->amount->toDecimal($t_mrp-$t_price); ?> in this Purchase.</td>
			</tr>
			<tr  style="font-size:12px; font-family: serif;">
				<td colspan="5">
					<b style="padding:1px !important; ">Terms & Conditions :</b>
					<p style="padding:1px !important; margin:1px !important;">1. Goods once sold would not be returned and cash refund.</p>
					<!-- <p style="padding:1px !important; margin:1px !important;">2. Goods may be exchangesd within a week only on presentation of bill (Timming 1 PM to 4 PM).</p> -->
					<p style="padding:1px !important; margin:1px !important;">2. Item should not be opened or broken.</p>
					<p style="padding:1px !important; margin:1px !important;">3. No guarantee for colours & preservatives</p>
				</td>
			</tr>
			<tr style="border-top: 1px solid black;  border-collapse: collapse;" align="center">
				<th colspan="5" style="padding:1px !important; margin:1px !important; font-style:italic; font-size:11px; font-family:Arial, Helvetica, sans-serif;">Regd. Office : Near Gramin Bank, Main Road Upper Chutia, Dhumsa Toli Gali ,Ranchi,Jharkhand-834001
</th>
			</tr>
			<tr style="border-top: 1px solid black;  border-collapse: collapse;" align="center">
				<th colspan="5" style="padding:1px !important; margin:1px !important; font-style:italic; font-size:11px; font-family:Arial, Helvetica, sans-serif;">Thankyou For Shopping <br> Visit Again</th>
			</tr>

		</table>
			</td>
		</tr>
	</table>
	<div id="buttons" style="width:288px; margin-top:10px;">
            <input type="hidden" id="print_page" value="1">
            <center>
                <button type="button" class="btn btn-danger" onclick="window.print();" 
                    style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;" >Print</button>
                <button type="button" onclick="Previous()" class="btn btn-default"
                    style="background-color:#F70004; height:30px; width:70px; border-radius:5px; color:#FFFFFF; font-size:14px;">Close</button>
            </center>
        </div>
	</div>	
        <script language="javascript">
        	function Previous() {
            window.history.back();
        }
        </script>
    </body>
</html>