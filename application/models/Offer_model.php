<?php
class Offer_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->db_debug = false;
    }

    public function getall_offersdata($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.type as dis_type');
        $this->db->from('offers as t1');
        $this->db->join('discount_type as t2', "t1.discount_type = t2.id");
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
         }else{
            $return = $query->row_array();
        }
        return $return;
    }
   
    public function getall_discount_typedata($table, $where = array(), $type = 'all') {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
  
    public function save_data($table,$data){
       $result = $this->db->insert($table, $data);
       if($result){
        return true;
       }else{
        return false;
       }
    }

     public function getofferdata($where = array(), $type = 'all'){
          $this->db->select('t1.*,t2.type as dis_type');
          $this->db->from('offers as t1');
          $this->db->join('discount_type as t2', "t1.discount_type = t2.id");
          $this->db->where($where);
          $query = $this->db->get();
          $return = $query->row_array();
        return $return;
     } 

    public function Update_Data($table,$data,$where=array()){
        $query=$this->db->update($table,$data,$where);
        if($query){
            $return['status']=true;
            $return['msg']="Update Successfully !!";
        }else{
            $return['status']=false;
            $error=$this->db->error();
            $return['msg']="code : ".$error['code']."\n Message : ".$error['message'];
        }
        return $return;   
    }

    public function check_data($table,$where){
       $query=$this->db->get_where($table,$where);
       $num = $query->num_rows();
       return $num;
    }

}
?>