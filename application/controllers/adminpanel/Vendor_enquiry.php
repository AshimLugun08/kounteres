<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor_enquiry extends CI_Controller
{

    public function index()
    {

        $data['enquiries'] = $this->db->order_by('id', 'DESC')
            ->get('sm_vendor_enquiry')
            ->result();

        $this->load->view('adminpanel/vendor_enquiry', $data);
    }


    public function delete($id)
    {

        $this->db->where('id', $id);
        $this->db->delete('sm_vendor_enquiry');

        redirect('adminpanel/vendor_enquiry');
    }
}
