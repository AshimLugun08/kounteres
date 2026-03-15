<?php
class Inv_model extends CI_model
{

	public function selectbyquery($table, $where)
	{
		$query = $this->db->get_where($table, $where);
		//echo $this->db->last_query();//die;
		$run = $query->result_array();
		return $run;
	}
	public function selectbyquery1($table, $where)
	{
		$query = $this->db->get_where($table, $where);
		$run = $query->row_array();
		//echo $this->db->last_query();
		return $run;
	}

	public function getdata($table)
	{
		$this->db->select('*');
		$query = $this->db->get($table);

		$run = $query->result_array();

		return $run;
	}
	public function getdatagst($table)
	{
		$this->db->select('*');
		$this->db->where(array('status'=>1));
		$query = $this->db->get($table);

		$run = $query->result_array();

		return $run;
	}
	public function getdata1(){

		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$this->db->select('t1.*,t2.product_name , t2.pcode');
		$this->db->from('sm_product_detail as t1');
		$this->db->join('sm_product as t2','t1.prod_id=t2.id');
		$this->db->where(array('t1.shop_id'=>$shop_id,'t1.status'=>'1'));
		$query = $this->db->get();
		//echo $this->db->last_query();die;
		$run = $query->result_array();
		return $run;

	}
	public function getalldata($table='',$where=array(),$all=true)
	{
		$query = $this->db->get_where($table,$where);
		
		if($query){
			if($all){
				$arr= $query->result_array();
			}else{
				$arr= $query->row_array();
			}
	
		return $arr;
		}else{
			return $this->db->error();
		}
	}

	

	public function insertbyarray($table, $data)
	{
		$run = $this->db->insert($table, $data);
		if ($run) {
			return true;
		}
	}
	
	public function inserttemp($data)
	{

		unset($data['date'],$data['invoice'],$data['time'],$data['supplier_id'],$data['cheque_no'],$data['transaction_no'],$data['mobile'],$data['transport'],$data['payment_mode'],$data['paid'],$data['dues'],$data['gross_amt'],$data['round'],$data['total']);
		$userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$data['shop_id'] = $shopdetails['id'];
		$data['role'] = $this->session->userdata('role');

		$qty = $data['qty']*$data['uqty'];
		$data['qty']=$qty;
		$data['disc_amt']=$data['rate']*$data['disc']/100;
		$full_cost = $qty * ($data['rate']-$data['disc_amt']);
		if($data['tax']=="include"){
			$gst=$data['gst']*100;
			$data['gstvalue']=$full_cost-($full_cost*(100/(100+$gst)));
			$data['taxable']=$full_cost-$data['gstvalue'];
			$data['amount']=$data['taxable']+$data['gstvalue'];


		}else{
			$data['gstvalue']=$full_cost*$data['gst'];
			$data['taxable']=$full_cost;
			$data['amount']=$data['taxable']+$data['gstvalue'];
		}
		//echo PRE;print_r($data);die;
		$where = "(`product_id` ='$data[product_id]' AND `rate` = '$data[rate]') AND (`gst` = '$data[gst]' AND `attr_value`='$data[attr_value]')";
		$where2 = array('t1.role' => $data['role'],'t1.shop_id'=>$data['shop_id']);
		$query = $this->db->get_where('inventory_purchasetemp', $where);
		//echo $this->db->last_query();die;
		if ($query->num_rows() == 0) {
			$status = $this->db->insert('inventory_purchasetemp', $data);
			if ($status === true) {
				return $this->gettemp($where2);
				
			} else {
				return $this->db->error();
			}
		}else{
			$sql = "update `sm_inventory_purchasetemp` set `qty` = `qty` + '$qty', `gstvalue` = `gstvalue` + '$data[gstvalue]' , `taxable` = `taxable` +'$data[taxable]' , `amount`= `amount` + '$data[amount]' where $where ";
			$update = $this->db->query($sql);
			if ($update === true) {
				return $this->gettemp($where2);
			} else {
				return $this->db->error();
			}
		}
	}

	public function gettemp($where = array())
	{	
		$this->db->select('t1.*,t2.product_name');
		$this->db->from('sm_inventory_purchasetemp as t1');
		$this->db->join('sm_product as t2', 't1.product_id = t2.id');
		//$this->db->join('sm_attribute as t3', 't1.attr_id = t3.id');
		$this->db->where($where);
		$query = $this->db->get();	
		if($query){	
			return $query->result_array();
		}else{
			return $this->db->error();
		}
	
	}
	public function deletetemp($data)
	{
		$role = $this->session->userdata('role');
		$insert = $this->db->delete('gd_inventory_purchasetemp', $data);
		if ($insert) {
			$where2 = array('t1.role' => $role);
			return $this->gettemp($where2);
		} else {
			return $this->db->error();
		}
	}
	public function get_purchase_info($where=array())
	{
		$this->db->select('t1.*,t2.name as supplier,t2.shop_name as shop');
		$this->db->from('sm_inventory_purchase as t1', 'left');
		$this->db->join('sm_inventory_supplier as t2', 't1.supplier_id=t2.id');
		$this->db->where($where);
		$run = $this->db->get();
		//echo $this->db->last_query();
		$result = $run->result_array();
		return $result;
	}

	public function get_purchase_product($where)
	{
		$this->db->select('t1.*,t2.product_name as product');
		$this->db->from('sm_inventory_purchaseproducts as t1');
		$this->db->join('sm_product as t2', 't1.product_id=t2.id');
		$this->db->where($where);
		$run = $this->db->get();
		$result = $run->result_array();
		return $result;
	}

	public function varients($where)
	{
		$this->db->select('t1.*,t2.id as t2id');
		$this->db->from('gd_variant as t1');
		$this->db->join('gd_product_variant as t2', 't1.id=t2.variant_id');
		$this->db->where($where);
		$run = $this->db->get();
		//echo $this->db->last_query();
		$result = $run->result_array();
		return $result;
	}
	public function update($table, $data, $where)
	{

		
		$this->db->set($data);
		$this->db->where($where);
		$run = $this->db->update($table);
		// echo $this->db->last_query();die;
		if ($run) {
			return true;
		}else{
			return false;
		}
	}

	public function get_stock($table, $group)
	{
		$this->db->select('*');
		$this->db->from($table);
		$this->db->group_by($group);
		$query = $this->db->get();
		$run = $query->result_array();
	}

	public function getinvoice($where)
	{
		$this->db->select('t1.*,t2.name as supplier,t2.id as supplier_id');
		$this->db->from('gd_inventory_purchase as t1');
		$this->db->join('gd_inventory_supplier as t2', 't1.supplier_id=t2.id');
		$this->db->where($where);
		$run = $this->db->get();
		$result = $run->row_array();
		return $result;
	}
	public function distinct($table, $select,$where=array())
	{
		$this->db->select($select);
		$this->db->distinct();
		$this->db->from($table);
		//$this->db->group_by(p);
		if(!empty($where)){
			$this->db->where($where);
		}
		$this->db->order_by('id','desc');
		$run = $this->db->get();
		//echo $this->db->last_query();die;
		$result = $run->result_array();
		return $result;
	}
	public function StockDetail($where,$type="all"){
		$this->db->select('t1.*,t2.product_name, t3.name as shopname');
		$this->db->from('sm_stock_detail as t1');
		$this->db->join('sm_product as t2', 't1.pid=t2.id');
		$this->db->join('sm_shopdetail as t3', 't1.shop_id=t3.id');
		$this->db->where($where);
		$this->db->order_by('id','desc');
		$this->db->group_by('t1.id');
		$run = $this->db->get();
		// echo $this->db->last_query();die;
		if($run){
			if($type=="all"){
				$result = $run->result_array();	
			}
			elseif($type=="single"){
				$result = $run->row_array();
				
			}
		}else{
			$result = $this->db->error();
		}
		// return json_encode($result);
		 return $result;

	}
	
}
