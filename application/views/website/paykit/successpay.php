<?php include('Crypto.php')?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payment Successful</title>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" >

</head>
<style type="text/css">
	.main {
		margin-left:30px;
		font-family:Verdana, Geneva, sans-serif, serif;
	}
	.text {
		float:left;
		width:180px;
	}
	.dv {
		margin-bottom:5px;
        margin-top:5px;
	}
	.logo {
		margin-bottom:20px;
        margin-top:5px;
	}
</style>
<?php
error_reporting(0);
	
	$workingKey=CCA_WORKING_KEY;		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];	
		//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);

	
	// order_id=ORDER-19023864&tracking_id=312009514635&bank_ref_no=1682141572864&order_status=Success
	// &failure_message=&payment_mode=Net Banking&card_name=AvenuesTest&status_code=null&status_message=Y¤cy=INR
	// &amount=564.00&billing_name=Ravindra Srivastava&billing_address=Near Jharkhand Gramin Bank, Main Road Dhumsa Toli Gali,
	// Upper Chutia&billing_city=&billing_state=Jharkhand&billing_zip=834001&billing_country=India&billing_tel=7050664577&
	// billing_email=rajmahalspices@gmail.com&delivery_name=JaiShree&delivery_address=ranchi&delivery_city=Giridh&delivery_state=Jharkhand&
	// delivery_zip=825101&delivery_country=India&delivery_tel=8507340078&merchant_param1=&merchant_param2=&merchant_param3=&merchant_param4=&
	// merchant_param5=&vault=N&offer_type=null&offer_code=null&
	// discount_value=0.0&mer_amount=564.00&eci_value=null&retry=N&response_code=0&billing_notes=&trans_date=22/04/2023 11:02:52&
	// bin_country=//Crypto Decryption used as per the specified working key.

	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	// print_r($decryptValues);die;

	// Array ( [0] => order_id=ORDER-19023864 [1] => tracking_id=312009514666 [2] => bank_ref_no=1682141838637 [3] => order_status=Success
	//  [4] => failure_message= [5] => payment_mode=Net Banking [6] => card_name=AvenuesTest [7] => status_code=null [8] => status_message=Y
	//   [9] => currency=INR [10] => amount=564.00 [11] => billing_name=Ravindra Srivastava [12] => billing_address=Near 
	//   Jharkhand Gramin Bank, Main Road Dhumsa Toli Gali, Upper Chutia [13] => billing_city= [14] => billing_state=Jharkhand [15] => 
	//   billing_zip=834001 [16] => billing_country=India [17] => billing_tel=7050664577 [18] => billing_email=rajmahalspices@gmail.com [19]
	//    => delivery_name=JaiShree [20] => delivery_address=ranchi [21] => delivery_city=Giridh [22] => delivery_state=Jharkhand [23] =>
	//     delivery_zip=825101 [24] => delivery_country=India [25] => delivery_tel=8507340078 [26] => merchant_param1= [27] => merchant_param2=
	// 	 [28] => merchant_param3= [29] => merchant_param4= [30] => merchant_param5= [31] => vault=N [32] => offer_type=null [33] =>
	// 	  offer_code=null [34] => discount_value=0.0 [35] => mer_amount=564.00 [36] => eci_value=null
	//  [37] => retry=N [38] => response_code=0 [39] => billing_notes= [40] => trans_date=22/04/2023 11:07:17 [41] => bin_country= )

	$dataSize=sizeof($decryptValues);
	echo "<center>";

// 	$working_key=CCA_WORKING_KEY;
		
// 	$decryptValues=explode('&',$api->decrypt($encResp,$working_key));
		
foreach($decryptValues as $s)
{
$information=explode('=',$s);
$ar[$information[0]]=$information[1];
}

//  $trans=$this->db->get_where('transaction_pay',array('order_id'=>$ar['order_id']))->row_array();
 
// if(!empty($trans))
// {
	$tr['order_id']=$ar['order_id'];
$tr['order_status']=$ar['order_status'];
$tr['status']=1;
$tr['payment_mode']=$ar['payment_mode'];
$tr['traking_id']=$ar['tracking_id'];
$tr['bank_ref_no']=$ar['bank_ref_no'];
$tr['delivery_tel']=$ar['delivery_tel'];
$tr['added_on']=date('Y-m-d H:i:s');
$tr['payment_details']=	$rcvdString;
// $this->db->where('order_id',$ar['order_id']);
$up=$this->db->insert('order_payment',$tr);


	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
		if($i==3)	$order_status=$information[1];
	}
	if($order_status==="Success")
	{
		$this->db->update('order',array('payment_status'=>1),array('id'=>$ar['order_id']));
		$order_detail=$this->db->get_where('order',array('id'=>$ar['order_id']))->row_array();
		$this->db->update('cart',array('status'=>0),array('cust_id'=>$order_detail['cust_id'],'status'=>1));
		$msg="Thank you for shopping with us. Your credit card has been charged and your transaction is successful. We will be shipping your order to you soon.";
		
	}
	else if($order_status==="Aborted")
	{
		$msg="<br>Payment failed ,We will keep you posted regarding the status of your order through e-mail!";
		// $msg="<br>Thank you for shopping with us.We will keep you posted regarding the status of your order through e-mail";
	
	}
	else if($order_status==="Failure")
	{
		// $msg="<br>Thank you for shopping with us.However,the transaction has been declined.";
		$msg="<br>Payment failed!";
	}
	else
	{
		$msg="<br>Security Error. Illegal access detected";
	}

	?>
<!-- <body> -->
<div class="main">
	<div class="logo">
    <img src="<?php echo file_url("assets/website/images/lclogo.jpg"); ?>"   style="height:100px;" >
		<!-- <img src="logo.png" height="20" alt="Layer Payment" /> -->
	</div>
    <!-- <div id="alertinfo" class="dv">

    </div> -->
	<!-- if() -->
<?php if($order_status ==="Success"){ ?>
    <div style="text-align:center;"><br>
            <img src="<?php echo base_url('assets/images/suceessgif.gif'); ?>"  height="150px;">
            <h4><?php echo $msg ?></h4>
			<a href="<?php echo base_url('website/myorders') ?>"><button type="button" class="btn btn-success">My Orders</button></a>
			<a href="<?php echo base_url('cart') ?>"><button type="button" class="btn btn-success">My Cart</button></a>
        </div>
		<?php }else{ ?>
			<div style="text-align:center;"><br>
            <img src="<?php echo base_url('assets/images/error-img.gif'); ?>"  height="150px;">
            <h4><?php echo $msg ?></h4>
			<button type="button" class="btn btn-success">Success</button>
			<a href="<?php echo base_url('website/myorders') ?>"><button type="button" class="btn btn-success">My Orders</button></a>
			<a href="<?php echo base_url('cart') ?>"><button type="button" class="btn btn-success">My Cart</button></a>
        </div>
		<?php  } ?>

</div>

<!-- </body> -->
</html>