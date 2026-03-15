<?php
class Staff_model extends CI_Model
{

	public function staff_details($where=array())
	{
		$this->db->select('t1.*,t2.name as desg');
		$this->db->from('staff as t1');
		$this->db->join('designation as t2', 't1.desg_id=t2.id', 'left');
		$this->db->where($where);
		$run = $this->db->get();	
		$result = $run->result_array();
		
		return $result;
	}
	public function delete_staffstatus($postdata)
    {
        $table_name = 'staff';
        $id = $postdata['id'];

        $update_status = $this->db->update("$table_name", array('status' => 0), array('id' => $id));
        
        if ($update_status) {
            return true;
        } else {
            return false;
        }
    }
     public function delete_staff($id)
    {
        $shopstatus = $this->db->update('staff', array('status' => 0), array('id' => $id));   
            if ($shopstatus) {
                return true;
            } else {
                return false;
            }
    }
     public function unblock_staff($id)
    {
        $shopstatus = $this->db->update('staff', array('status' => 1), array('id' => $id));   
            if ($shopstatus) {
                return true;
            } else {
                return false;
            }
    }

}
