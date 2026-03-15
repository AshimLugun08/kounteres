<!doctype html>
<html>

<head>
   <title></title>
</head>
<style media="print">
   @page {
      margin: 10px 10px;
      size: 8.27in 11.69in;
      height: 3508 px;
      width: 2480 px;
    
      /*this affects the margin in the printer settings*/
      -webkit-print-color-adjust: exact;
   }

   @media print {
      table {
         page-break-inside: avoid;
      }

      #button {
         display: none;
      }
   }
</style>

<body>
<?php
 $userid = $this->session->user;
 $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
 
?>
   <!-- <div class="container" style="height:10px; background-color:#FFFFFF"></div> -->
   <div clas="container jumbotron" style="background-color:#FFFFFF;">
      <div class="row">

         <div class="col-md-1"></div>
         <div class="col-sm-3 col-md-3"><img src="<?php echo file_url(); ?>assets/website/images/dcdasicart_logo.jpeg" class="img-fluid w-50"></div>
         <div class="col-sm-6 col-md-6 text-center">
            <h1><?php echo $order['shopname']; ?></h1>
            <?php if(!empty($order['shop_gstno'])){ echo " <h6><b>GSTIN :- ".$order['shop_gstno']."</b></h6>"; } ?>         
            <b><?php echo $order['shop_address']; ?><br>
            <b><?php echo $order['shop_district']. " , ".$order['shop_state']." - ".$order['shop_pincode']; ?></b><br>
            <?php if(!empty($order['shop_mobile'])){ echo "<b>Contact :- ".$order['shop_mobile']."</b><br>"; } ?>
            <?php if(!empty($order['shop_email'])){ echo "<b>Email ID :- ".$order['shop_email']."</b>"; } ?>         

         </div>
         <div class="col-md-1"></div>         
      </div>
      <!--end of row-->
      <br>
      <hr style="border:solid">

      <div class="col-md-12 table-responsive">
         <table class="table" border="1">
            <tr>
               <td width="30%">
                  <h3>Order No:</h3><br>
                  <b></b><?php echo $order['order_no'];?>
               </td>
               <td rowspan="4">
                  <center>
                     <h6><b>Billing Address</b></h6>
                  </center>
                  <br>
                  <b style="font-size:12px;">
                     <p>Name : <?php echo $order['custname'] ?></p>
                     <p>Mobile No. :<?php echo $order['custmobile'] ?></p>
                     <p>Address : <?php echo $order['delivery_address']." , ".$order['cust_district']." , \n".$order['cust_state']." - ".$order['delivery_pincode'] ?></p>
                  </b>
               </td>
               <td rowspan="4">
                  <center>
                     <h6><b>Shipping Address</b></h6>
                  </center>
                  <br>
                  <b style="font-size:12px;">
                  <p>Name : <?php echo $order['custname'] ?></p>
                     <p>Mobile No. :<?php echo $order['delivery_mobileno'] ?></p>
                     <p>Address : <?php echo $order['delivery_address']." , ".$order['cust_district'].", \n".$order['cust_state']." - ".$order['delivery_pincode'] ?></p>
                  </b>
               </td>
               <td rowspan="4"><span><b><br></br><br>Keep this invoice <br>and manufacture<br> card for warranty purpose</b>
                     <br>
               </td>
            </tr>
            <tr>
               <td><b style="font-size:18px;">Order Date: <?php echo date('d/m/Y',strtotime($order['added_on'])); ?></b></td>

            </tr>
            <tr>
               <td><b style="font-size:18px;"></b></td>
            </tr>

         </table>
         <hr>

      </div>
      <div class="col-md-12 table-responsive">
         <table class="table table-bordered">
            <tr>
               <th>Sl.NO</th>
               <th width="40%" colspan="2">
                  <center>Product Description</center>
               </th>
               <th colspan="2">HSN Code</th>
               <th colspan="2">Qty</th>
               <th colspan="2">Price</th>
               <th colspan="1">Tax</th>
               <th colspan="4" width="10%">Total</th>
            </tr>


            <?php $i = 0;
            $ptotal = 0;
            foreach ($order_product as $rec) {
              
               $i++;
               $total = 0;
            ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td colspan="2">Product :- <?php echo $rec['productname'] . "<br>Model -" . $rec['attr_value_name'] ."<br>" . $rec['pcode']; ?> </td>
                  <td colspan="2"></td>
                  <td colspan="2"><?php echo $this->amount->toDecimal($rec['quantity']) ?></td>
                  <td colspan="2"><?php echo $this->amount->toDecimal($rec['price']) ?></td>
                  <td colspan="1"><?php $tax = 0;
                                    if (!empty($rec['tax'])) {
                                       echo $this->amount->toDecimal($tax = $rec['tax']);
                                    } else {
                                       echo $this->amount->toDecimal($tax = 0);
                                    } ?></td>
                  <td colspan="4"><?php $total = ($rec['price']*$rec['quantity']) + $tax;
                                    echo $this->amount->toDecimal($total); ?></td>

               
               </tr>
            <?php $ptotal += $total;
            } ?>

            <tr>
               <td width="80%" colspan="11"><b style="font-size:18px;">Total(In Words):-  <?php echo strtoupper($this->amount->to_words($ptotal))."only"; ?></b></td>
               <td width="20%" colspan=""><?php echo $this->amount->toDecimal($ptotal); ?></td>
            </tr>
            <tr height="150px">
               <td width="100%" colspan="14">
                  <b style="font-size:15px;">
                     Terms And Condition<br>
                  </b>
                  <b style="font-size:15px;">
                     1 Payment(s) through this Service may only be made with a Credit Card, Debit card or Net
                     Banking.<br>
                     2.Before using this Service, it is recommended that the user shall make necessary enquiry
                     about the charges or fees payable against the Credit/Debit card used from Credit Card or
                     the Debit Card service provider i.e. the respective Bank.<br>
                     3.Amount once paid will not be refunded under any circumstances<br>
                  </b>
               </td>
            </tr>


         </table>
      </div>
   </div>
   <br><br>
   <div id="print">
      <center>
      <button type="button" id="button" class="btn btn-danger" onClick="window.print();">Print</button>
      <!-- <a href='<?php //echo base_url("admin/sales/send_waysms/$order_id");?>'><button type="button" class="btn btn-success"><i class="fas fa-envelope"></i> Send Sms</button></a> -->
      </center>
   </div>
</body>

</html>
<script>

</script>
<?php
function numberTowords($num)
{
   $ones = array(
      1 => "One",
      2 => "Two",
      3 => "Three",
      4 => "Four",
      5 => "Five",
      6 => "Six",
      7 => "Seven",
      8 => "Eight",
      9 => "Nine",
      10 => "Ten",
      11 => "Eleven",
      12 => "Twelve",
      13 => "Thirteen",
      14 => "Fourteen",
      15 => "Fifteen",
      16 => "Sixteen",
      17 => "Seventeen",
      18 => "Eighteen",
      19 => "Nineteen"
   );
   $tens = array(
      1 => "Ten",
      2 => "Twenty",
      3 => "Thirty",
      4 => "Forty",
      5 => "Fifty",
      6 => "Sixty",
      7 => "Seventy",
      8 => "Eighty",
      9 => "Ninety"
   );
   $hundreds = array(
      "Hundred",
      "Thousand",
      "Million",
      "Billion",
      "Trillion",
      "Quadrillion"
   ); //limit t quadrillion 
   $num = number_format($num, 2, ".", ",");
   $num_arr = explode(".", $num);
   $wholenum = $num_arr[0];
   $decnum = $num_arr[1];
   $whole_arr = array_reverse(explode(",", $wholenum));
   krsort($whole_arr);
   $rettxt = "";
   foreach ($whole_arr as $key => $i) {
      if ($i < 20) {
         $rettxt .= $ones[$i];
      } elseif ($i < 100) {
         $rettxt .= $tens[substr($i, 0, 1)];
         $rettxt .= " " . $ones[substr($i, 1, 1)];
      } else {
         $rettxt .= $ones[substr($i, 0, 1)] . " " . $hundreds[0];
         $rettxt .= " " . $tens[substr($i, 1, 1)];
         $rettxt .= " " . $ones[substr($i, 2, 1)];
      }
      if ($key > 0) {
         $rettxt .= " " . $hundreds[$key] . " ";
      }
   }
   if ($decnum > 0) {
      $rettxt .= " and ";
      if ($decnum < 20) {
         $rettxt .= $ones[$decnum];
      } elseif ($decnum < 100) {
         $rettxt .= $tens[substr($decnum, 0, 1)];
         $rettxt .= " " . $ones[substr($decnum, 1, 1)];
      }
   }
   echo $rettxt;
}



?>