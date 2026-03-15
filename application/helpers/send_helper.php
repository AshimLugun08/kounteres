<?php
//include_once("firebase_helper.php");
//firebase code
define('FIREBASE_API_KEY', 'AAAAo8Mdvq8:APA91bE8fZlFbnIC5I5Tx0gjNlT83TBj1f_7JgfK-_Y_71OfhVWs8N3Xo5R_wyoUgbQVGRaB6sGtDfdw2bLRgl_2pyTWG-B7RqlUi0yfI_gAYX7mzs4vSPNSomC3D_9ebMBeVcmg-6UM');

/**
 * @author Ravi Tamada
 * @link URL Tutorial link
 */
class Firebase {
 
    // sending push message to single user by firebase reg id
    public function send($to, $message) {
        $fields = array(
            'to' => $to,
            'data' => $message,
        );
      
        return $this->sendPushNotification($fields);
    }
 
    // Sending message to a topic by topic name
    public function sendToTopic($to, $message) {
       
		$fields = array(
            'to' => '/topics/' . $to,
            'data' => $message,
			'priority' => 'high',
			'notification' => $message['data']['notification']
		);

        return $this->sendPushNotification($fields);
    }
 
    // sending push message to multiple users by firebase registration ids
    public function sendMultiple($registration_ids, $message) {
        
        $fields = array(
            'registration_ids' => array($registration_ids),
            'data' => $message,
			'priority' => 'high',
			'notification' => $message['data']['notification']
        );
        
        json_encode($fields);
        return $this->sendPushNotification($fields);
    }
 
    // function makes curl request to firebase servers
    private function sendPushNotification($fields) {
        
        // Set POST variables
        $url = 'https://fcm.googleapis.com/fcm/send';
 
        $headers = array(
            'Authorization: key=' . FIREBASE_API_KEY,
            'Content-Type: application/json'
        );
       
        // Open connection
        $ch = curl_init();
 
        // Set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
 
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
 
        // Disabling SSL Certificate support temporarly
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
 
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        
        // Execute post
        $check= curl_exec($ch);
      
        if (curl_error($ch)) {
           
            die('Curl failed: ' . curl_error($ch));
            $result['id'] = $check;
            $result['status']=false;

        }else{
            
            $result['id'] = $check;
            $result['status']=True;
           
        }
 		 //print_r($result);
        // Close connection
        curl_close($ch);
 
        return $result;
    }
}
//end code
// Generate regid from Device
// Title of Notification
// Notification Message
function sendtosingle($regid,$title,$message,$action=null){ 
   
	$payload = $res= array();
	$payload['team'] = 'India';
	$payload['score'] = '5.6';
   	$res['data']['title'] = $title; 
	$res['data']['is_background'] = false;
	$res['data']['message'] = $message; 
	$res['data']['image'] = ""; //If Image
	$res['data']['notification'] = array("title"=>$title,"body"=>$message,"click_action"=>$action);
	$res['data']['payload'] = $payload;
	$res['data']['timestamp'] = date('Y-m-d H:i:s');
    // $res['data']['click_action']=
	
	$fbobj=new Firebase();
	$regids=$regid;
	//echo $regids;die;
	$response = $fbobj->sendMultiple($regids, $res);

	return $response['status'];
	
}
// Generate Topic in Firebase
// Title of Notification
// Notification Message
function sendtoall($topic,$title,$message){  
	$payload = $res= array();
	$payload['team'] = 'India';
	$payload['score'] = '5.6';
   	$res['data']['title'] = $title; 
	$res['data']['is_background'] = false;
	$res['data']['message'] = $message; 
	$res['data']['image'] = ""; //If Image
	$res['data']['notification'] = array("title"=>$title,"body"=>$message);
	$res['data']['payload'] = $payload;
	$res['data']['timestamp'] = date('Y-m-d H:i:s');
	
	$fbobj=new Firebase();
	$response = $fbobj->sendToTopic($topic, $res);
   
	return $response['status'];
   

 }
//  $regid="AAAAY7Ro0PM:APA91bFTroTiczoSXxhQdsGZlymYZr6tkqUsHPWwj8vFnRYazkRNl4sAxvDccagBFHFyohxzaASPv_stfoYvdGsdOV-MP36D9NKNQSiX288uiGpOQCwl4MpRxmUTTMv3YXDNRWmyfklP";
// $title="Test";
// $message="success";

// sendtoall('general',$title,$message);
?>