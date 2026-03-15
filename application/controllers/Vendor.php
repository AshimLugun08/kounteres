<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->database();
    }

    /* Vendor Login Page */

    public function login()
    {
        $data['title'] = "Vendor Login | Kaunterss";

        $this->load->view('website/vendor/vendor_login', $data);
    }

    /* Login Check */

    public function login_check()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $vendor = $this->db
            ->where('email', $email)
            ->get('sm_vendors')
            ->row();

        if ($vendor) {

            if (password_verify($password, $vendor->password)) {

                if ($vendor->status == 0) {

                    $this->session->set_flashdata(
                        'error',
                        'Account waiting for admin approval'
                    );

                    redirect('vendor/login');
                }

                $this->session->set_userdata([
                    'vendor_id' => $vendor->id,
                    'vendor_name' => $vendor->business_name
                ]);

                redirect('vendor/dashboard');
            } else {

                $this->session->set_flashdata('error', 'Invalid Password');
                redirect('vendor/login');
            }
        } else {

            $this->session->set_flashdata('error', 'Vendor not found');
            redirect('vendor/login');
        }
    }

     public function save_vendor()
    {

        $data = array(

            'business_name' => $this->input->post('business_name'),
            'owner_name'    => $this->input->post('owner_name'),
            'email'         => $this->input->post('email'),
            'phone'         => $this->input->post('phone'),
            'password'      => md5($this->input->post('password')),
            'status'        => 1,
            'created_at'    => date('Y-m-d H:i:s')

        );

        $this->db->insert('sm_vendors', $data);

        $this->session->set_flashdata('success','Vendor Registered Successfully');

        redirect('vendor/login');

    }


    /* Vendor Dashboard */

    public function dashboard()
    {
        $vendor_id = $this->session->userdata('vendor_id');

        if (!$vendor_id) {
            redirect('vendor/login');
        }

        $data['enquiries'] = $this->db
            ->where('vendor_id', $vendor_id)
            ->get('sm_enquiry')
            ->result();

        $this->load->view('website/vendor/dashboard', $data);
    }

    /* Vendor Logout */

    public function logout()
    {
        $this->session->unset_userdata('vendor_id');
        $this->session->unset_userdata('vendor_name');

        redirect('vendor/login');
    }
}
