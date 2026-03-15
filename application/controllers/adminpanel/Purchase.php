<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
	}

	public function purchaseenquiry()
	{
		$data['title'] = "Purchase Enquiry";
		$data['switchery'] = true;
		$data['select2'] = true;
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$sparent_id = $shopdetails['parent_id'];
		$data['product'] = $this->Master_model->getall_productdata(array('t1.shop_id' => $sparent_id, 't1.status' => '1'), 'all', '', '', array('t1.id'));
		$data['supplier'] = $this->Inv_model->selectbyquery('sm_inventory_supplier', "`shop_id`='$shop_id' OR `status`='2'");
		$result = $this->Purchase_model->getenquirytemp(array('t1.role' => $role, 't1.shop_id' => $shop_id));
		$data['enquirytemp'] = $result;
		$this->template->load('adminpanel/purchase/', 'purchaseenquiry', $data);
	}
	public function purchaseenquirylist()
	{
		$data['title'] = "Purchase Enquiry List";
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		if ($role == 1) {
			$data['details'] = $this->Purchase_model->get_enquirylist(array('t1.status' => '1'), 'all');
		}
		if ($role == 2) {
			$data['details'] = $this->Purchase_model->get_enquirylist(array('t1.role' => '3', 't1.status' => '1'), 'all');
		}
		$this->template->load('adminpanel/purchase/', 'enquirylist', $data);
	}
	public function enquiryproduct()
	{
		$data['title'] = "Enquiry Product List";
		$data['switchery'] = true;
		$data['select2'] = true;
		$id = $this->uri->segment('4');
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$data['shop'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$data['gst'] = $this->Inv_model->getdata('sm_inventory_gst');
		$data['enq'] = $this->Purchase_model->get_enquirylist(array('t1.id' => $id), 'single');
		$data['responselist'] = $this->Purchase_model->getall_responselist(array('t1.enquiry_id' => $id, 't1.status' => '1'), 'single');
		$data['enq_product'] = $this->Purchase_model->get_enquiryproduct(array('t1.enquiry_id' => $id, 't1.status' => '1'), 'all');
		//PRE;print_r($data['responselist']);die;
		$this->template->load('adminpanel/purchase/', 'enquiryproductlist', $data);
	}
	public function saveenquiry()
	{
		$data = $this->input->post();
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$insertenquiry = array('p_e_no' => $data['p_e_no'], 'supplier_id' => $data['supplier_id'], 'mobile' => $data['mobile'], 'role' => $role, 'shop_id' => $shop_id, 'added_on' => $data['date']);
		$status = $this->db->insert('purchaseenquiry', $insertenquiry);
		$enquiry_id = $this->db->insert_id();
		$enquirydetail = $this->Purchase_model->selectbyquery('enquirytemp', array('role' => $role, 'shop_id' => $shop_id));
		if ($status) {
			foreach ($enquirydetail as $edetail) {
				$detail = array(
					'enquiry_id' => $enquiry_id,
					'pcode' => $edetail['pcode'],
					'product_id' => $edetail['product_id'],
					'attr_value' => $edetail['attr_value'],
					'qty' => $edetail['qty'],
					'remark' => $edetail['remark'],
					'role' => $edetail['role'],
					'shop_id' => $edetail['shop_id']
				);
				$run = $this->db->insert('enquirydetail', $detail);
			}
			if ($status && $run) {
				$deltemp = $this->db->delete('enquirytemp', array('role' => $role, 'shop_id' => $shop_id));
				$this->session->set_flashdata('msg', " Enquiry Send Successfull");
			} else {
				$this->session->set_flashdata('err_msg', "Detail Not Added !!");
			}
		} else {
			$this->session->set_flashdata('err_msg', "Please Try Again !!");
		}
		redirect('admin/purchase/purchaseenquiry');
	}
	public function ajax_getattrval()
	{
		$prod_id = $this->input->post('prod_id');
		$attr_value = $this->Master_model->getall_product_detail(array('prod_id' => $prod_id, 'status' => '1'), 'all');
		$attrvalname = array();
		$attrvalname = "<option>--Select Attribute--</option>";

		foreach ($attr_value as $valuejson) {
			$atta_value = json_decode($valuejson['attr_value']);
			$name_array = $this->getattr_name($atta_value, $this);
			$attrval_name_comb = implode(' X ', $name_array);
			$attrvalname .= "<option value='" . $valuejson['attr_value'] . "'>" . $attrval_name_comb . "</option>";
		}
		echo json_encode($attrvalname);
	}
	public function getattr_name($array, $e)
	{
		if (!empty($array)) {
			$name_array = array();
			foreach ($array as $arr) {
				$attrvalue_data = $e->Master_model->getall_attributevalue(array('id' => $arr, 'status' => '1'), 'single');
				$name_array[] = $attrvalue_data['name'];
			}
			return $name_array;
		}
	}
	public function ajax_getstockdetail()
	{
		$pid = $this->input->post('pid');
		$attr_value = $this->input->post('attr_value');
		$stock_detail = $this->Purchase_model->getall_stockdetail(array('pid' => $pid, 'attr_value' => $attr_value, 'quant!=' => '0'), 'single');
		$option = array();
		$option['hsn'] = $stock_detail['hsn'];
		$option['bv'] = $stock_detail['bv'];
		$option['mrp'] = $stock_detail['mrp'];
		$option['store_price'] = $stock_detail['store_price'];
		$option['member_price'] = $stock_detail['member_price'];
		$option['gstrate'] = $stock_detail['gstrate'];
		$option['tax'] = $stock_detail['tax'];
		$option['batch_no'] = $stock_detail['batch_no'];
		$option['bv'] = $stock_detail['bv'];

		echo json_encode($option);
	}
	public function tempenquiry()
	{
		$data = $this->input->post();
		$data['role'] = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$data['shop_id'] = $shopdetails['id'];
		$result = $this->Purchase_model->insertenquirytemp($data);
		$data['enquirytemp'] = $result;
		$this->load->view('adminpanel/purchase/enquiry_temp', $data);
	}
	public function saveresponse()
	{
		$data = $this->input->post();
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$ttl_count = count($data['pcode']);
		$gross_amt = 0;
		for ($i = 0; $i < $ttl_count; $i++) {
			$gross_amt += $data['amount'][$i];
		}
		$total = round($gross_amt);
		$roundoff = number_format(($total - $gross_amt), 2);
		$total_amt = $total + $data['trans_chrg'];
		$resp_arr = array('enquiry_id' => $data['enquiry_id'], 'supplier_id' => $data['supplier_id'], 'p_r_no' => $data['p_r_no'], 'cust_id' => $data['cust_id'], 'cust_mobile' => $data['mobile'], 'date' => $data['date'], 'time' => $data['time'], 'gsttype' => $data['gsttype'], 'gross_amt' => $gross_amt, 'transport' => $data['trans_chrg'], 'round_off' => $roundoff, 'total_amt' => $total_amt, 'role' => $role, 'shop_id' => $shop_id);
		$ins_resp = $this->db->insert('purchaseresponse', $resp_arr);
		$response_id = $this->db->insert_id();
		if ($ins_resp) {
			for ($j = 0; $j < $ttl_count; $j++) {
				$respdetail_arr[] = array(
					'response_id' => $response_id,
					'pcode' => $data['pcode'][$j],
					'product_id' => $data['product_id'][$j],
					'attr_value' => $data['attr_value'][$j],
					'qty' => $data['qty'][$j],
					'bv' => $data['bv'][$j],
					'base_price' => $data['base_price'][$j],
					'mrp' => $data['mrp'][$j],
					'rate' => $data['rate'][$j],
					'gstrate' => $data['gstrate'][$j],
					'gstvalue' => $data['gstvalue'][$j],
					'taxable' => $data['taxable'][$j],
					'amount' => $data['amount'][$j]
				);
			}
			$ins_respdetail = $this->db->insert_batch('responsedetail', $respdetail_arr);
			$ins_respdetail = $this->db->insert_batch('responsetemp', $respdetail_arr);
			if ($ins_respdetail) {
				$this->session->set_flashdata('msg', "Response Send Successfully !!");
			} else {
				$this->session->set_flashdata('err_msg', "Something Went Wrong !!");
				$this->db->delete('purchaseresponse', array('id' => $response_id));
			}
		} else {
			$this->session->set_flashdata('err_msg', "Please Try Again !!");
		}
		redirect($_SERVER['HTTP_REFERER']);
	}
	public function deletetemp()
	{
		$id = $this->input->post('id');
		$table = $this->input->post('table');
		$delete = $this->db->delete($table, array('id' => $id));
		if ($delete) {
			echo "Deleted Successfully !!";
		} else {
			echo "ERROR";
		}
	}
	public function purchaseresponselist()
	{
		$data['title'] = 'Purchase Response List';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['responselist'] = $this->Purchase_model->getall_responselist(array('t1.cust_id' => $shop_id, 't1.status' => '1'), 'all');
		$this->template->load('adminpanel/purchase/', 'responselist', $data);
	}
	public function responsedetail()
	{
		$data['title'] = 'Purchase Response Deatil';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$id = $this->uri->segment('4');
		$userid = $this->session->user;
		$data['banklist'] = $this->Master_model->getall_banks(array('status' => '1'), 'all');
		$data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $data['shopdetails']['id'];
		$data['responsetemp'] = $this->Purchase_model->getall_responsetemp(array('t1.response_id', 't1.status' => '1'), 'all');
		$data['responselist'] = $this->Purchase_model->getall_responselist(array('t1.id' => $id, 't1.status' => '1'), 'single');
		$data['responsedetail'] = $this->Purchase_model->getall_responsedetail(array('t1.response_id' => $id, 't1.status' => '1'), 'all');
		$data['purchaseorderlist'] = $this->Purchase_model->getall_purchaseorder(array('t1.response_id' => $id, 't1.shop_id' => $shop_id), 'single');
		//echo PRE;print_r($data['purchaseorderlist']);die;
		$this->template->load('adminpanel/purchase/', 'responsedetail', $data);
	}
	public function savepurchaseorder()
	{
		$data = $this->input->post();
		$data['image'] = '';
		if (!empty($_FILES['image']['name'])) {

			$upload_path = './assets/images/admin';
			$allowed_types = 'gif|jpg|jpeg|png';
			$path = upload_file("image", $upload_path, $allowed_types, time());
			if ($path != '') {
				$data['image'] = $path;
			}
		}
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$ord_arr = array('date' => $data['date'], 'time' => $data['time'], 'supplier_id' => $data['supplier_id'], 'gsttype' => $data['gsttype'], 'gross_amt' => $data['gross_amt'], 'round_off' => $data['round'],/*'transport'=>$data['transport'],*/ 'total' => $data['total'], 'role' => $role, 'shop_id' => $shop_id, 'status' => '2');
		$detail_arr = $this->db->get_where('purchaseorder_temp', array('shop_id' => $shop_id, 'role' => $role))->result_array();
		$ins_ord = $this->db->insert('purchase_order', $ord_arr);
		//echo $this->db->last_query();die;
		$po_id = $this->db->insert_id();
		if ($ins_ord) {
			$ordpay_arr = array('po_id' => $po_id, 'total' => $data['total'], 'bank_id' => $data['bank_id'], 'acc_no' => $data['acc_no'], 'ifsc' => $data['ifsc'], 'txn_id' => $data['txn_id'], 'img_path' => $data['image']);
			foreach ($detail_arr as $arr) {
				$order_detail = array(
					'po_id' => $po_id,
					'product_id' => $arr['product_id'],
					'attr_value' => $arr['attr_value'],
					'qty' => $arr['qty'],
					'bv' => $arr['bv'],
					'mrp' => $arr['mrp'],
					'hsn' => $arr['hsn'],
					'batch_no' => $arr['batch_no'],
					'tax' => $arr['tax'],
					//'base_price'=>$arr['base_price'],
					'rate' => $arr['rate'],
					'gstrate' => $arr['gstrate'],
					'gstvalue' => $arr['gstvalue'],
					'taxable' => $arr['taxable'],
					'amount' => $arr['amount']
				);
				$ins_orddetail = $this->db->insert('purchaseorder_detail', $order_detail);
			}
			$ins_ordpay = $this->db->insert('purchaseorder_payment', $ordpay_arr);
			//echo $this->db->last_query();die;
			if ($ins_orddetail && $ins_ordpay) {
				$this->session->set_flashdata('msg', "Success !!");
				$this->db->delete('purchaseorder_temp', array('shop_id' => $shop_id, 'role' => $role));
			} else {
				$this->session->set_flashdata('err_msg', "Something Went Wrong !!");
				$this->db->delete('purchase_order', array('id' => $po_id));
				$this->db->delete('purchaseorder_detail', array('po_id' => $po_id));
				$this->db->delete('purchaseorder_payment', array('po_id' => $po_id));
			}
		} else {
			$this->session->set_flashdata('err_msg', "Please Try Again !!");
		}
		redirect('admin/purchase/shoporderlist');
	}
	public function purchaseorderlist()
	{
		$data['title'] = 'Purchase Order List';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$data['purchaseorderlist'] = $this->Purchase_model->getall_purchaseorder(array('t1.status' => '2', 't1.role' => '2'), 'all');
		$this->template->load('adminpanel/purchase/', 'purchaseorderlist', $data);
	}
	public function orderapprove()
	{
		$data['title'] = 'Purchase Approved Order List';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$data['purchaseorderlist'] = $this->Purchase_model->getall_purchaseorder(array('t1.status' => '1', 't1.role' => '2'), 'all');
		$this->template->load('adminpanel/purchase/', 'orderapprovelist', $data);
	}
	public function orderreject()
	{
		$data['title'] = 'Purchase Rejected Order List';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$data['purchaseorderlist'] = $this->Purchase_model->getall_purchaseorder(array('t1.status' => '3', 't1.role' => '2'), 'all');
		$this->template->load('adminpanel/purchase/', 'orderapprovelist', $data);
	}
	public function purchaseorderdetail($id)
	{
		$data['title'] = 'Purchase Order Detail';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$data['purchaseorderdetail'] = $this->Purchase_model->getall_purchaseorderdetail(array('md5(t1.po_id)' => $id), 'all');
		$data['purchaseorder'] = $this->Purchase_model->getall_purchaseorder(array('md5(t1.id)' => $id), 'single');
		//echo PRE;print_r($data);die;
		$this->template->load('adminpanel/purchase/', 'purchaseorderdetail', $data);
	}
	public function order_approve()
	{
		$po_id = $this->input->post('po_id');
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$order = $this->Purchase_model->getall_purchaseorder(array('t1.id' => $po_id, 't1.status' => '2'), 'single');
		$order_detail = $this->Purchase_model->getall_purchaseorderdetail(array('t1.po_id' => $po_id), 'all');
		$invoice_no = rand(1111, 9999).$po_id;
		$upd_order = $this->db->update('purchase_order', array('invoice_no' => $invoice_no, 'status' => '1'), array('id' => $po_id, 'shop_id' =>$order['shop_id']));
		if ($upd_order) {
			if (!empty($order_detail)) {
				foreach ($order_detail as $d) {
					$insert_stockout = $this->db->insert('stockout', array('batch_no' => $d['batch_no'], 'pid' => $d['product_id'], 'attr_value' => $d['attr_value'], 'quant' => $d['qty'], 'stock_type' => 'sale', 'rec_id' => $d['po_id'], 'table_name' => 'sm_purchase_order', 'shop_id' => $shop_id, 'role' => $role, 'added_on' => date('Y-m-d H:i:s')));
					//echo $this->db->last_query();die;
					if ($insert_stockout) {
						$upd_stock = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-'$d[qty]' WHERE `batch_no`='$d[batch_no]' AND `shop_id`='$shop_id'");
						$check_stock = $this->Stock_model->check_stock(array('pid' => $d['product_id'], 'attr_value' => $d['attr_value'], 'shop_id' => $order['shop_id']));
						if ($check_stock) {
							$stock_id = $check_stock['id'];
						} else {
							$ins_stock = $this->db->insert('stock', array('pcode'=>$d['pro_code'],'pid' => $d['product_id'], 'attr_value' => $d['attr_value'], 'shop_id' => $order['shop_id'], 'role' => $order['role'], 'added_on' => date('Y-m-d H:i:s')));
							$stock_id = $this->db->insert_id();
						}
						if (!empty($stock_id)) {
							$check_stockdetail = $this->Stock_model->check_stockdetail(array('bv' => $d['bv'], 'mrp' => $d['mrp'], 'rate' => $d['rate'], 'gstrate' => $d['gstrate'], 'tax' => $d['tax'],'shop_id' => $d['shop_id'],'role'=>$d['role']));
		
							if ($check_stockdetail) {
								$run = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`+'$d[qty]'  WHERE `id`='$d[batch_no]' AND `shop_id`='$order[shop_id]' AND `status`='1'");
							} else {
								$batch_no=rand(1111,9999).$stock_id;
								$run = $this->db->insert('stock_detail', array('stock_id' => $stock_id, 'batch_no' =>$batch_no, 'pid' => $d['product_id'], 'attr_value' => $d['attr_value'], 'quant' => $d['qty'], 'stock_type' => 'purchase', 'bv' => $d['bv'], 'mrp' => $d['mrp'], 'base_price' => $d['rate'], 'rate' => $d['rate'], 'hsn' => $d['hsn'], 'gstrate' => $d['gstrate'], 'gsttype' => $order['gsttype'], 'gstvalue' => $d['gstvalue'], 'tax' => $d['tax'], 'disc' => '0.00', 'disc_amt' => '0.00', 'online_price' => $d['mrp'], 'store_price' => $d['mrp'],'member_price' => $d['mrp'], 'taxable' => $d['taxable'], 'amount' => $d['amount'], 'remark' => '', 'shop_id' => $order['shop_id'], 'role' => $order['role'], 'made_on' => date('Y-m-d H:i:s')));
							}
						
							//echo $this->db->last_query();die;
							if ($run) {
								$this->session->set_flashdata('msg', "Stock Transfer Successfully !!");
							}else{
								$this->session->set_flashdata('err_msg', "Stock Transfer Failed !!");
								redirect('admin/purchase/purchaseorderlist');
							}
						}else {
							$this->session->set_flashdata('err_msg', "Stock Not Found!!");
							
						}
					} else {
						$this->session->set_flashdata('err_msg', "Stock Not Transfer_1 !!");
						
					}
				}	} 
			redirect('admin/purchase/orderapprove');
		
		} else {
			$this->session->set_flashdata('err_msg', "Order Not Approved !!");
			redirect($_SESSION['HTTP_REFERER']);
		}
	}
	public function order_reject()
	{
		$po_id = $this->input->post('po_id');
		$remark = $this->input->post('remark');
		$query = $this->db->update('purchase_order', array('status' => '3'), array('md5(id)' => $po_id));
		$query1 = $this->db->update('purchaseorder_payment', array('remark' => $remark), array('md5(po_id)' => $po_id));
		if ($query && $query1) {
			$this->session->set_flashdata('msg', "Order Rejected !!");
		} else {
			$this->session->set_flashdata('err_msg', "Please Try Again !!");
		}
		redirect($_SESSION['HTTP_REFERER']);
	}
	public function shoporderlist()
	{
		$data['title'] = 'Purchase Order List';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['shoporderlist'] = $this->Purchase_model->getall_purchaseorder(array('t1.shop_id' => $shop_id, 't1.role' => $role), 'all');
		//echo PRE;print_r($data);die;
		$this->template->load('adminpanel/purchase/', 'shoporderlist', $data);
	}
	public function shoporderdetail()
	{
		$data['title'] = 'Purchase Order Detail';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$id = $this->uri->segment('4');
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['shoporderdetail'] = $this->Purchase_model->getall_purchaseorderdetail(array('md5(t1.po_id)' => $id), 'all');
		//echo PRE;print_r($data);die;
		$this->template->load('adminpanel/purchase/', 'shoporderdetail', $data);
	}
	public function purchaseorder()
	{
		$data['title'] = 'Purchase Order';
		$data['switchery'] = true;
		$data['select2'] = true;
		$data['datatable'] = true;
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id =  $data['shopdetails']['id'];
		$sparent_id = $data['shopdetails']['parent_id'];
		$data['supplier'] = $this->Master_model->getshopdetail(array('id' => $sparent_id, 'status' => '1'));//$this->Inv_model->selectbyquery('sm_inventory_supplier', "`role`='1' AND `status`='2'");
		$data['banklist'] = $this->Master_model->getall_banks(array('status' => '1'), 'all');
		$data['product'] = $this->Master_model->getall_productdata(array('t1.shop_id' => $sparent_id, 't1.status' => '1'), 'all', '', '', array('t1.id'));
		$result = $this->Purchase_model->getordertemp();
		$data['ordertemp'] = $result;
		$this->template->load('adminpanel/purchase/', 'purchaseorder', $data);
	}
	public function ordertemp()
	{
		$data = $this->input->post();
		$data['role'] = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$data['shop_id'] = $shopdetails['id'];
		$result = $this->Purchase_model->insertordertemp($data);
		$data['ordertemp'] = $result;
		$this->load->view('adminpanel/purchase/ordertemp', $data);
	}
	public function gst_invoice(){
		$id = $this->uri->segment(4);
		$data['purchaseorderdetail'] = $this->Purchase_model->getall_purchaseorderdetail(array('md5(t1.po_id)' => $id), 'all');
		$data['purchaseorder'] = $this->Purchase_model->getall_purchaseorder(array('md5(t1.id)' => $id), 'single');	
		$data['seller'] = $this->Master_model->getshopdetail(array('id' =>$data['purchaseorder']['supplier_id'], 'status' => '1'));
		$data['buyer'] = $this->Master_model->getshopdetail(array('id' =>$data['purchaseorder']['shop_id'], 'status' => '1'));	
		$data['order_id'] = $id;
		//echo PRE;print_r($data);
		$this->load->view('adminpanel/purchase/gst_invoice',$data);
	}
	
}
