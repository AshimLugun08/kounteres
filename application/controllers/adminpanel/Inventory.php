<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inventory extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Inv_model');
	}

	public function addpurchase()
	{
		
		$data['title'] = "Add Purchase";
		$data['select2'] = true;
		$data['switchery'] = true;
		$userid = $this->session->user;
            $data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
            $shop_id = $data['shopdetails']['id'];
		if($this->session->role == 1){
			$data['uom'] = $this->Inv_model->getdata('sm_uoms');
			$data['gst'] = $this->Inv_model->getdata('sm_inventory_gst');
			$data['supplier'] = $this->Inv_model->selectbyquery('inventory_supplier',array('shop_id'=>$shop_id ,'status'=>'1'));
			$data['product'] = $this->db->get_where('product',array('shop_id'=>$shop_id,'status'=>'1'))->result_array();
			$result = $this->Inv_model->gettemp();
			$data['temps'] = $result;
		}else{
			$data['uom'] = $this->Inv_model->getdata('sm_uoms');
			$data['gst'] = $this->Inv_model->getdata('sm_inventory_gst');
			$data['supplier'] = $this->Inv_model->selectbyquery('inventory_supplier',array('shop_id'=>$shop_id ,'status'=>'1'));
			$data['product'] = $this->db->get_where('product',array('status'=>'1'))->result_array();
			$result = $this->Inv_model->gettemp();
			$data['temps'] = $result;
		}
		//echo PRE;print_r($data);die;
		$this->template->load('adminpanel/inventory/', 'addpurchase', $data);
	}
	public function ajax_getsubcategory()
    {
        $catid = $this->input->post('catid');
		$option = array();
        $subcategorylist = $this->Master_model->getall_subcategory(array('t1.cat_id' => $catid, 't1.status' => '1'), 'all');
        $subcatoption = '<option value="">-- Select Sub Category --</option>';
        if (!empty($subcategorylist)) {
            foreach ($subcategorylist as $list) {
                $subcatoption .= "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
            }
        }
		$option['subcat'] = $subcatoption;
		$brandlist = $this->Master_model->getall_brand(array('t1.status'=>'1','t1.cat_id'=>$catid),'all');
        $brand_option = "<option value=' '>-- Select Brand --</option>";
        if(!empty($brandlist)){
            foreach($brandlist as $brand){
                $brand_option .="<option value='".$brand['id']."'>".$brand['name']."</option>";
            }
        }
		$option['brand'] = $brand_option;
		$attrlist = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.cat_id'=>$catid),'all');
        $attr_option = "<option value=' '>-- Select Attribute --</option>";
        if(!empty($attrlist)){
            foreach($attrlist as $attr){
                $attr_option .="<option value='".$attr['id']."'>".$attr['name']."</option>";
            }
        }
		$option['attr'] = $attr_option;
        echo json_encode($option);
    }
	public function ajax_getproddata()
    {
        $pro_id = $this->input->post('pro_id');
		$prod_data=$this->db->get_where('product',array('id'=>$pro_id,'status'=>'1'))->row_array();
		$option = array();
		$option['hsn']=$prod_data['hsn'];
		$option['gst_rate']=$prod_data['gst_rate'];
		$categorylist = $this->Master_model->getall_category(array('id' => $prod_data['cat_id'] , 'status' => '1'), 'single');
        $catoption = '<option value="">-- Select Category --</option>';
		$catoption .= "<option value='" . $categorylist['id'] . "' selected>" . $categorylist['name'] . "</option>";
		$option['cat'] = $catoption;

        $subcategorylist = $this->Master_model->getall_subcategory(array('t1.id' => $prod_data['subcat_id'] , 't1.status' => '1'), 'single');
        $subcatoption = '<option value="">-- Select Sub Category --</option>';
		$subcatoption .= "<option value='" . $subcategorylist['id'] . "'selected>" . $subcategorylist['name'] . "</option>";
		$option['subcat'] = $subcatoption;

		$lowcategorylist = $this->Master_model->getall_lowcategory(array('t1.id' => $prod_data['lowcat_id'] , 't1.status' => '1'), 'single');
        $lowcatoption = '<option value="">-- Select Low Category --</option>';
		$lowcatoption .= "<option value='" . $lowcategorylist['id'] . " 'selected>" . $lowcategorylist['name'] . "</option>";
		$option['lowcat'] = $lowcatoption;

		$brandlist = $this->Master_model->getall_brand(array('t1.status'=>'1','t1.id'=>$prod_data['brand_id']),'single');
        $brand_option = "<option value=' '>-- Select Brand --</option>";
        $brand_option .="<option value='".$brandlist['id']." 'selected>".$brandlist['name']."</option>";
		$option['brand'] = $brand_option;

		$attrlist = $this->Master_model->getall_product_detail(array('status'=>'1','prod_id'=>$pro_id),'all');
        $attr_option = "<option value=' '>-- Select Attribute --</option>";
        if(!empty($attrlist)){
            foreach($attrlist as $attr){
				$atta_value=json_decode($attr['attr_value']);
			if(is_array($atta_value)){ 
			$name_array = $this->getattr_name($atta_value,$this);
			$attrval_name_comb = implode(' X ',$name_array);
			}else{ $attrvalue_data = $this->Master_model->getall_attributevalue(array('status'=>'1','id'=>$atta_value),'single'); 
				$attrval_name_comb = $attrvalue_data['name'];
			}
                $attr_option .="<option value='".$attr['attr_value']."'>".$attrval_name_comb."</option>";
            }
        }
		$option['attr'] = $attr_option;
        echo json_encode($option);
    }
	public function ajax_getlowcategory()
    {
        $catid = $this->input->post('catid');
		$subcatid = $this->input->post('subcatid');
        $lowcategorylist = $this->Master_model->getall_lowcategory(array('t1.cat_id' => $catid, 't1.subcat_id' => $subcatid ,'t1.status' => '1'), 'all');
        $lowcategoryoption = '<option value="">-- Select Low Category --</option>';
        if (!empty($lowcategorylist)) {
            foreach ($lowcategorylist as $list) {
                $lowcategoryoption .= "<option value='" . $list['id'] . "'>" . $list['name'] . "</option>";
            }
        }
        echo json_encode($lowcategoryoption);
    }
	public function ajax_getattributevalue(){
        $attrid = $this->input->post('attrid');
        $index = $this->input->post('index');
        $attributedata = $this->Master_model->getall_attribute(array('t1.status'=>'1','t1.id'=>$attrid),'single');
        $attrvalue_option = "<select name='attr_value[$index][]' class='form-control attr_value'>";
        if(!empty($attributedata)){            
            $attributevalue = $attributedata['value'];
            $attributevalue_id = $attributedata['attrvalue_id'];
            $attributearray = json_decode($attributevalue);
            $attributearray_id = json_decode($attributevalue_id);
            if(!empty($attributearray)){
                foreach($attributearray as $key=>$attribute){
                    $attrvalue_option .= "<option value='$attributearray_id[$key]'>$attribute</option>";
                }
            }
        }
        $attrvalue_option .= '</select>'; 
        echo $attrvalue_option;
    }
	public function get_attrvalue(){
		$prod_id=$this->input->post('id');
		$shop_id=$this->input->post('shop_id');
		$attr_value=$this->Master_model->getall_product_detail(array('prod_id'=>$prod_id,'status'=>'1','shop_id'=>$shop_id),'all');
		$attrvalname=array();
		$attrvalname="<option>--Select Attribute--</option>";
		foreach($attr_value as $valuejson){
			$atta_value=json_decode($valuejson['attr_value']);
			if(is_array($atta_value)){ 
			$name_array = $this->getattr_name($atta_value,$this);
			$attrval_name_comb = implode(' X ',$name_array);
			}else{ $attrvalue_data = $this->Master_model->getall_attributevalue(array('status'=>'1','id'=>$atta_value),'single'); 
				$attrval_name_comb = $attrvalue_data['name'];
			}
			$attrvalname .= "<option value='".$valuejson['attr_value']."'>".$attrval_name_comb."</option>";

		}
		echo json_encode($attrvalname);
	}
	public function get_attrdata(){
		$pid = $this->input->post('pid');
		$attrval = $this->input->post('attrval');
        $attrdata = $this->db->get_where('product_detail',array('prod_id' => $pid,'attr_value' => $attrval,'status' => '1'))->row_array();
		//echo PRE;print_r($attrdata);die;
		echo json_encode($attrdata);

	}
	public function getattr_name($array,$e){ 
	
        if(!empty($array)){ 
            $name_array = array();
            foreach($array as $arr){
                $attrvalue_data = $e->Master_model->getall_attributevalue(array('id'=>$arr,'status'=>'1'),'single');
                $name_array[] = $attrvalue_data['name'];
            }
            return $name_array;
        }
    }

	public function ajax_getproduct()
    {
        $catid = $this->input->post('catid');
		$brandid = $this->input->post('brandid');
		$subcatid = $this->input->post('subcatid');
		$lowcatid = $this->input->post('lowcatid');
        $productlist = $this->db->get_where('product',array('cat_id' => $catid,'cat_id' => $catid,'subcat_id' => $subcatid,'lowcat_id' => $lowcatid, /*'brand_id' => $brandid,*/ 'status' => '1'))->result_array();
        $productoption = '<option value="">-- Select Product --</option>';
        if (!empty($productlist)) {
            foreach ($productlist as $list){
                $productoption .= "<option value='" . $list['id'] . "'>" . $list['product_name'] . "</option>";
            }
        }
		echo json_encode($productoption);
	}
	public function get_varients()
	{
		$id = $this->input->post('id');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$run = $this->Inv_model->varients(array('t2.pid'=>$id,'t2.shop_id'=>$shop_id,'t2.status'=>'1'));
		$select = "<option value=''>Select Varient</option>";
		if (is_array($run)) {
			foreach ($run as $val) {

				$select .= "<option value='" . $val['id'] . "'>" . $val['name'] . "</option>";
			
			}
		}
		echo $select;
	}
	public function getmobile()
	{
		$id = $this->input->post('supp_id');
		$run = $this->Inv_model->selectbyquery1('sm_inventory_supplier', "`id`='$id'");
		echo json_encode($run);
	}
	
	public function tempdata()
	{
		$data = $this->input->post();
		$result = $this->Inv_model->inserttemp($data);
		$data['temps'] = $result;
		$this->load->view('adminpanel/inventory/temp_table', $data);
	}
	public function gettempdata()
	{
		$result = $this->Inv_model->gettemp();
		$data['role'] = $this->session->userdata('role');
		$data['temps'] = $result;
		$this->load->view('adminpanel/inventory/temp_table', $data);
	}
	public function get_pcode()
	{
		$id = $this->input->post('id');
		$details = $this->Inv_model->selectbyquery1('sm_product', "`id`='$id'");
		$pcode = $details['pcode'];
		$pro_name = $details['product_name'];
		$arr=array();
		$arr['pcode']=$pcode;
		$arr['pro_name']=$pro_name;
		echo json_encode($arr);
		// print_r($details);die;
	}
	public function get_rate()
	{
		$pid = $this->input->post('id');
		$variant_id = $this->input->post('variant_id');
		$data = $this->Inv_model->selectbyquery1('sm_product_variant', "`pid`='$pid' AND `variant_id`='$variant_id'");
		$mrp = $data['variant_price'];
		echo $mrp;
	}

	public function savepurchase()
	{
		$data = $this->input->post();
		//echo PRE;print_r($data);die;
		$role = $this->session->userdata('role');
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$invoice = $data['invoice'];
		$supplie_id = $data['supplier_id'];
		$insertpurchase=array('shop_id'=>$shop_id,'role'=>$role,'date'=>$data['date'],'invoice'=>$data['invoice'],'time'=>$data['time'],'supplier_id'=>$data['supplier_id'],'mobile'=>$data['mobile'],'transport'=>$data['transport'],'gross_amt'=>$data['gross_amt'],'round'=>$data['round'],'total'=>$data['total']);
		$details = $this->Inv_model->selectbyquery('sm_inventory_purchasetemp',array('role'=>$role,'shop_id'=>$shop_id));
		$sum_qty=$this->db->query("SELECT SUM(`qty`) FROM `sm_inventory_purchasetemp` WHERE `role`='$role' AND `shop_id`='$shop_id'")->row_array();	
		$t_qty=$sum_qty['SUM(`qty`)'];
		
		$trans_chrg=$data['transport']/$t_qty;
		
		$insert =$this->Inv_model->insertbyarray('sm_inventory_purchase', $insertpurchase);
		$purchase_id =$this->db->insert_id();
		if ($insert == true) {
		$pym_data=array('date'=>$data['date'],'supplier_id'=>$data['supplier_id'],'purchase_id'=>$purchase_id,'invoice'=>$data['invoice'],'pym_mode'=>$data['payment_mode'],'cheque_no'=>$data['cheque_no'],'transaction_no'=>$data['transaction_no'],'total'=>$data['total'],'paid'=>$data['paid'],'dues'=>$data['dues'],'shop_id'=>$shop_id,'role'=>$role);
		$insert_pym=$this->db->insert('purchase_payment',$pym_data);
			$i = 0;
			foreach ($details as $rec) {
			$base_price=$rec['rate']+$trans_chrg;
				$records = array(
					'pcode' => $rec['pcode'],
					'shop_id' => $shop_id,
					'product_id' => $rec['product_id'],
					'attr_id' => $rec['attr_id'],
					'attr_value' => $rec['attr_value'],
					'bv' => $rec['bv'],
					'mrp' => $rec['mrp'],
					'rate' => $rec['rate'],
					'base_price' =>$base_price,
					'qty' => $rec['qty'],
					'uom' => $rec['uom'],
					'uqty' => $rec['uqty'],
					'role' => $role,
					'gsttype' => $rec['gsttype'],
					'taxable' => $rec['taxable'],
					'tax' => $rec['tax'],
					'gst' => $rec['gst'],
					'online_price' => $rec['mrp'],
					'store_price' => $rec['mrp'],
					'member_price' => $rec['mrp'],
					'gst' => $rec['gst'],
					'gstvalue' => $rec['gstvalue'],
					'amount' => $rec['amount'],
					'supplier_id' => $insertpurchase['supplier_id'],
					'purchase_id' => $purchase_id
				);
				$prod = $this->db->insert('sm_inventory_purchaseproducts', $records);
				$record_id[$i] = $this->db->insert_id();
				$i++;
			}
		}
		if ($prod == 1){
			$j = 0;
			foreach ($details as $pro) {
				$stock=$this->db->get_where('stock',array('pid'=>$pro['product_id'],'attr_value'=>$pro['attr_value'],'shop_id'=>$pro['shop_id'],'role'=>$pro['role']))->row_array();
				if(!empty($stock)){
					$stock_id=$stock['id'];
				}else{
					$this->db->insert('stock',array('pcode'=>$pro['pcode'],'pid'=>$pro['product_id'],'attr_value'=>$pro['attr_value'],'shop_id'=>$pro['shop_id'],'role'=>$pro['role'],'added_on'=>date('Y-m-d H:m:s')));
					$stock_id=$this->db->insert_id();
				}
			
				$base_price=$pro['rate']+$trans_chrg;
				$ins_stock= array(
					'stock_id'=>$stock_id,
					'batch_no'=>rand(1111,9999).$stock_id,
					'pid' => $pro['product_id'],
					'attr_value' => $pro['attr_value'],
					'stock_type' => 'ADD',
					'quant' => $pro['qty'],
					'bv' => $pro['bv'],
					'mrp' => $pro['mrp'],
					'rate' => $pro['rate'],
					'disc' => $pro['disc'],
					'disc_amt' => $pro['disc_amt'],
					'base_price' => $base_price,
					'tax' => $pro['tax'],
					'gsttype' => $pro['gsttype'],
					'gstrate' => $pro['gst'],
					'gstvalue' => $pro['gstvalue'],
					'taxable' => $pro['taxable'],
					'online_price' => $pro['mrp'],
					'store_price' => $pro['mrp'],
					'member_price' => $pro['mrp'],
					'amount' => $pro['amount'],
					'Remark' => 'Purchase',
					'shop_id' => $shop_id,
					'role' => $role,
					'made_on' => date('Y-m-d h:i:s')
				);
				$upd_stock= array(
					'pid' => $pro['product_id'],
					'attr_value' => $pro['attr_value'],
					'bv' => $pro['bv'],
					'mrp' => $pro['mrp'],
					'disc' => $pro['disc'],
					'rate' => $pro['rate'],
					'base_price' => $base_price,
					'shop_id' => $shop_id,
					'role' => $role
				);
				$j++;
				
				$check_stkdetail=$this->db->get_where('stock_detail',$upd_stock)->row_array();
				if(!empty($check_stkdetail)){
					$qty=$check_stkdetail['quant']+$pro['qty'];
					$run = $this->db->update('stock_detail', array('quant'=>$qty),$upd_stock);
		
				}else{
					$run = $this->db->insert('stock_detail',$ins_stock);
		

					
				}
			}
		}
		if (($prod && $insert) && $run) {

			$this->db->delete("sm_inventory_purchasetemp", array('role'=>$role,'shop_id'=>$shop_id));
			//echo $this->db->last_query();die;
			$this->session->set_flashdata('msg', " Added Successfull");
		} else {
			$this->session->set_flashdata('err_msg', "ERROR");
		}

		redirect('admin/inventory/addpurchase');
	}
	
	public function deletetemp()
	{
		$data = $this->input->post('id');
		$del = $this->db->delete('sm_inventory_purchasetemp', "`id`='$data'");
		if ($del) {
			echo "Deleted Successfully";
		} else {
			echo "Error";
		}
		//$this->load->view('adminpanel/inventory/temp_table',$data);
	}
	public function purchaselist()
	{
		$data['title'] = "Purchase List";
		$data['datatable'] = true;
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['details'] = $this->Inv_model->get_purchase_info(array('t1.shop_id'=>$shop_id,'t1.status'=>'1'));
		$this->template->load('adminpanel/inventory', 'purchaselist', $data);
	}
	public function delete_rec()
	{
		$id = $this->input->post('id');
		$table = $this->input->post('table');
		$run = $this->db->delete($table, "`id`='$id'");
		if ($run == true) {
			$run2 = $this->db->delete('sm_inventory_purchaseproducts', "`purchase_id`='$id'");
			echo "Deleted Successfully";
		} else {
			echo "Error";
		}
	}

	public function get_product()
	{
		$data['title'] = "Product list";
		$s_id = $this->uri->segment(4);
		$data['details'] = $this->Inv_model->get_purchase_product("`purchase_id`='$s_id'");
		$data['datatable'] = true;
		$this->template->load('adminpanel/inventory', 'purproduct_list', $data);
	}
	public function addnewpro(){
		$data=$this->input->post();
		if(empty($data['cat_id']) || empty($data['subcat_id']) || empty($data['lowcat_id']) || empty($data['brand_id'])){
			$this->session->set_flashdata('err_msg', "First Select Category ,Subcategory etc. !");
			redirect($_SERVER['HTTP_REFERER']);
		}
		$ins_pro=$this->db->insert('product',$data);
		$insert_id=$this->db->insert_id();
		if($ins_pro){
			$ins_dlt=$this->db->insert('product_detail',array('prod_id'=>$insert_id,'shop_id'=>$data['shop_id']));
			if($ins_dlt){
				$this->session->set_flashdata('msg', "Product Added Successfull !");
			}else{
				$this->db->delete('product',array('id'=>$insert_id));
				$this->session->set_flashdata('err_msg', "Somthing Went Wrong !");
			}
		}else{
			$this->session->set_flashdata('err_msg', "Product Not Added !");

		}
		redirect($_SERVER['HTTP_REFERER']);
	}

}
