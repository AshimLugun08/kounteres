<?php
class Shop_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->db_debug = false;
    }
    public function getall_shopdata($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as district_name');
        $this->db->from('shopdetail as t1');
        $this->db->join('area as t2', "t1.district_id = t2.id");
        $this->db->where($where);
        $query = $this->db->get();
        
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function getall_shopdataactive($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.id as shoplog_id');
        $this->db->from('shopdetail as t1');
        $this->db->join('users as t2','t1.id=t2.row_id','left');
        $this->db->where($where);
        $query = $this->db->get();
        
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }
    public function unblock_getall_shopdata($where = array(), $type = 'all')
    {
        $this->db->select('t1.*,t2.name as district_name');
        $this->db->from('shopdetail as t1');
        $this->db->join('area as t2', "t1.district_id = t2.id");
        $this->db->where($where);
        $query = $this->db->get();
        //echo $this->db->last_query();die;
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    // public function save_shopdetail($postdata)
    // {

    //     $return = array();
    //     $date = date('Y-m-d H:i:s');
    //     $postdata['added_on'] = $date;
    //     $query = $this->db->get_where('shopdetail', array('username' => $postdata['username'], 'password' => $postdata['password'], 'status' => '1'));
    //     if ($query->num_rows() == 0) {
    //         $insertstatus = $this->db->insert('shopdetail', $postdata);
    //         if ($insertstatus) {
    //             $insertid = $this->db->insert_id();
    //             $password = $postdata['password'];
    //             $salt = random_string('alnum', 16);
    //             $date = date('Y-m-d H:i:s');
    //             $enc_password = md5($password . SITE_SALT . $salt);
    //             $userInsertData = array(
    //                 'username' => $postdata['username'], 'mobile' => $postdata['mobile'], 'name' => $postdata['name'], 'email' => $postdata['email'],
    //                 'password' => $enc_password, 'vp' => $password, 'role' => $postdata['role'], 'salt' => $salt, 'refer_table' => 'shopdetail', 'row_id' => $insertid, 'created_on' => $date, 'status' => '1'
    //             );
    //             //echo PRE;print_r($userInsertData);die;
    //             $finalstatus = $this->db->insert('users', $userInsertData);
    //             if ($finalstatus) {
    //                 $return['status'] = true;
    //                 $return['msg'] = 'Shop Added Successfully !!';
    //             } else {
    //                 $return['status'] = false;
    //                 $return['msg'] = 'Not Added as Dashboard User !!';
    //             }
    //         } else {
    //             $return['status'] = false;
    //             $return['msg'] = 'Shop Detail Not Saved !!';
    //         }
    //     } else {
    //         $return['status'] = false;
    //         $return['msg'] = 'Already a username and password combination added !!';
    //     }
    //     return $return;
    // }

    public function delete_shop($id)
    {
        $shopstatus = $this->db->update('shopdetail', array('status' => '0'), array('id' => $id));
        if ($shopstatus) {
            $userstatus = $this->db->update('users', array('status' => '0'), array('refer_table' => 'shopdetail', 'row_id' => $id));
            if ($userstatus) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function unblock_shop($id){
        $shopstatus = $this->db->update('shopdetail', array('status' => '1'), array('id' => $id));
        if ($shopstatus) {
            $userstatus = $this->db->update('users', array('status' => '1'), array('refer_table' => 'shopdetail', 'row_id' => $id));
            if ($userstatus) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public function update_shopdetail($postdata, $editid)
    {
        $return = array();
        $date = date('Y-m-d H:i:s');
        $postdata['added_on'] = $date;
        $query = $this->db->get_where('shopdetail', array('username' => $postdata['username'], 'password' => $postdata['password'], 'status' => '1', 'id !=' => $editid));
        if ($query->num_rows() == 0) {
            $insertstatus = $this->db->update('shopdetail', $postdata, array('id' => $editid));
            if ($insertstatus) {
                $insertid = $editid;
                $password = $postdata['password'];
                $salt = random_string('alnum', 16);
                $date = date('Y-m-d H:i:s');
                $enc_password = md5($password . SITE_SALT . $salt);
                $userInsertData = array(
                    'username' => $postdata['username'], 'mobile' => $postdata['mobile'], 'name' => $postdata['name'], 'email' => $postdata['email'],
                    'password' => $enc_password, 'vp' => $password, 'role' =>  $postdata['role'], 'salt' => $salt, 'refer_table' => 'shopdetail', 'created_on' => $date
                );
                $finalstatus = $this->db->update('users', $userInsertData, array('row_id' => $editid));
                
                if ($finalstatus) {
                    $return['status'] = true;
                    $return['msg'] = 'Shop Updated Successfully !!';
                } else {
                    $return['status'] = false;
                    $return['msg'] = 'Not Updated as Dashboard User !!';
                }
            } else {
                $return['status'] = false;
                $return['msg'] = 'Shop Detail Not Saved !!';
            }
        } else {
            $return['status'] = false;
            $return['msg'] = 'Already a username and password combination added !!';
        }
        return $return;
    }

    public function getall_userdata($where = array(), $type = 'all')
    {
        $this->db->select('*');
        $this->db->from('users');
        $this->db->where($where);
        $query = $this->db->get();
        if ($type == 'all') {
            $return = $query->result_array();
        } else {
            $return = $query->row_array();
        }
        return $return;
    }

    public function getshopdetail($where = array())
    {
        $userdata = $this->db->get_where('users', $where)->row_array();
        
        if (!empty($userdata)) {
            $table_name = $userdata['refer_table'];
            $rowid = $userdata['row_id'];
            $query = $this->db->get_where($table_name, array('id' => $rowid, 'status' => '1'));
            $detail = $query->row_array();
            return $detail;
        } else {
            $detail = array();
            return $detail;
        }
    }
    public function insertdirecttemp($data){
        // echo PRE;print_r($data);die;
        $avl_qty=$data['avl_qty'];
        $checkqty=$this->db->get_where('directorder_temp',array('product_id'=>$data['product_id'],'attr_value'=>$data['attr_value'],'batch_no'=>$data['batch_no'],'shop_id'=>$data['shop_id'],'qty'=>$avl_qty))->num_rows();
        unset($data['avl_qty']);
        $insert_temp=array(
        'product_id'=>$data['product_id'],
        'attr_value'=>$data['attr_value'],
        'mrp'=>$data['mrp'],
        'rate'=>$data['rate'],
        'qty'=>$data['qty'],
        'gstrate'=>$data['gstrate'],
        'tax'=>$data['tax'],
        'batch_no'=>$data['batch_no'],
        'profit'=>$data['profit'],
        'shop_id'=>$data['shop_id'],
        );
		$insert_temp['role'] = $this->session->userdata('role');
		$qty = $insert_temp['qty'];
		$full_cost = $qty * $insert_temp['rate'];
		if($insert_temp['tax']=="include"){
			$gst=$insert_temp['gstrate']*100;
			$insert_temp['gstvalue']=$full_cost-($full_cost*(100/(100+$gst)));
			$insert_temp['taxable']=$full_cost-$insert_temp['gstvalue'];
			$insert_temp['amount']=$insert_temp['taxable']+$insert_temp['gstvalue'];
		}else{
			$insert_temp['gstvalue']=$full_cost*$insert_temp['gstrate'];
			$insert_temp['taxable']=$full_cost;
			$insert_temp['amount']=$insert_temp['taxable']+$insert_temp['gstvalue'];
		}
		$where = "`product_id` ='$insert_temp[product_id]' AND `rate` = '$insert_temp[rate]' AND `attr_value`='$insert_temp[attr_value]' AND `shop_id`='$insert_temp[shop_id]'";
        $where2 = array('t1.role' => $insert_temp['role'],'t1.shop_id'=>$insert_temp['shop_id']);
        if($checkqty==0){
		$query = $this->db->get_where('directorder_temp', $where);
		if ($query->num_rows() == 0){
			$status = $this->db->insert('directorder_temp', $insert_temp);
        
           
			if ($status === true) {
				return $this->getdirecttemp($where2);		
			} else {
				return $this->db->error();
			}
		}else{
			$sql = "update `sm_directorder_temp` set `qty` = `qty` + '$qty', `gstvalue` = `gstvalue` + '$insert_temp[gstvalue]' , `taxable` = `taxable` +'$insert_temp[taxable]' , `amount`= `amount` + '$insert_temp[amount]' where $where ";
			$update = $this->db->query($sql);
			if ($update === true) {
				return $this->getdirecttemp($where2);
			} else {
				return $this->db->error();
			}
		}
    }else{
	    return $this->getdirecttemp($where2);		
    }
    }
    public function getdirecttemp($where = array())
	{	
		$this->db->select('t1.*,t2.product_name,t3.mfd as batch_mfd,t3.expiry as batch_expiry');
		$this->db->from('directorder_temp as t1');
		$this->db->join('product as t2', 't1.product_id = t2.id','left');
		$this->db->join('stock_detail as t3', 't1.batch_no = t3.batch_no AND t1.shop_id = t3.shop_id','left');
		$this->db->where($where);
		$query = $this->db->get();
        //echo $this->db->last_query();die;		
		$array = $query->result_array();
        // echo PRE;print_r($array);die;
		return $array;
	}
    public function getall_directorder($where,$type='all'){
        $this->db->select('t1.*,t2.name as shopname,t2.mobile as shop_mobile,t2.email as shop_email,t2.gst_no as shop_gst,t2.shop_address,t2.pincode as shop_pincode,t3.payment_method,t3.payment_status,t4.name as shop_state,t5.name as shop_district');
		$this->db->from('directorder as t1');
        $this->db->join('shopdetail as t2', 't1.shop_id= t2.id');
		$this->db->join('directorder_payment as t3', 't3.direct_id=t1.id');
		$this->db->join('area as t4', 't2.state_id=t4.id');
		$this->db->join('area as t5', 't2.district_id=t5.id');
		$this->db->where($where);
        $query=$this->db->get();
        //echo $this->db->last_query();
        if($query){
            if($type=='all'){
                return $query->result_array();
            }else{
                return $query->row_array(); 
            }
        }else{
            return $this->db->error();
        }
    }
    public function getall_directorderdetail($where,$type='all'){
        $this->db->select('t1.*,t2.product_name as product_name,t2.pcode as pro_code,t3.shop_id,t3.date,t3.time');
		$this->db->from('directorder_detail as t1');
        $this->db->join('product as t2', 't1.product_id= t2.id');
        $this->db->join('directorder as t3', 't1.direct_id= t3.id');
		$this->db->where($where);
        $query=$this->db->get();
        //echo $this->db->last_query();die;
        if($query){
            if($type=='all'){
                return $query->result_array();
            }else{
                return $query->row_array(); 
            }
        }else{
            return $this->db->error();
        }
    }
}
?>