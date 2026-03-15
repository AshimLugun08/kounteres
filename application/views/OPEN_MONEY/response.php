<?php
ob_start();
// echo "<pre>";
// print_r($_POST);die;
if(isset($_SESSION['pay_details'])){
    $last_id = $_SESSION['pay_details']['id'];   
}else{
    redirect("website");
}

if(isset($_POST['layer_payment_id'])){

}else{
    redirect("website");   
}

// print_r($_SESSION['pay_details']);die;

require_once 'layer_api.php';
require_once 'common.php';

$error = "";
$status = "";

if(!isset($_POST['layer_payment_id']) || empty($_POST['layer_payment_id'])){
	$error = "Invalid response.";    
}
try {
    $data = array(
        'layer_pay_token_id'    => $_POST['layer_pay_token_id'],
        'layer_order_amount'    => $_POST['layer_order_amount'],
        'tranid'     			=> $_POST['tranid'],
    );

    if(empty($error) && verify_hash($data,$_POST['hash'],$accesskey,$secretkey) && !empty($data['tranid'])){
        $layer_api = new LayerApi($environment,$accesskey,$secretkey);
        $payment_data = $layer_api->get_payment_details($_POST['layer_payment_id']);

        if(isset($payment_data['error'])){
            $error = "Layer: an error occurred E14".$payment_data['error'];
        }

        if(empty($error) && isset($payment_data['id']) && !empty($payment_data)){
            if($payment_data['payment_token']['id'] != $data['layer_pay_token_id']){
                $error = "Layer: received layer_pay_token_id and collected layer_pay_token_id doesnt match";
            }
            elseif($data['layer_order_amount'] != $payment_data['amount']){
                $error = "Layer: received amount and collected amount doesnt match";
            }
            else {
                switch ($payment_data['status']){
                    case 'authorized':
                    case 'captured':
                        $status = "Payment captured: Payment ID ". $payment_data['id'];
                        break;
                    case 'failed':								    
                    case 'cancelled':
                        $status = "Payment cancelled/failed: Payment ID ". $payment_data['id'];                        
                        break;
                    default:
                        $status = "Payment pending: Payment ID ". $payment_data['id'];
                        exit;
                    break;
                }
            }
        } else {
            $error = "invalid payment data received E98";
        }
    } else {
        $error = "hash validation failed";
    }

} catch (Throwable $exception){
   $error =  "Layer: an error occurred " . $exception->getMessage();
}

  $payment_data['Payment_transation'] = $data;
  $pay_insertdata['payment_id'] = $payment_data['id'];
  $pay_insertdata['payment_details'] = json_encode($payment_data,true);
  $pay_insertdata['status'] = 1;


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Urbanyummy Payment</title>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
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
  <body style="background-color: #a01616;">
 <div class="container mt-5">
  <?php  if($payment_data['status'] == 'authorized' || $payment_data['status'] == 'captured'){ 
      $pay_insertdata['status'] = 1;
      $orderpay['payment_status'] = 1;
      $this->db->update('order',$orderpay,array('id'=>$last_id));        
      $this->db->update('order_payment',$pay_insertdata,array('order_id'=>$last_id));     
  ?>
    <div class="row justify-content-center mt-5">
       <center> <h3 class="text-light">Payment Success</h3> </center>   
        <div class="col-md-8 col-12 mt-5">
            <div class="main">
            <div id="alertinfo" class="dv">
              <center> <?php 
              if(!empty($error))
              echo $error;
              else
             echo "<p>"; echo "Payment ID = "; echo $payment_data['id'];  echo "</p>";   
              ?> </center>
            </div>
            <div id="go" class="dv">
            <center> <a href="<?= base_url('website/index') ?>" class="btn btn-info"> Payment Done </a> </center>
           </div>
           </div>    
        </div>
    </div>
     <?php }elseif ($payment_data['status'] == 'failed' || $payment_data['status'] == 'cancelled'){   
          $pay_insertdata['status'] = 0;
          $orderpay['payment_status'] = 0;
          $this->db->update('order',$orderpay,array('id'=>$last_id));   
          $this->db->update('order_payment',$pay_insertdata,array('order_id'=>$last_id));
     ?>
    <div class="row justify-content-center mt-5">
         <center><h3 class="text-light"> Payment Fail </h3> </center>   
          <div class="col-md-8 col-12 mt-5">
            <div class="main">
             <div id="alertinfo" class="dv">
              <center>  <?php 
              if(!empty($error))
                echo $error;
              else
               echo $status;     
                 ?>   </center>    
             </div>
            <div id="go" class="dv">
             <center> <a href="<?= base_url('website/index') ?>" class="btn btn-warning m-1">Payment Not Done</a></center>   
           </div>
           </div>    
         </div>
    </div>

  <?php }  ?>
 
 </div>
</body>
</html>