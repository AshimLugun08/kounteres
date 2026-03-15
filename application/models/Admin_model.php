<?php

class Admin_model extends CI_Model
{

    public function get_vendors()
    {
        return $this->db->get('sm_vendors')->result_array();
    }

    public function approve_vendor($id)
    {
        $this->db->where('id', $id);
        $this->db->update('sm_vendors', ['status' => 1]);
    }

    public function delete_vendor($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('sm_vendors');
    }
}
