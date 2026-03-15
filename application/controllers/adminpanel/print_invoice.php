
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Invoice</title>
    <style>
        .generate-invoice{
            width:100%;
            height:auto;
        }
        .own-container{
          width: 100%;
        }
        .table-print{
            position: absolute;
            /*border:1px solid #000;*/
            padding: 10px;
            /*border-radius: 5px;*/
        }
        .btn-print{
            width: 45%;
            text-align: center;
            position: absolute;
            top:930px;
            margin-bottom: 20px;
        }
        th,td{
          padding:1px;
        }
    </style>

    <style type="text/css" media="print">
            @page {
                    margin:0 10px;
            }
            @media print{
                <?php if(count($invoicedetail['products'])< 14){?>
                table {page-break-inside: avoid;}
                <?php } ?>
                body{
                    background: #f0f9cc !important;
                }
                #printForm{
                  display:none;
                }
                
            }
        </style>
  </head>
  <body id="printArea">

    <section class="generate-invoice">
        <div class="own-container">
        <div class="table-print">
          <table class="table" border="1" width="848" hight="1200" cellspacing="0" cellpadding="0">
              <thead>
                <tr>
                  <td style="padding:0;" width="50%"></td>
                  <td style="padding:0;" width="25%"></td>
                  <td style="padding:0;" width="25%"></td>
                </tr>
                <tr height="30">
                  <th colspan="3" style="font-size: 20px;">Tax Invoice</th>
                </tr>
              </thead>
             <tbody>
               <tr height="250">
                 <td style="vertical-align: top;"><b>Balaji Mobile</b><br>Shree Ram Complex<br>Sarjana Chowk, Main Road<br>Ranchi<br>GSTIN/UIN: 20BANPK7843M1ZB<br>State Name : Jharkhand<br>Email:balajimobileranchi@gmail.com<hr>Buyer<br><b><?php echo $row['name']; ?> (<?php echo $row['mobile'].", ".$row['alternate_no']; ?>)</b><br><?php echo $row['vill'].", ".$row['district'].", Pin - ".$row['delivery_zone']; ?><br>State Name: <?php echo $row['state'];?>,&nbsp;State Code: <?php echo $row['state_code'];?></td>
                 <td style="vertical-align: top;">Invoice No.:<br><b> BM/EC/<?php echo $oid //if(date('m') > 3){ echo date('y')."-"; echo (date('y')+1)."/";}else{ echo (date('y')-1)."-"; echo date('y')."/"; }  echo $row['invoice_no']; ?></b><hr>Delivery Note<hr>Buyers Order No.:<br><hr></td>
                 <td style="vertical-align: top;">Dated:<br><b><?php echo date('d-m-Y',strtotime($row['date'])); ?></b><hr>Payment - C.O.D<hr><?php echo $row['order_no']; ?><hr></td>
               </tr>
             </tbody>
          </table>
          <table class="table" border="1" width="848" hight="1200" cellspacing="0" cellpadding="0">
            <thead>
                <tr height="10" style="text-align: center;">
                  <td width="5%">Sl No.</td>
                  <td width="30%">Description of Goods</td>
                  <td width="10%">HSN/SAC</td>
                  <td width="10%">Quantity</td>
                  <td width="10%">Rate</td>
                  <td width="5%">Per</td>
                  <td width="10%">Disc %</td>
                  <td width="20%">Amount</td>
                </tr>
              </thead>
              <tbody>
               
                <tr>
                  <td width="5%" style="text-align: center; vertical-align: top;"><?php echo $sn; ?></td>
                  <td width="30%" style="text-align: left;"><b><?php echo $ro['name']; ?> <br><?php if($row['state']=='Jharkhand') { ?><span style="float: right; font-size: 11px; color:gray;">CGST TAX</span><br><span style="float: right; font-size: 11px; color:gray;">SGST TAX</span><?php } else{ ?>  <span style="float: right; font-size: 11px; color:gray;">IGST TAX</span>   <?php } ?></b></td>
                  <td width="10%" style="text-align: left; vertical-align: top;"><?php echo $ro['hsn']; ?> </td>
                  <td width="10%" style="text-align: right; vertical-align: top;"><b><?php echo $ro['quantity']; ?> PCS</b><br></td>
                  <td width="10%" style="text-align: right; vertical-align: top;"><?php echo $ro['product_price']; ?><br></td>
                  <td width="5%" style="text-align: center; vertical-align: top;">PCS<br></td>
                  <td width="10%" style="text-align: center; vertical-align: top;">0.00<br></td>
                  <td width="20%" style="text-align: right;"><b><?php echo $p=$ro['quantity']*$ro['product_price']; ?><br><?php if($row['state']=='Jharkhand') { echo (($ro['sell_price']-$ro['product_price'])/2)*$ro['quantity']; ?><br><?php echo (($ro['sell_price']-$ro['product_price'])/2)*$ro['quantity']; } else{ echo ($ro['sell_price']-$ro['product_price'])*$ro['quantity']; } ?></b></td>
                </tr>
       
              <tr height="80">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
              <tr height="25">
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right;"><b><?php echo $qty; ?> PCS</b></td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right;"><b>₹ &nbsp;&nbsp;<?php echo $tp; ?></b></td>
              </tr>
              <tr height="25">
                <td colspan="10">Amount Chargeable (in words)<br><b><?php echo getIndianCurrency($tp); ?> Only.</b></td>
              </tr> 
             
              <tr height="25">
                <td colspan="2" rowspan="2" style="text-align: center;">HSN/SAC</td>
                <!-- <td></td> -->
                <td style="text-align: center;" rowspan="2">Taxable Value</td>
                <td colspan="2" style="text-align: center;">Central Tax</td>
                <td colspan="2" style="text-align: center;">State Tax</td>
                <td rowspan="2" style="text-align: center;"> Total<br> Tax Amount</td>
              </tr> 
              <tr height="25">
                <td style="text-align: center;">Rate</td>
                <td style="text-align: center;">Amount</td>
                <td style="text-align: center;">Rate</td>
                <td style="text-align: center;">Amount</td>
              </tr>

             
              <tr height="25">
                <td colspan="2" style="text-align: center;"><?php echo $rw['hsn']; ?></td>
                <td style="text-align: center;"><?php $tv=$tv+($rw['product_price']*$rw['quantity']); echo $rw['product_price']*$rw['quantity']; ?></td>
                <td style="text-align: center;"><?php echo $rw['gst']/2;?>%</td>
                <td style="text-align: center;"><?php $cta=$cta +(($rw['sell_price']-$rw['product_price'])/2)*$rw['quantity']; echo (($rw['sell_price']-$rw['product_price'])/2)*$rw['quantity']; ?></td>
                <td style="text-align: center;"><?php echo $rw['gst']/2;?>%</td>
                <td style="text-align: center;"><?php echo (($rw['sell_price']-$rw['product_price'])/2)*$rw['quantity']; ?></td>
                <td style="text-align: center;"><?php $tta=$tta + ($rw['sell_price']-$rw['product_price'])*$rw['quantity'];  echo ($rw['sell_price']-$rw['product_price'])*$rw['quantity']; ?></td>
             </tr>
      
              <tr height="25">
                <td colspan="2" style="text-align: right;"><b>Total</b></td>
                <td style="text-align: center;"><b><?php echo $tv; ?> </b></td>
                <td style="text-align: center;"><b> </b></td>
                <td style="text-align: center;"><b><?php echo $cta; ?> </b></td>
                <td style="text-align: center;"><b> </b></td>
                <td style="text-align: center;"><b><?php echo $cta; ?> </b></td>
                <td style="text-align: center;"><b><?php echo $tta; ?></b></td>
             </tr>   
          

              <tr height="25">
                <td colspan="2" rowspan="2" style="text-align: center;">HSN/SAC</td>
                <!-- <td></td> -->
                <td style="text-align: center;" rowspan="2">Taxable Value</td>
                <td colspan="4" style="text-align: center;">IGST Tax</td>
                <td rowspan="2" style="text-align: center;"> Total<br> Tax Amount</td>
              </tr> 
              <tr height="25">
                <td style="text-align: center;" colspan="2">Rate</td>
                <td style="text-align: center;" colspan="2">Amount</td>
              </tr>
               
              <tr height="25">
                <td style="text-align: center;" colspan="2"><?php echo $rw['hsn']; ?></td>
                <td style="text-align: center;"><?php $tv=$tv+($rw['product_price']*$rw['quantity']); echo $rw['product_price']*$rw['quantity']; ?></td>
                <td style="text-align: center;" colspan="2"><?php echo $rw['gst'];?>%</td>
                <td colspan="2" style="text-align: center;"><?php $igst = $igst + ($rw['sell_price']-$rw['product_price'])*$rw['quantity']; echo ($rw['sell_price']-$rw['product_price'])*$rw['quantity']; ?></td>
                <td style="text-align: center;" ><?php $tta=$tta + ($rw['sell_price']-$rw['product_price'])*$rw['quantity'];  echo ($rw['sell_price']-$rw['product_price'])*$rw['quantity']; ?></td>
             </tr>
         
             <tr height="25">
                <td colspan="2" style="text-align: right;"><b>Total</b></td>
                <td style="text-align: center;"><b><?php echo $tv; ?> </b></td>
                <!-- <td style="text-align: center;"><b> </b></td> -->
                <td style="text-align: center;" colspan="2"></td>
                <td style="text-align: center;" colspan="2"><b><?php echo $igst; ?> </b></td>
                <td style="text-align: center;"><b><?php echo $tta; ?></b></td>
             </tr>   

          
              <tr height="25">
                <td colspan="2" style="text-align: center;">Total Amount (In Words)</td>
                <td colspan="6" style="text-align: left;"><b><?php echo getIndianCurrency($tta); ?> Only.</b></td>
             </tr>
             <tr height="150">
                <td colspan="4" style="text-align: left; vertical-align: bottom;"><u>Declaration</u><br>1. Goods Omce Sold Will Not Returned or Exchange.<br>2. Service Will be Provided by The Company Its Self With In Warrenty Period.<br>3. All Disputes Subject To Ranchi Jurisdiction.</td>
                <td colspan="4" style="text-align: right; vertical-align: bottom;"><b>For Balaji Mobile</b><br><span style="margin-top: 50px;">Authorised Signatory</span></td>
             </tr>
              </tbody>

          </table>
        </div>
        </div>
        
    </section>




    
    <section>
        <div class="own-container">
            <div class="btn-print" style="text-align: center;">
                <button class="btn btn-success btn-sm" id="printForm" onclick="printContent('printArea')">Print</button>
            </div>
        </div>
    </section>








<script type="text/javascript">
        function printContent(el){
            var restorepage = document.body.innerHTML;
            var printcontent = document.getElementById(el).innerHTML;
            document.body.innerHTML = printcontent;
            window.print();
            document.body.innerHTML = restorepage;
        }
       </script>

    </body>
    </html>