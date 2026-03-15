<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Geocode_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Method to get address from latitude and longitude using Nominatim API (OpenStreetMap)
    public function get_address_from_coordinates($latitude, $longitude) {
        // Nominatim API URL for reverse geocoding (no API key needed)
        $url = "https://nominatim.openstreetmap.org/reverse?lat={$latitude}&lon={$longitude}&format=json";

        // Use cURL to send the request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $response = curl_exec($ch);
        curl_close($ch);

        // Decode the JSON response
        $data = json_decode($response);

        // Check if the API request was successful
        if (isset($data->address)) {
            // Return the formatted address
            $address = isset($data->address->road) ? $data->address->road : 'Address not found';
            return $address;
        } else {
            // If no address found, return an error message
            return 'Address not found';
        }
    }
}
