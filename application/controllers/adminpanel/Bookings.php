<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bookings extends CI_Controller {

    public function index() {
        $data['title'] = "Venue Bookings Calendar";
        
        // Fetch all venues for the top tabs
        $data['venues'] = $this->db->get('tbl_venues')->result_array();
        
        // Fetch bookings to display as calendar events
        $bookings = $this->db->get('tbl_bookings')->result_array();
        $events = [];
        foreach($bookings as $row) {
            $events[] = [
                'title' => $row['booking_title'],
                'start' => $row['booking_date'],
                'backgroundColor' => '#f39c12', // Orange theme
                'borderColor' => '#f39c12'
            ];
        }
        $data['events'] = json_encode($events);

        // Load Admin Views
        $this->load->view('admin/includes/header', $data);
        $this->load->view('admin/bookings/calendar', $data);
        $this->load->view('admin/includes/footer');
    }

    
}