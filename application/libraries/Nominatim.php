<?php

// application/libraries/Nominatim.php

class Nominatim {
    private $base_url2 = "https://nominatim.openstreetmap.org/";

    public function __construct() {
        // Optionally, load any needed helpers or libraries
        $this->CI =& get_instance();  // Access CodeIgniter's instance
    }

    // Function to make a geocoding request to Nominatim API
    public function geocode($address) {
        // Prepare URL for geocoding
        $url = $this->base_url2 . "search?q=" . urlencode($address) . "&format=json&addressdetails=1&limit=1";

        // cURL request
        $response = $this->_makeRequest($url);
        return $response;
    }

    // Function to make a reverse geocoding request (lat/lon to address)
    public function reverseGeocode($latitude, $longitude) {
        // Prepare URL for reverse geocoding
        $url = $this->base_url2 . "reverse?lat={$latitude}&lon={$longitude}&format=json&addressdetails=1";
        print_r($url); die;
        // cURL request
        $response = $this->_makeRequest($url);
        return $response;
    }

    // Private function to handle the cURL requests
    private function _makeRequest($url) {
        // Initialize cURL session
        $ch = curl_init($url);
        
        // Set the cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);  // Timeout after 10 seconds

        // Execute the cURL request and get the response
        $response = curl_exec($ch);

        // Handle any errors
        if(curl_errno($ch)) {
            // Handle the error here if necessary
            log_message('error', 'Nominatim cURL error: ' . curl_error($ch));
            curl_close($ch);
            return false;
        }

        // Close the cURL session
        curl_close($ch);

        // Decode the JSON response and return it
        return json_decode($response, true);
    }
}
