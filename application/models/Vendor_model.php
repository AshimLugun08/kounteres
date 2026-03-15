<?php

class Vendor_model extends CI_Model
{



    public function total_products()
    {
        $this->db->where('vendor_id', $this->session->userdata('vendor_id'));
        return $this->db->count_all_results('sm_products');
    }

    public function total_orders()
    {
        return $this->db->count_all('orders');
    }

    public function get_products()
    {
        $this->db->where('vendor_id', $this->session->userdata('vendor_id'));
        return $this->db->get('sm_products')->result_array();
    }

    public function get_orders()
    {
        return $this->db->get('orders')->result_array();
    }

    public function get_profile()
    {
        $this->db->where('id', $this->session->userdata('vendor_id'));
        return $this->db->get('sm_vendors')->row_array();
    }




    public function login_vendor($email, $password)
    {

        $this->db->where('email', $email);
        $this->db->where('password', $password);

        return $this->db->get('sm_vendors')->row();
    }



    public function login($email, $password)
    {
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $this->db->where('status', 1);

        return $this->db->get('sm_vendors')->row_array();
    }




    public function get_vendors_by_category($id)
    {
        $this->db->where('vendor_type',$id);
        return $this->db->get('sm_vendors')->result();
    }



   

   
}
