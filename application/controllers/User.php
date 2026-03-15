<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    // User Dashboard
    public function dashboard()
    {

        // Check login
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        // Check role (3 = user/customer)
        if ($this->session->userdata('role') != 3) {
            redirect('login');
        }

        $data['title'] = "User Dashboard";

        $this->load->view('user/dashboard', $data);
    }
}
