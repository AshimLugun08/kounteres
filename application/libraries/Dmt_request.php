<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
 class Dmt_request{
    var $ci;
	var $token;
    const DMT_URL = "http://13.127.227.22/freeunlimited/v3/demo";
	//const DMT_URL = "http://13.127.227.22/freeunlimited/v3/";
	const API_KEY = "222829958379611";
	const USER_ID = "357";
	
	var  $hashedheaderstring="";
	
    function __construct() {
       $this->ci =& get_instance();
		$headerstring = self::USER_ID."|".self::API_KEY;
		$this->hashedheaderstring = hash("sha512", $headerstring);
		
    }
	
	public function sendrequest($data){ 
		$url = self::DMT_URL;
		$paramList = array();
		$paramList["apikey"] = self::API_KEY;
		$paramList["mobileno"] = $data['mobile'];
		$paramList["beneficiary_account_no"] = $data['acc_no'];
		$paramList["beneficiary_ifsc"] = $data['ifsc'];
		$paramList["amount"] = floatval($data['transfer_amt']);
		$paramList["orderid"] = $data['order_id'];
		$paramList["purpose"] = "OTHERS";
		$paramList["remarks"] = "Shop Payment";
		$paramList["callbackurl"] = base_url();
		$payload = json_encode($paramList, true);

		
		$header= array('Content-Type:application/json','Authorization:'.$this->hashedheaderstring);
		$ch = curl_init("$url/transfer.php");
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		$file_contents = curl_exec ($ch); // execute
		$err = curl_error($ch);
		curl_close($ch);
		$result=json_decode($file_contents,true);
        //echo $result;die;
		return $result;
	}
	
	
}