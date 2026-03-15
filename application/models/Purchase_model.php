<?php
class Purchase_model extends CI_model{

    function __construct()
    {
        parent::__construct();
        $this->db->db_debug = false;
    }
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
    public function insertordertemp($data){

        unset($data['date'],$data['time'],$data['mobile'],$data['invoice'],$data['gsttype'],$data['supplier_id'],$data['payment_mode'],$data['paid'],$data['dues'],$data['transport'],$data['gross_amt'],$data['round'],$data['total'],$data['bank_id'],$data['ifsc'],$data['txn_id'],$data['image'],$data['acc_no']);
        
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$data['shop_id'] = $shopdetails['id'];
		$data['role'] = $this->session->userdata('role');
        //echo PRE;print_r($data);die;
		$qty = $data['qty'];
		
		//$data['disc_amt']=$data['rate']*$data['disc']/100;
		$full_cost = $qty * $data['rate'];
		if($data['tax']=="include"){
			$gst=$data['gstrate']*100;
			$data['gstvalue']=$full_cost-($full_cost*(100/(100+$gst)));
			$data['taxable']=$full_cost-$data['gstvalue'];
			$data['amount']=$data['taxable']+$data['gstvalue'];
		}else{
			$data['gstvalue']=$full_cost*$data['gstrate'];
			$data['taxable']=$full_cost;
			$data['amount']=$data['taxable']+$data['gstvalue'];
		}

		$where = "(`product_id` ='$data[product_id]' AND `rate` = '$data[rate]') AND (`gstrate` = $data[gstrate] AND `attr_value`='$data[attr_value]')";
		$where2 = array('t1.role' => $data['role'],'t1.shop_id'=>$data['shop_id']);
		$query = $this->db->get_where('sm_purchaseorder_temp', $where);
		
		if ($query->num_rows() == 0){
			$status = $this->db->insert('sm_purchaseorder_temp', $data);
        
           
			if ($status === true) {
				return $this->getordertemp($where2);		
			} else {
				return $this->db->error();
			}
		}else{
			$sql = "update `sm_purchaseorder_temp` set `qty` = `qty` + '$qty', `gstvalue` = `gstvalue` + '$data[gstvalue]' , `taxable` = `taxable` +'$data[taxable]' , `amount`= `amount` + '$data[amount]' where $where ";
			$update = $this->db->query($sql);
			if ($update === true) {
				return $this->getordertemp($where2);
			} else {
				return $this->db->error();
			}
		}
    }
    public function getordertemp($where = array())
	{	
		$this->db->select('t1.*,t2.product_name');
		$this->db->from('sm_purchaseorder_temp as t1');
		$this->db->join('sm_product as t2', 't1.product_id = t2.id');
		$this->db->where($where);
		$query = $this->db->get();
        //echo $this->db->last_query();die;		
		$array = $query->result_array();
		return $array;
	}
    public function insertenquirytemp($data){
        $inserttemp=array('product_id'=>$data['product_id'],'pcode'=>$data['pcode'],'attr_value'=>$data['attr_value'],'qty'=>$data['qty'],'remark'=>$data['remark'],'role'=>$data['role'],'shop_id'=>$data['shop_id']);
        $query=$this->db->insert('enquirytemp',$inserttemp);
        if($query){
            $where = array('t1.role' => $data['role'],'t1.shop_id'=>$data['shop_id']);
            return $this->getenquirytemp($where);
        }else{
            return $this->db->error();
        }
    }
    public function getenquirytemp($where = array())
	{	
		$this->db->select('t1.*,t2.product_name');
		$this->db->from('sm_enquirytemp as t1');
		$this->db->join('sm_product as t2', 't1.product_id = t2.id');
		$this->db->where($where);
		$query = $this->db->get();		
		$array = $query->result_array();
		return $array;
	}
    public function get_enquirylist($where,$type='all'){
        $this->db->select('t1.*,t2.name as supplier,t3.name as shopname,t3.state_id as shop_state,t3.district_id as shop_district');
		$this->db->from('sm_purchaseenquiry as t1');
		$this->db->join('sm_inventory_supplier as t2', 't1.supplier_id = t2.id');
        $this->db->join('sm_shopdetail as t3', 't1.shop_id = t3.id');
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
    public function get_enquiryproduct($where,$type='all'){
        $this->db->select('t1.*,t2.cat_id,t2.subcat_id,t2.lowcat_id,t2.brand_id,t2.gst_rate,t2.product_name,t3.attr_stock_qty as available_qty,t3.attr_value,t3.attr_price as mrp,t3.bv,t3.base_price,t4.name as catname,t5.name as subcatname,t6.name as lowcatname,t7.name as brand');
		$this->db->from('sm_enquirydetail as t1');
		$this->db->join('sm_product as t2', 't1.product_id = t2.id');
        $this->db->join('sm_product_detail as t3', 't1.product_id = t3.prod_id AND t1.attr_value=t3.attr_value AND t3.status=1');
        $this->db->join('sm_category as t4', 't2.cat_id = t4.id');
        $this->db->join('sm_subcategory as t5', 't2.subcat_id = t5.id');
        $this->db->join('sm_lowcategory as t6', 't2.lowcat_id = t6.id');
        $this->db->join('sm_brand as t7', 't2.brand_id = t7.id');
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
    public function getall_responselist($where,$type='all'){
        $this->db->select('t1.*,t2.p_e_no as enquiry_no, t3.name as shopname,t4.name as supplier_name ,t4.mobile as supplier_mobile');
		$this->db->from('sm_purchaseresponse as t1');
        $this->db->from('sm_purchaseenquiry as t2','t1.enquiry_id=t2.id');
        $this->db->join('sm_shopdetail as t3', 't1.shop_id = t3.id');
        $this->db->join('sm_inventory_supplier as t4', 't1.supplier_id = t4.id');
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
    public function getall_responsedetail($where,$type='all'){
        $this->db->select('t1.*,t2.product_name as product_name');
		$this->db->from('sm_responsedetail as t1');
        $this->db->join('sm_product as t2', 't1.product_id = t2.id');
        //$this->db->from('sm_responsepayment as t2','t1.enquiry_id=t2.id');
		$this->db->where($where);
        $query=$this->db->get();
       // echo $this->db->last_query();die;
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
    public function getall_responsetemp($where,$type='all'){
        $this->db->select('t1.*,t2.product_name as product_name');
		$this->db->from('sm_responsetemp as t1');
        $this->db->join('sm_product as t2', 't1.product_id = t2.id');
		$this->db->where($where);
        $query=$this->db->get();
       // echo $this->db->last_query();die;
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
    public function getall_purchaseorder($where,$type='all'){
        $this->db->select('t1.*,t2.name as supplier_name,t3.name as shopname,t4.bank_id,t4.acc_no,t4.ifsc,t4.txn_id,t4.img_path,t4.remark,t5.name as bankname');
		$this->db->from('sm_purchase_order as t1');
        $this->db->join('sm_inventory_supplier as t2', 't1.supplier_id = t2.id');
        $this->db->join('sm_shopdetail as t3', 't1.shop_id= t3.id');
		$this->db->join('sm_purchaseorder_payment as t4', 't4.po_id=t1.id');
        $this->db->join('sm_banks as t5','t4.bank_id=t5.id');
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
    public function getall_purchaseorderdetail($where,$type='all'){
        $this->db->select('t1.*,t2.product_name as product_name,t2.pcode as pro_code');
		$this->db->from('sm_purchaseorder_detail as t1');
        $this->db->join('sm_product as t2', 't1.product_id= t2.id');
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
    public function getall_stockdetail($where,$type='all'){
        
        $this->db->select('*');
        $this->db->from('stock_detail');
        $this->db->where($where);

        $this->db->order_by("made_on","DESC");
        $query=$this->db->get();
     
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
    // public function getall_productforshop($where,$type='all'){
    //     $this->db->select('t1.avail_status,t1.attr_primary,t2.stock_id,t2.batch_no,t2.mrp,t2.bv,t2.online_price,t2.store_price,t2.base_price,t2.quant,t2.rate,t2.hsn,t2.gstrate,t2.tax,t3.product_name,t3.cat_id,t3.subcat_id,t3.brand_id,t4.name as catname,t5.name as subcatname,t6.name as lowcatname');
	// 	$this->db->from('sm_product_detail as t1');
    //     $this->db->join('sm_stock_detail as t2','t1.prod_id = t2.pid AND t1.attr_value=t2.attr_value','left');
    //     $this->db->join('sm_product as t3','t1.prod_id=t3.id','left');
    //     //$this->db->join('sm_category as t4 t3.cat_id=t4.id');
    //     //$this->db->join('sm_subcategory as t5 t3.subcat_id=t5.id');
    //     //$this->db->join('sm_lowcategory as t6 t3.lowcat_id=t6.id');
    //     //$this->db->join('sm_brand as t7 t3.brand_id=t7.id');  
	// 	$this->db->where($where);
    //     $query=$this->db->get();
    //     //echo PRE;print_r($query);die;
    //     //echo $this->db->last_query();die;
    //     if($query){
    //         if($type=='all'){
    //             return $query->result_array();
    //         }else{
    //             return $query->row_array(); 
    //         }
    //     }else{
    //         return $this->db->error();
    //     }
    // }
}
