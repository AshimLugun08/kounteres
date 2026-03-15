<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends CI_Controller
{

    public function index()
    {
        $data['title'] = "Manage Products | Kaunters";

        // Fetch products from table
        $data['booked_list'] = $this->db->get('sm_productss')->result_array();

        // Load view
        $this->load->view('admin/manage/booked_demos', $data);
    }


    // Fetch Product Data for Edit/View
    public function ajax_edit_product()
    {
        $id = $this->input->post('id');

        $product = $this->db
            ->get_where('sm_productss', ['id' => $id])
            ->row_array();

        echo json_encode($product);
    }


    // Delete Product
    public function ajax_delete_product()
    {
        $id = $this->input->post('id');

        if ($id) {

            $this->db->where('id', $id);
            $this->db->delete('sm_productss');

            echo json_encode([
                'status' => 'success'
            ]);
        }
    }
}
