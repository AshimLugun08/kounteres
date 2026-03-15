<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Calendar extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Manage_model');
    }

    // public function index()
    // {
    //  $data['venues'] = $this->Manage_model->get_venues();
    //  $venue_id = 0;
    //  $lawn_id  = 0;
    //
    //  $data['bookings'] = $this->Manage_model->get_bookings($venue_id, $lawn_id);
    // $this->load->view('adminpanel/includes/header');
    // $this->template->load('adminpanel/calendar/index', $data);
    // $this->load->view('adminpanel/includes/footer');
    // }

public function index() {
    $data['title'] = "Venue Bookings Calendar";

    // 1. Fetch bookings from your model
    $bookings = $this->Manage_model->get_bookings(); 
    $events = [];

    foreach ($bookings as $row) {
        // Define colors based on status (matching your previous logic)
        $color = "#073f0c"; // Default Blue/Dark Green
        if ($row['booking_status'] == "Confirmed") { $color = "#28a745"; } 
        elseif ($row['booking_status'] == "Cancelled") { $color = "#dc3545"; }

     $events[] = [
        'title'   => $row['customer_name'] . ' - ' . $row['event_type'],
        'start'   => $row['booking_date'],
        'color'   => $color,
        // Use the 'null coalescing operator' ?? to provide a default value if lawn_id is missing
        'lawnId'  => $row['lawn_id'] ?? 0, 
        'allDay'  => true
    ];
    }

    // Convert PHP array to JSON string for JavaScript
    $data['events_json'] = json_encode($events);

    $this->template->load('adminpanel/manage', 'calendar_view', $data);
}
}
