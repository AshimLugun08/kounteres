<?php defined('BASEPATH') or exit('No direct script access allowed');

class Stock extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function addstock()
	{
		$data['title'] = "Add Stock";
		$userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
		$data['gst'] = $this->Inv_model->getdata('sm_inventory_gst');
		$data['product'] = $this->Inv_model->getalldata('product' , array('shop_id'=>$data['shop_id'],'status'=>'1'));
		//echo PRE;print_r($data);die;
		$this->template->load('adminpanel/stock/', 'add_stock', $data);
	}

	public function stockquantity()
	{
		$pid = $this->input->post('pid');
		$attr_value = $this->input->post('attr_value');
		$shop_id = $this->input->post('shop_id');
		$stock = $this->Stock_model->getstock_sum("`pid`='$pid' AND `attr_value`='$attr_value' AND `shop_id`='$shop_id'");
		echo $stock;
	}
	public function get_unit()
	{
		$pid = $this->input->post('pid');
		$variant_id = $this->input->post('variant_id');
		$data =$this->Inv_model->selectbyquery1("gd_producty_variant", "`product_id`='$pid' And `variant_id`='$variant_id'");
		echo json_encode($data);
	}
	public function get_hsn(){
		$pid = $this->input->post('pid');
		$shop_id = $this->input->post('shop_id');
		$product = $this->Inv_model->getalldata('product' , array('shop_id'=>$shop_id,'id'=>$pid));
		$data=$product[0];
		echo json_encode($data);

	}
	public function stock_out()
	{
		$data['title'] = "Stock Adjust";
		$data['product'] = $this->Inv_model->getdata1();
		$data['uoms'] = $this->Inv_model->getdata('gd_uoms');
		$this->template->load('adminpanel/stock/', 'stockout', $data);
	}
	public function get_batch(){
		// $pid=$this->input->post('pid');
		// $attr_value=$this->input->post('attr_value');
		// $shop_id=$this->input->post('shop_id');

		// $stock_detail=$this->Inv_model->getalldata('stock_detail',array('pid'=>$pid,'attr_value'=>$attr_value,'shop_id'=>$shop_id,'status'=>'1'));
		// $batch[]=array();
		// $batch='<option value="">-- Select Batch --</option>';
		// foreach($stock_detail as $detail){
		// 	$batch.='<option value="'.$detail['id'].'">'.$detail['batch_no'].'</option>';
		// }
		// $batch.='<option value="new_batch">New Batch</option>';
		// echo json_encode($batch);
		$pid=$this->input->post('pid');
		$attr_value=$this->input->post('attr_value');
		// $batch_no=$this->input->post('batch_no');
		$batch_no="new_batch";
		$shop_id=$this->input->post('shop_id');
		if($batch_no=="new_batch"){
			$prod_detail=$this->Master_model->getall_product_detail(array('prod_id'=>$pid,'attr_value'=>$attr_value,'shop_id'=>$shop_id,'status'=>'1'),'single');
			$batch_detail=array('rv'=>$prod_detail['attr_rv'],'profit'=>$prod_detail['attr_profit'],'pv'=>$prod_detail['attr_pv'],'mrp'=>$prod_detail['attr_price'],'online_price'=>$prod_detail['attr_offerprice'],'member_price'=>$prod_detail['attr_offerprice'],'quant'=>$prod_detail['attr_stock_qty'],'disc'=>$prod_detail['attr_discount'],'rate'=>$prod_detail['attr_price']);
		}else{
			$batch_detail=$this->Inv_model->getalldata('stock_detail',array('id'=>$batch_no,'shop_id'=>$shop_id,'status'=>'1'),false);
		}
		echo json_encode($batch_detail);

	}
	public function batch_data(){
		$pid=$this->input->post('pid');
		$attr_value=$this->input->post('attr_value');
		$batch_no=$this->input->post('batch_no');
		$shop_id=$this->input->post('shop_id');
		if($batch_no=="new_batch"){
			$prod_detail=$this->Master_model->getall_product_detail(array('prod_id'=>$pid,'attr_value'=>$attr_value,'shop_id'=>$shop_id,'status'=>'1'),'single');
			$batch_detail=array('rv'=>$prod_detail['attr_rv'],'profit'=>$prod_detail['attr_profit'],'pv'=>$prod_detail['attr_pv'],'mrp'=>$prod_detail['attr_price'],'online_price'=>$prod_detail['attr_offerprice'],'member_price'=>$prod_detail['attr_offerprice'],'quant'=>$prod_detail['attr_stock_qty'],'disc'=>$prod_detail['attr_discount'],'rate'=>$prod_detail['attr_price']);
		}else{
			$batch_detail=$this->Inv_model->getalldata('stock_detail',array('id'=>$batch_no,'shop_id'=>$shop_id,'status'=>'1'),false);
		}
		echo json_encode($batch_detail);
	}

	public function insertstockout()
	{
		$data = $this->input->post();
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$data['shop_id'] = $shopdetails['id'];
		$stockqty=$data['stockquantity'];
		unset($data['stockout'],$data['stockquantity']);
		//echo PRE; print_r($data);die;
		$pid = $data['product_id'];
		$array = array(
			'pid' => $data['product_id'],
			'pcode' =>'',//$data['pcode'],
			'rate' => '',//$data['rate'],
			'quant' => '-' . $data['quantity'],
			'stock_type' => 'ADJ',
			'record_id' => '-',
			'table_name' => '-',
			'variant_id' => $data['variant_id'],
			'made_on' => date('Y-m-d h:i:s'),
			'remark' => $data['remark'],
			'role' => $this->session->userdata('role'),
			'status' => '0'
		);
		$insert = $this->db->insert('gd_admin_stock', $array);
		if ($insert) {
			$sql=$this->db->update('product_variant',array('variant_stock_qty'=>$stockqty-$data['quantity']),array('pid'=>$data['product_id'],'variant_id'=>$data['variant_id'],'shop_id'=>$data['shop_id'],'status'=>'1'));
			$this->session->set_flashdata('msg', "Stock Out Successfully");
		} else {
			$this->session->set_flashdata('err_msg', "Error");
		}
		redirect('/admin/stock/stock_out/');
	}

	public function insertstock()
	{	
		   $data = $this->input->post();
		   
		//    print_r($data);die;
		$data['batch_id']="new_batch";
		if($data['batch_id']=="new_batch"){
			// $check_stock=$this->Stock_model->check_stock(array('pid'=>$data['pid'],'attr_value'=>$data['attr_value'],'shop_id'=>$data['shop_id']));
					$check_stock=$this->Stock_model->check_stock(array('pid'=>$data['pid'],'shop_id'=>$data['shop_id']));	
			if($check_stock){
			   $stock_id=$check_stock['id'];
			}else{
				$ins_stock=$this->db->insert('stock',array('pid'=>$data['pid'],'attr_value'=>$data['attr_value'],'shop_id'=>$data['shop_id'],'role'=>$data['role'],'added_on'=>date('Y-m-d H:m:s')));
				$stock_id=$this->db->insert_id();
			}
			$run=$this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`+'$data[quant]' WHERE `prod_id`='$data[pid]' AND `attr_value`='$data[attr_value]' AND `shop_id`='$data[shop_id]' AND `status` = '1'");
			$data['stock_id']=$stock_id;
			$data['disc_amt']=$data['rate']*$data['disc']/100;
			$full_cost = $data['quant'] * ($data['rate']-$data['disc_amt']);
		if($data['tax']=="include"){
			$gst=$data['gstrate']*100;
			$data['gstvalue']=number_format(($full_cost-($full_cost*(100/(100+$gst)))),2);
			$data['taxable']=number_format(($full_cost-$data['gstvalue']),2);
			$data['amount']=$data['taxable']+$data['gstvalue'];
		}else{
			$data['gstvalue']=$full_cost*$data['gstrate'];
			$data['taxable']=$full_cost;
			$data['amount']=$data['taxable']+$data['gstvalue'];
		}
		$data['batch_no']=rand(1111,9999).$stock_id;
		$data['remark']="SELF ADD";
		$data['stock_type']="ADD";
		unset($data['stockquantity'],$data['batch_id'],$data['add_stock']);
		$run=$this->db->insert('stock_detail',$data);
		// echo $this->db->last_query();die;

	
		if($run ) {
			$this->session->set_flashdata('msg', "Added Successfull");
		} else {
			$this->session->set_flashdata('err_msg', "ERROR");
		}
		}else{
						$check_stockdetail=$this->Stock_model->check_stockdetail(array('id'=>$data['batch_id']));
			// $check_stockdetail=$this->Stock_model->check_stockdetail(array('id'=>$data['batch_id'],'rv'=>$data['rv'],'profit'=>$data['profit'],'mrp'=>$data['mrp'],'rate'=>$data['rate'],'base_price'=>$data['base_price'],'online_price'=>$data['online_price'],'store_price'=>$data['store_price'],'disc'=>$data['disc']));
			// echo PRE;print_r($check_stockdetail);die;
			if($check_stockdetail){
				$run=$this->db->query("UPDATE `sm_product_detail` SET `attr_stock_qty`=`attr_stock_qty`+'$data[quant]' WHERE `prod_id`='$data[pid]' AND `attr_value`='$data[attr_value]' AND `shop_id`='$data[shop_id]' AND `status` = '1'");
				$run2=$this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`+$data[quant] WHERE `id`=$data[batch_id] AND `status`='1'");
				//echo $this->db->last_query();die;
			}else{
				$this->session->set_flashdata('err_msg', " Incorrect Values !");
				// redirect($_SERVER['HTTP_REFERER']);
			}
			if($run && $run2) {
				$this->session->set_flashdata('msg', "Added Successfull");
			} else {
				$this->session->set_flashdata('err_msg', "ERROR");
			}
		}
	
		redirect('adminpanel/stock/addstock/');
	}

	// public function stocklist()
	// {
	// 	$data['title'] = "Stock List";
	// 	$data['datatable'] = true;
	// 	$data['datatableexport'] = true;
	// 	$userid = $this->session->user;
	// 	$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
	// 	$shop_id = $shopdetails['id'];
	// 	//$products = $this->Inv_model->distinct("sm_admin_stock", "*",array('shop_id'=>$shop_id,'status'=>'1'));
	// 	$products = $this->Inv_model->distinct("sm_admin_stock", "*",array('shop_id'=>$shop_id,'status'=>'1'));
	// 	$product = array();
	// 	$array = array();
	// 	foreach ($products as $key => $rec) {			
	// 		$stock = $this->Stock_model->getstock_sum("`pid`='" . $rec['pid'] . "' AND `attr_value`='" . $rec['attr_value'] . "'AND `shop_id`='" . $rec['shop_id']."'");
	// 		$productdata = $this->Master_model->get_productdata(array('id'=>$rec['pid'],'status'=>'1'),'single');
	// 		//$variantdata = $this->Master_model->getall_quantity(array('t1.id'=>$rec['variant_id'],'t1.status'=>'1'),'single');
	// 		$array[] = array(
	// 				'pid' => $rec['pid'],
	// 				'pcode' => $productdata['pcode'],
	// 				'pname' => $productdata['product_name'],
	// 				'image_path' => $productdata['path'],
	// 				'added_on' => $productdata['added_on'],
	// 				'attr_value' => $rec['attr_value'],
	// 			 	'stock_type' => $rec['stock_type'],
	// 				'made_on' => $rec['made_on'],
	// 				'quantity' => $stock,
	// 				'remark' => $rec['remark']
	// 		);			
	// 	}
	// 	$data['product'] = $array;

	// 	$this->template->load('adminpanel/stock', 'stocklist', $data);
	// }
	// stocklist
	public function stocklist()
	{
		$data['title'] = "Stock List";
		$data['datatable'] = true;
		$data['datatableexport'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		//$products = $this->Inv_model->distinct("sm_admin_stock", "*",array('shop_id'=>$shop_id,'status'=>'1'));
		$products = $this->Inv_model->distinct("sm_stock", "*",array('shop_id'=>$shop_id,'status'=>'1'));
		$product = array();
		$array = array();
		foreach ($products as $key => $rec) {	
			$stock = $this->Stock_model->getstock_sum("`pid`='" . $rec['pid']."'  AND `shop_id`='" . $rec['shop_id']."'","sm_stock_detail");
			// $stock = $this->Stock_model->getstock_sum("`pid`='" . $rec['pid']."'AND `attr_value`='" . $rec['attr_value']."'AND `shop_id`='" . $rec['shop_id']."'","sm_stock_detail");
			$productdata = $this->Master_model->get_productdata(array('id'=>$rec['pid'],'status'=>'1'),'single');
			if(!empty($productdata['product_name'])){
				$array[] = array(
					'stock_id'=>$rec['id'],
						'pid' => $rec['pid'],
						'attr_value' => $rec['attr_value'],
						'pcode' => $productdata['pcode'],
						'pname' => $productdata['product_name'],
						//'image_path' => $productdata['path'],
						'added_on' => $rec['added_on'],
						'quantity' => $stock,
				);	
			
			}		
		}
		$data['product'] = $array;
		
		
		

		$this->template->load('adminpanel/stock', 'stocklist', $data);
	}
	public function editstock()
	{
		$id=$this->uri->segment('4');
		$data['title'] = "Edit Stock";
		$data['datatable'] = true;
		$userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
		$data['gst'] = $this->Inv_model->getdata('sm_inventory_gst');
		$data['stockdetail'] = $this->Inv_model->StockDetail(array('md5(t1.stock_id)'=>$id,'t1.status'=>'1'),'single');
		$data['product'] = $this->Inv_model->getalldata('product' , array('shop_id'=>$data['shop_id'],'status'=>'1'));
		// print_r($data['stockdetail']);die;

		// Array ( [id] => 378 [stock_id] => 389 [batch_no] => 5237389 [pid] => 28 
		// [attr_value] => "1" [quant] => 1 [stock_type] => ADD [rv] => 0.00 [pv] => 0.00 
		// [profit] => 0.00 [mrp] => 56.00 [base_price] => 0.00 [rate] => 19.64 [hsn] => [gstrate] => 0.00 
		// [gsttype] => [gstvalue] => 0.00 [tax] => [disc] => 0.00 [disc_amt] => 0.00 [online_price] => 45.00 
		// [store_price] => 0.00 [member_price] => [taxable] => 0.00 [amount] => 0.00 [mfd] => 2023-02-01 [expiry] =>
		//  2023-02-28 [remark] =>
		//  SELF ADD [shop_id] => 1 [role] => 1 [made_on] => 2023-02-11 03:36:36 [status] => 1
		//  [product_name] => test mu [shopname] => Admin )
		
	
		$this->template->load('adminpanel/stock', 'editstock', $data);
	}
	public function updatestock(){
		$data=$this->input->post();
		$id=$data['id'];
		$shopid=$data['shop_id'];
		$role=$data['role'];
		// Array ( [made_on] => 2023-02-22 17:22:49 [pid] => 28 [mrp] => 56.00
		//  [online_price] => 45.00 [disc] => 19.64 [gstrate] => 0.18 [quant] => 1 [mfd] => 2023-02-01 [expiry] => 2023-02-28 
		// [store_price] => 0.00 [member_price] => [id] => 378 [shop_id] => 1 [role] => 1 [update_stock] => Update Stock )

		// print_r($data);die;
		$dataa['quant']=$data['quant'];
		$dataa['expiry']=$data['expiry'];
		$dataa['mfd']=$data['mfd'];
		// unset($data['update_stock'],$data['id'],$data['shop_id'],$data['role']);
		// 	$data['disc_amt']=$data['rate']*$data['disc']/100;
		// 	$full_cost = $data['quant'] * ($data['rate']-$data['disc_amt']);
		// if($data['tax']=="include"){
		// 	$gst=$data['gstrate']*100;
		// 	$data['gstvalue']=number_format(($full_cost-($full_cost*(100/(100+$gst)))),2);
		// 	$data['taxable']=number_format(($full_cost-$data['gstvalue']),2);
		// 	$data['amount']=$data['taxable']+$data['gstvalue'];
		// }else{
		// 	$data['gstvalue']=$full_cost*$data['gstrate'];
		// 	$data['taxable']=$full_cost;
		// 	$data['amount']=$data['taxable']+$data['gstvalue'];
		// }
		//echo PRE;print_r($data);die;
		$upd_stock=$this->db->update('stock_detail',$dataa,array('id'=>$id,'shop_id'=>$shopid,'role'=>$role));
		if($upd_stock){
			$this->session->set_flashdata('msg','Stock Update Successfully !!');
		}else{
			$this->session->set_flashdata('err_msg','Stock Not Update !!');
		}
		redirect($_SERVER['HTTP_REFERER']);
	}
	public function stockdetail()
	{
		$id=$this->uri->segment('4');
		$data['title'] = "Stock Detail";
		$data['datatable'] = true;
		$data['stockdetail'] = $this->Inv_model->StockDetail(array('md5(t1.stock_id)'=>$id,'t1.status'=>'1'),'all');
		
		$this->template->load('adminpanel/stock', 'stockdetail', $data);
	}
	public function stockout_list()
	{
		$data['title'] = "Stock Adj List";
		$data['datatable'] = true;
		$data['product'] = $this->Inv_model->Selectbyquery('gd_admin_stock', "`stock_type`='ADJ'");
		$this->template->load('adminpanel/stock', 'stockoutlist', $data);
	}
	public function delete_rec(){
		$id = $this->input->post('id');
		$table = $this->input->post('table');
		$del = $this->db->delete($table, "`id`='$id'");
		if ($del) {
			$del2 = $this->db->delete('gd_inventory_purchaseproducts', "`purchase_id`='$id'");
			echo "Deleted Succeessfully";
		} else {
			echo "Error";
		}
	}
}
