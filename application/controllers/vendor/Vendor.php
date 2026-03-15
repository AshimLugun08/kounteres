<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Vendor_model');
    }

    public function login()
    {
        $this->load->view('vendor/login');
    }

    public function auth()
    {
        $email = $this->input->post('email');
        $password = md5($this->input->post('password'));

        $user = $this->Vendor_model->login($email, $password);

        if ($user) {
            $this->session->set_userdata('vendor_id', $user['id']);
            redirect('vendor/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid login');
            redirect('vendor/login');
        }
    }

    public function dashboard()
    {
        $this->check_login();

        $data['products'] = $this->Vendor_model->total_products();
        $data['orders'] = $this->Vendor_model->total_orders();

        $this->load->view('vendor/dashboard', $data);
    }

    public function products()
    {
        $this->check_login();

        $data['products'] = $this->Vendor_model->get_products();

        $this->load->view('vendor/products', $data);
    }

    public function orders()
    {
        $this->check_login();

        $data['orders'] = $this->Vendor_model->get_orders();

        $this->load->view('vendor/orders', $data);
    }

    public function profile()
    {
        $this->check_login();

        $data['vendor'] = $this->Vendor_model->get_profile();

        $this->load->view('vendor/profile', $data);
    }

    public function logout()
    {
        $this->session->unset_userdata('vendor_id');
        redirect('vendor/login');
    }

    private function check_login()
    {
        if (!$this->session->userdata('vendor_id')) {
            redirect('vendor/login');
        }
    }
}
