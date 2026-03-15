<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Offlinevendor extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // This allows us to use $this->db and $this->Manage_model
        $this->load->model('Manage_model');
    }

    // This loads the page and the table data
    public function index() {
        $data['title'] = 'Offline Vendor Booking';
        
        // Fetch data from the new table you created
        $data['all_bookings'] = $this->db->get('sm_offline_bookings')->result_array();
        
        $this->template->load('adminpanel', 'offline_vendor_view', $data);
    }

    // This handles the "Save" button click via AJAX
    public function save_offline_booking() {
        $data = [
            'customer_name' => $this->input->post('customer_name'),
            'booking_date'  => $this->input->post('booking_date'),
            'lawn_name'     => $this->input->post('lawn_name'),
            'start_time'    => $this->input->post('start_time'),
            'end_time'      => $this->input->post('end_time'),
            'status'        => 'Pending',
            'created_at'    => date('Y-m-d H:i:s')
        ];

        $insert = $this->db->insert('sm_offline_bookings', $data);

        if ($insert) {
            echo json_encode(['status' => true, 'message' => 'Offline booking saved!']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to save to database.']);
        }
    }
}