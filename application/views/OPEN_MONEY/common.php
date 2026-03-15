<?php
//Change below accesskey, secretkey to test 
$accesskey = 'f45951b0-e4f3-11ed-a32d-f1bcbac25f7a';
$secretkey = 'f899f313bddf87297f5e154ec3d2b9b2fca8607c';


//Change below accesskey, secretkey to Live

// $accesskey = 'f45951b0-e4f3-11ed-a32d-f1bcbac25f7a';
// $secretkey = 'f899f313bddf87297f5e154ec3d2b9b2fca8607c';

//  Changing environment to live requires remote_script also to be used for live and change accesskey,secretkey too
    $environment = 'test';


//  $environment = 'live';

//  echo "<pre>";
// print_r($_SESSION['get_details']);die;

   $amount = ceil($_SESSION['pay_details']['amount']);
   $name = $_SESSION['pay_details']['name'];
   $email = $_SESSION['pay_details']['email'];
   $contactno = $_SESSION['pay_details']['contactno'];
   $last_id = $_SESSION['pay_details']['id'];

   // 'amount' => $amount,
   //  Sample data

   $sample_data = [
                'amount' => $amount,
                'currency' => 'INR',
                'name'  => $name,
                'email_id' => $email,
                'contact_number' => $contactno,
				'mtx' => ''
              ];


 $remote_script = "https://sandbox-payments.open.money/layer";

//for production
// $remote_script = "https://payments.open.money/layer";


//Hash functions requried in both request and response
function create_hash($data,$accesskey,$secretkey){
    ksort($data);
    $hash_string = $accesskey;
    foreach ($data as $key=>$value){
        $hash_string .= '|'.$value;
    }
    return hash_hmac("sha256",$hash_string,$secretkey);
}

function verify_hash($data,$rec_hash,$accesskey,$secretkey){
    $gen_hash = create_hash($data,$accesskey,$secretkey);
    if($gen_hash === $rec_hash){
        return true;
    }
    return false;
}