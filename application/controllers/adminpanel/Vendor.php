<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Redirect if vendor is not logged in
        if (!$this->session->userdata('vendor_id')) {
            redirect('website/vendorlogin');
        }
    }

    public function dashboard()
    {
        $vendor_id = $this->session->userdata('vendor_id');
        $data['title'] = "Vendor Dashboard | Kaunters";

        // Fetch vendor profile details
        $data['profile'] = $this->db->get_where('sm_vendors', ['id' => $vendor_id])->row();

        // Fetch enquiries sent specifically to this vendor
        $data['enquiries'] = $this->db->get_where('sm_enquiries', ['vendor_id' => $vendor_id])->result_array();

        $this->load->view('vendor/includes/header', $data);
        $this->load->view('vendor/dashboard', $data);
        $this->load->view('vendor/includes/footer');
    }

    public function approve_vendor($id)
    {

        $this->db->where('id', $id);

        $this->db->update('sm_vendors', [
            'status' => 1
        ]);

        redirect('adminpanel/manage/vendors');
    }
}
