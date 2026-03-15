<?php 

    function IPtoLocation($ip){ 
        $apiURL = 'http://ip-api.com/json/'.$ip; 
        // Make HTTP GET request using cURL 
        $ch = curl_init($apiURL); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
        $apiResponse = curl_exec($ch); 
        if($apiResponse === FALSE) { 
            $msg = curl_error($ch); 
            curl_close($ch); 
            return false; 
        } 
        curl_close($ch); 
        // Retrieve IP data from API response 
        $ipData = json_decode($apiResponse, true); 
        // Return geolocation data 
        return !empty($ipData)?$ipData:false; 
    }

?>