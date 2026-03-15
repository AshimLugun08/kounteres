<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shop extends CI_Controller {
	function __construct(){
		parent::__construct();
        // checklogin();
    }
    public function shoplist(){
        $data['title'] = 'Shop List';
        $data['breadcrumb'] = array('admin/'=>'Dashboard');        
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['userid'] = $this->session->user;
        $data['role']=$this->session->userdata('role');
        $user_id=$this->session->userdata('user');
        if($data['role'] == 1){
            $data['shoplist'] = $this->Shop_model->getall_shopdata(array('t1.status'=>'1'),'all'); 
        }
        else{ 
        $data['shoplist'] = $this->Shop_model->getall_shopdata(array('t1.status'=>'1','id'=>$user_id),'all');
        }
      
        $this->template->load('adminpanel/shop/','viewlist',$data);
    }
     public function unblock_shoplist(){
        $data['title'] = 'Block Shop List';
        $data['breadcrumb'] = array('admin/'=>'Dashboard');        
        $data['datatable'] = true;
        $data['switchery'] = true;
        $data['userid'] = $this->session->user;
        $data['role']=$this->session->userdata('role');
        $user_id=$this->session->userdata('user');
        if($data['role']==1){
            $data['unblockshoplist'] = $this->Shop_model->unblock_getall_shopdata(array('t1.status'=>'0'),'all'); 
        }
        else{ 
            $data['unblockshoplist'] = $this->Shop_model->unblock_getall_shopdata(array('t1.status'=>'0','id'=>$user_id),'all');
        }
       
        $this->template->load('adminpanel/shop/','unblocklist',$data);
    }

    public function addshop(){
        $data['title'] = 'Add Shop';
        $data['select2']=true;
        $data['breadcrumb'] = array('admin/'=>'Dashboard');
        $bank=$this->db->get_where('banks')->result_array();
        if(!empty($bank)){ 
            $bank_option = array(''=>'-- Select Bank --');
            foreach($bank as $b){
                $bank_option[$b['id']] = "$b[name]"; 
            }
        }
        $data['bank_option']=$bank_option;


        $state=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
        if(!empty($state)){ $state_option = array(''=>'-- Select State --');
            foreach($state as $st){
                $state_option[$st['id']] = "$st[name]"; 
            }
        }
        $data['state_option']=$state_option;
        $district_option = array();
        $district_option="-- Select District --";
        $data['distirct_option']=$district_option;
        $data['postoffice_option']=array(''=>'-- Select Post Office --');  
        $this->template->load('adminpanel/shop','add',$data); 
    }
    public function myshop(){
        $data['title'] = 'My Shop';
        $data['select2']=true;
        $data['breadcrumb'] = array('admin/'=>'Dashboard');
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        $this->template->load('adminpanel/shop','add',$data); 
    }
    public function ajax_getdistrict(){
        $state_id=$this->input->post('stateid');
        $alldistrict=$this->Master_model->getall_district(array('state_id'=>$state_id,'type'=>'district','status'=>'1'),'all');
        $district_option = array();
        $district_option ="<option value=''>-- Select District --</option>";
        if(!empty($alldistrict)){ 
            foreach($alldistrict as $district){
                $district_option .="<option value='".$district['id']."'>".$district['name']."</option>";
               }
            }
       
        echo json_encode($district_option);    
    }
    public function ajax_getpincode(){
        $district_id=$this->input->post('districtid');
        $allpincode=$this->Master_model->getall_city(array('district_id'=>$district_id,'type'=>'city','status'=>'1'),'all');
        // echo $this->db->last_query();die;
        $pincode_option = array();
        $pincode_option ="<option value=''>-- Select Postoffice --</option>";
        if(!empty($allpincode)){ 
            foreach($allpincode as $pincode){
                $pincode_option .="<option value='".$pincode['id']."'>".$pincode['name']."</option>";
               }
            }
        echo json_encode($pincode_option);   
    }
    public function ajax_pincodedata(){
        $pincode=$this->input->post('pincode');
        $singledata=$this->Master_model->getall_city(array('pincode'=>$pincode,'type'=>'city','status'=>'1'),'single');
        $postoffice=$this->Master_model->getall_city(array('pincode'=>$pincode,'type'=>'city','status'=>'1'),'all');

        $option=array();
        $option['single']=$singledata;
       
        $postoffice_option = array();
        $postoffice_option ="";
        if(!empty($postoffice)){ 
            foreach($postoffice as $data){
                $postoffice_option .="<option value='".$data['id']."'>".$data['name']."</option>";
               }
            }
            $option['postoffice']= $postoffice_option;
        echo json_encode($option);
        
    }
    public function saveshop(){
        $postdata = $this->input->post();
        $checkpincode=$this->Master_model->getall_city(array('pincode'=>$postdata['pincode'],'district_id'=>$postdata['district_id'],'status'=>'1'),'single');
        if(empty($checkpincode)){
            $this->session->set_flashdata('err_msg',"Address Detail Incorrect !!");
            redirect('admin/shop/shoplist'); 
        }
        //echo PRE;print_r($postdata);die;
        unset($postdata['addshop']);
        if(empty($postdata['name']) || empty($postdata['shop_address']) || empty($postdata['pincode']) || empty( $postdata['postoffice_id']) || empty($postdata['username']) || empty($postdata['password']) || empty($postdata['mobile']) || empty($postdata['email'])){
              $this->session->set_flashdata('err_msg',"Please Fill All The Required Feilds !!");
              redirect('admin/shop/shoplist');    
        }
        $upload_path = './assets/uploads/user/';
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
        if ($_FILES['gst_img']['name'] != '') {
          $upload_camera = upload_file("gst_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['gst_img'] = $upload_camera['path'];
          }
        }
        // print_r($postdata['gst_img']);die;
       
        if ($_FILES['food_license_img']['name'] != '') {
          $upload_camera = upload_file("food_license_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['food_licence_img'] = $upload_camera['path'];
          }
        }

        if ($_FILES['front_aimg']['name'] != '') {
          $upload_camera = upload_file("front_aimg", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['front_aimg'] = $upload_camera['path'];
          }
        }

        if ($_FILES['back_aimg']['name'] != '') {
          $upload_camera = upload_file("back_aimg", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['back_aimg'] = $upload_camera['path'];
          }
        }
    
        if ($_FILES['pan_img']['name'] != '') {
          $upload_camera = upload_file("pan_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['pan_img'] = $upload_camera['path'];
          }
        }

        if ($_FILES['passbook_img']['name'] != '') {
          $upload_camera = upload_file("passbook_img", $upload_path, $allowed_types, time());
          if ($upload_camera != '') {
            $postdata['passbook_img'] = $upload_camera['path'];
          }
        }

        // if ($_FILES['image']['name'] != '') {
        //   $upload_camera = upload_file("image", $upload_path, $allowed_types, time());
        //   if ($upload_camera != '') {
        //     $data['image_path'] = $upload_camera['path'];
        //   }
        // }
        $postdata['licence_no'] = $postdata['license_no'];
        unset($postdata['license_no']);

        $result = $this->Master_model->save_shopdetail($postdata);
        $message = 'New Shop Added'.$postdata['username'];
                $queryies = $this->db->insert('notice',array('role'=>'shop','message'=>$message));
        if($result['status'] == true){
            $this->session->set_flashdata('msg',"$result[msg]");
        }else{
            $this->session->set_flashdata('err_msg',"$result[msg]");
        }
        redirect('admin/shop/addshop');
    }

    public function deleteshop($id){
        $result = $this->Master_model->delete_shop($id);
        if($result){
            $this->session->set_flashdata('msg',"Shop Deleted Successfully !!");
        }else{
            $this->session->set_flashdata('msg',"Please Try Again !!");
        }
        redirect('admin/shop/shoplist');
    }
     public function unblockshop($id){
       $id = $this->uri->segment('4');
        $result = $this->Shop_model->unblock_shop($id);
        if($result){
            $this->session->set_flashdata('msg',"Shop Unblock Successfully !!");
        }else{
            $this->session->set_flashdata('msg',"Please Try Again !!");
        }
        redirect('admin/shop/unblock_shoplist');
    }
    public function viewshop($id=null){
        $data['title'] = 'Shop Detail';
        $data['breadcrumb'] = array('admin/'=>'Dashboard');
        if($id==null){
        $userid= $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        }else{
            $shop_id=$id;
        }

        $data['oneshop'] = $this->Master_model->getall_shopdata(array('t1.id'=>$shop_id,'t1.status'=>'1'),'single');
        // echo PRE;print_r($data);die;
        $this->template->load('adminpanel/shop/','detail',$data);
    }

    public function editshop(){
        $data['userid'] = $this->session->user;
        $bank=$this->db->get_where('banks')->result_array();
        if(!empty($bank)){ $bank_option = array(''=>'-- Select Bank --');
            foreach($bank as $b){
                $bank_option[$b['id']] = "$b[name]"; 
            }
        }
        $data['bank_option']=$bank_option;

        // $location=$this->Master_model->getall_location(array('t1.status'=>'1'),'all');
        // if(!empty($location)){ $location_option = array(''=>'-- Select Location --');
        //     foreach($location as $l){
        //         $location_option[$l['id']] = "$l[name]"; 
        //     }
        // }
        // $data['location_option']=$location_option;


        $state=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
        if(!empty($state)){ $state_option = array(''=>'-- Select State --');
            foreach($state as $st){
                $state_option[$st['id']] = "$st[name]"; 
            }
        }
        $data['state_option']=$state_option;
        $district_option = array();
        $district_option="-- Select District --";
        $data['distirct_option']=$district_option;
        $data['postoffice_option']="-- Select Post Office --";
        if($this->uri->segment('4')){
            $shop_id=$this->uri->segment('4');

        }else{
            $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $data['userid'], 'status' => '1'));
            $shop_id = $shopdetails['id'];
        }
        $data['title'] = 'Edit Shop List';
        $data['breadcrumb'] = array('admin/'=>'Dashboard');   
        //$data['shoplist'] = $this->Master_model->getall_shopdata(array('t1.status'=>'1'),'all');
        $data['oneshop'] = $this->Master_model->getall_shopdata(array('t1.id'=>$shop_id,'t1.status'=>'1'),'single');
        //echo PRE;print_r($data['oneshop']);die;
        $this->template->load('adminpanel/shop/','edit',$data);
    }

    public function updateshop(){
        $postdata = $this->input->post();
        $checkpincode=$this->Master_model->getall_city(array('pincode'=>$postdata['pincode'],'district_id'=>$postdata['district_id'],'status'=>'1'),'single');
        if(empty($checkpincode)){
            $this->session->set_flashdata('err_msg',"Address Detail Incorrect !!");
            redirect('admin/shop/shoplist'); 
        }
        unset($postdata['addshop']);
        if(empty($postdata['name']) || empty($postdata['shop_address']) || empty($postdata['pincode']) ||
         empty($postdata['username']) || empty($postdata['password']) || empty($postdata['mobile']) || empty($postdata['email']) ){
              $this->session->set_flashdata('err_msg',"Please Fill All The Feilds !!");
              redirect('admin/shop/shoplist');
        }
        $editid = $postdata['editid']; 
        unset($postdata['editid']);
        $result = $this->Master_model->update_shopdetail($postdata,$editid);
        
        if($result['status'] == true){
            $this->session->set_flashdata('msg',"$result[msg]");
        }else{
            $this->session->set_flashdata('err_msg',"$result[msg]");
        }
        if($this->session->role=='1'){
        redirect('admin/shop/shoplist');
        }else{
        redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function approve_shop(){
		$id=$this->uri->segment('4');
		$status=$this->db->update('shopdetail',array('block'=>'0'),array('id'=>$id));
        $status2=$this->db->update('users',array('status'=>'1'),array('row_id'=>$id,'refer_table'=>'shopdetail'));
		if($status && $status2){
			$this->session->set_flashdata("msg","Shop Approved Successfully !!");
			redirect('admin/shop/shoplist');
		}else{
			$this->session->set_flashdata("err_msg","Shop Not Approved !!");
		    redirect('admin/shop/shoplist');
		}
	}
	public function block_shop(){
		$id=$this->uri->segment('4');
		$status=$this->db->update('shopdetail',array('block'=>'1'),array('id'=>$id));
        $status2=$this->db->update('users',array('status'=>'0'),array('row_id'=>$id,'refer_table'=>'shopdetail'));
		if($status && $status2){
			$this->session->set_flashdata("msg","Shop blocked Successfully !!");
			redirect('admin/shop/shoplist');
		}else{
			$this->session->set_flashdata("err_msg","Shop Not blocked !!");
		    redirect('admin/shop/shoplist');
		}
	}
    public function ajax_checkshopusername($username = false)
	{
		if ($this->input->post('username')) {
			$username = $this->input->post('username');
		}
		$this->db->where('username', $username);
		$query = $this->db->get('users')->num_rows();
		if ($query==0) {
          echo "true";
		} else {
            echo "false";
		}
	}
    public function ajax_checkshopmobile($mobile = false)
	{
		if ($this->input->post('mobile')) {
			$mobile = $this->input->post('mobile');
		}
		$this->db->where('mobile', $mobile);
		$query = $this->db->get('users')->num_rows();

		if ($query > 0) {
            echo "true";
		} else {
            echo "false";
		}
	}
    public function ajax_checkshopemail($email = false)
	{
		if ($this->input->post('email')) {
			$email = $this->input->post('email');
		}
		$this->db->where('email', $email);
		$query = $this->db->get('users')->num_rows();
		if ($query > 0) {
            echo "true";
		} else {
            echo "false";
		}
	}
    public function directorder()
    {
        $data['title'] = 'Direct Order';
        $data['breadcrumb'] = array('admin/' => 'Dashboard');
        $data['datatable'] = true;
        $data['select2'] = true;
        $role = $this->session->userdata('role');
        $userid = $this->session->user;
        $data['shopdetails'] = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id =  $data['shopdetails']['id'];
        // $sparent_id = $data['shopdetails']['parent_id'];
        $data['product'] = $this->Master_model->getall_productdataup(array('t1.status' => '1'), 'all', '', '', array('t1.id'));
        $result = $this->Shop_model->getdirecttemp(array('t1.role' => $role, 't1.shop_id' => $shop_id));
        $data['directtemp'] = $result;

        // echo PRE;print_r($data);die;
        $this->template->load('adminpanel/shop/', 'directorder', $data);
    }
    public function directtemp()
    {
        $data = $this->input->post();
//         <pre>Array
// (
//     [date] => 2023-02-23
//     [time] => 17:46
//     [shop_id] => 1
//     [cust_mob] => 45645654
//     [cust_name] => ertretyry
//     [cust_id] => 0
//     [cust_email] => 
//     [product_id] => 28
//     [attr_value] => "1"
//     [batch_no] => 5237389
//     [avl_qty] => 100
//     [qty] => 1
//     [mrp] => 56.00
//     [rate] => 
//     [profit] => 0.00
//     [gstrate] => 0.00
//     [tax] => 
//     [total] => 0
//     [gross_amt] => 0.00
//     [round] => 0.00
//     [total_profit] => 0
//     [payment_id] => 
//     [payment_detail] => 
// )
if(!empty($data)){
$Ress=$this->db->get_where('product_detail',array('prod_id'=>$data['product_id']))->row_array();
$data['rate']=$Ress['attr_offerprice'];
$data['profit']=$Ress['attr_discount'];
}

        // echo PRE;print_r($data);die;
        $data['role'] = $this->session->userdata('role');
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $data['shop_id'] = $shopdetails['id'];
        if((empty($data['product_id']) || empty($data['attr_value'])) || empty($data['batch_no'])){
            $result =$this->Shop_model->getdirecttemp(array('t1.role' =>$data['role'],'t1.shop_id' => $data['shop_id']));
         }elseif(!empty($data)){
            $result=$this->Shop_model->insertdirecttemp($data);
         }else{
            $result=array();
         }
        $data['directtemp'] =$result;
        $this->load->view('adminpanel/shop/directtemp', $data);
    }
    public function directorderlist(){
        $data['title'] = "Direct Order List";
        $data['datatable'] = true;
        $userid = $this->session->user;
        $shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
        $shop_id = $shopdetails['id'];
        $data['order'] = $this->Shop_model->getall_directorder(array('t1.shop_id' => $shop_id,'t1.date >='=>'23-02-2023'), 'all');
        $this->template->load('adminpanel/shop/', 'directorderlist', $data);
    }
    public function directorderdetail(){
        $id = $this->uri->segment('4');
        $data['title'] = "Direct Order Detail";
        $data['datatable'] = true;
        $data['orderdetail'] = $this->Shop_model->getall_directorderdetail(array('t1.direct_id' => $id), 'all');
        $this->template->load('adminpanel/shop/', 'directorderdetail', $data);
    }
    public function scanproduct()
    {
        $barcode = $this->input->post('barcode');
        $barcode_data = $this->db->get_where('product_detail', array('barcode' => $barcode))->row_array();
        // echo PRE;print_r($barcode_data);die;
        if ($barcode_data) {
            $return_data=json_encode($barcode_data);
            echo $return_data;
        } else {
            echo "0";
        }
    }
    public function ajax_getstockdetail()
    { 
         $pid = $this->input->post('pid');
         $attr_value = $this->input->post('attr_value');
         $batch_no = $this->input->post('batch_no');
         $shop_id = $this->input->post('shop_id');
          $stock_detail = $this->Purchase_model->getall_stockdetail(array('pid' => $pid, 'quant!=' => '0', 'shop_id' => $shop_id), 'single');
        //   'batch_no' => $batch_no, 
          // echo $this->db->last_query();
          //  $stock_detail = $this->Purchase_model->getall_stockdetail(array('pid' => $pid, 'attr_value' => $attr_value,  'batch_no' => $batch_no, 'quant!=' => '0', 'shop_id' => $shop_id), 'single');
        // echo PRE;print_r($stock_detail);die;
        if ($stock_detail == false) {
            echo "0";
        } else {
            $option = array();
            $option['hsn'] = $stock_detail['hsn'];
            $option['mrp'] = $stock_detail['mrp'];
            $option['store_price'] = $stock_detail['store_price'];
            $option['member_price'] = $stock_detail['member_price'];
            $option['online_price'] = $stock_detail['online_price'];
            $option['gstrate'] = $stock_detail['gstrate'];
            $option['tax'] = $stock_detail['tax'];
            $option['batch_no'] = $stock_detail['batch_no'];
            $option['profit'] = $stock_detail['profit'];
            $option['quant'] = $stock_detail['quant'];
            $option['mfd'] = $stock_detail['mfd'];
            $option['expiry'] = $stock_detail['expiry'];
            echo json_encode($option);
        }
    }
    public function ajax_getstock()
    {
        $pid = $this->input->post('pid');
        $attr_value = $this->input->post('attr_value');
        $shop_id = $this->input->post('shop_id');
        // $stockid=$this->db->get_where('stock',array('pid' => $pid, 'attr_value' => $attr_value, 'shop_id' => $shop_id))->row('id');
         $stockid=$this->db->get_where('stock',array('pid' => $pid, 'shop_id' => $shop_id))->row('id');
        // echo $stockid;
        // $stock = $this->Purchase_model->getall_stockdetail(array('stock_id' => $stockid,'pid' => $pid, 'attr_value' => $attr_value, 'quant >' => '0', 'shop_id' => $shop_id), 'all'); 
        $stock = $this->Purchase_model->getall_stockdetail(array('stock_id' => $stockid,'pid' => $pid,  'quant >' => '0', 'shop_id' => $shop_id), 'all'); 
        // echo $this->db->last_query();die;
        if ($stock == false){
            echo "0";
        } else {
            $option = array();
            $option = '<option value="0">-- Select Batch --</option>';
            foreach($stock as $s){
           
                $option .='<option value="'.$s['batch_no'].'" selected>'.$s['batch_no'].'</option>';
            }
            echo json_encode($option);
        }
    }
    public function savedirectorder()
    {
        $data = $this->input->post();
        $total_profit =$data['total_profit'];
        unset($data['total_profit']);
        //echo PRE;print_r($data);die;
        $role = $this->session->userdata('role');
        $orderno = 'ORDER-' . random_string('numeric', 8);
        // $ord_arr = array('date' => $data['date'], 'time' => $data['time'], 'order_no' => $orderno, 'cust_id' => $data['cust_id'], 'cust_name' => $data['cust_name'], 'cust_mob' => $data['cust_mob'], 'member' => $data['member'], 'member_id' => $data['member_id'], 'gsttype' => 'CGST', 'gross_amt' => $data['gross_amt'], 'round_off' => $data['round'],/*'transport'=>$data['transport'],*/ 'total' => $data['total'], 'role' => $role, 'shop_id' => $data['shop_id'], 'status' => '1');
         $ord_arr = array('date' => $data['date'], 'time' => $data['time'], 'order_no' => $orderno, 'cust_id' => $data['cust_id'], 'cust_name' => $data['cust_name'], 'cust_mob' => $data['cust_mob'],  'gsttype' => 'CGST', 'gross_amt' => $data['gross_amt'], 'round_off' => $data['round'],/*'transport'=>$data['transport'],*/ 'total' => $data['total'], 'role' => $role, 'shop_id' => $data['shop_id'], 'status' => '1');
        $detail_arr = $this->db->get_where('directorder_temp', array('shop_id' => $data['shop_id'], 'role' => $role))->result_array();
        $ins_ord = $this->db->insert('directorder', $ord_arr);
        // echo $this->db->last_query();die;
        $direct_id = $this->db->insert_id();
        if ($ins_ord) {

             $total_mrp = 0;
            foreach ($detail_arr as $arr) {
                $order_detail = array(
                    'direct_id' => $direct_id,
                    'product_id' => $arr['product_id'],
                    'attr_value' => $arr['attr_value'],
                    'qty' => $arr['qty'],
                    'profit' => $arr['profit'],
                    'mrp' => $arr['mrp'],
                    'batch_no' => $arr['batch_no'],
                    'tax' => $arr['tax'],
                    'rate' => $arr['rate'],
                    'gstrate' => $arr['gstrate'],
                    'gstvalue' => $arr['gstvalue'],
                    'taxable' => $arr['taxable'],
                    'amount' => $arr['amount']
                );
                $ins_orddetail = $this->db->insert('directorder_detail', $order_detail);
                if ($ins_orddetail) {
                    $upd_stock = $this->db->query("UPDATE `sm_stock_detail` SET `quant`=`quant`-'$arr[qty]' WHERE `batch_no`='$arr[batch_no]' AND `shop_id`='$data[shop_id]'");
                }
                    $total_mrp += ($arr['qty'] * $arr['mrp']);
            }
            //echo $this->db->last_query();die;
            if ($ins_orddetail) {
                // if ($data['payment_method'] == 'cash') {
                    $ordpay_arr = array('direct_id' => $direct_id, 'total' => $data['total'], 'payment_method' => $data['payment_method'],'payment_id' => $data['payment_id'],'payment_details' => $data['payment_detail'], 'payment_status' => '1');
                    $ins_ordpay = $this->db->insert('directorder_payment', $ordpay_arr);
                    if (!empty($data['member'])) {
                        $mdata = array('member_id' => $data['member_id'], 'member' => $data['member'], 'order_id' => $direct_id,'rv' => '0',  'mrp' => $total_mrp,'price' => $data['total'], 'profit' => $total_profit,'payment_method' => $data['payment_method']);//,'shop_id' => $data['shop_id'],'shop_purchase'=>'1'
                        $d = json_encode($mdata);
                        $curl = curl_init();
                        $base_url = API_URL . '/purchase';
                        curl_setopt_array($curl, array(
                            CURLOPT_URL => $base_url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "POST",
                            CURLOPT_POSTFIELDS => $d,
                            CURLOPT_HTTPHEADER => array(
                                "Cache-Control: no-cache",
                                "Content-Type: application/json"
                            ),
                        ));
                        $response = curl_exec($curl);
                        $err = curl_error($curl);
                        curl_close($curl);
                    }
                    $this->session->set_flashdata('msg', "Success !!");
                    $this->db->delete('directorder_temp', array('shop_id' => $data['shop_id']));
                    redirect('admin/shop/directprint/'.$direct_id);
                // } else if($data['payment_method'] =='online') {
                //     $ordpay_arr = array('direct_id' => $direct_id, 'total' => $data['total'], 'payment_method' => $data['payment_method'], 'payment_status' => '0');
                //     $ins_ordpay = $this->db->insert('directorder_payment', $ordpay_arr);
                //     $direct_paysession = array('cust_name' => $data['cust_name'], 'cust_mob' => $data['cust_mob'],'cust_email' => $data['cust_email'],'member' => $data['member'], 'member_id' => $data['member_id'],'order_id' => $direct_id, 'order_no' => $orderno, 'amount' => $data['total'],'total_profit' => $total_profit,'shop_id' => $data['shop_id']);
                //     $this->session->set_userdata('direct_paysession',$direct_paysession);
                //     $this->db->delete('directorder_temp', array('shop_id' => $data['shop_id']));
                //     redirect('admin/shop/makedirectpayment/');
                // } else {
                //     $ordpay_arr = array('direct_id' => $direct_id, 'total' => $data['total'], 'payment_method' => $data['payment_method'], 'payment_status' => '1');
                //     $ins_ordpay = $this->db->insert('directorder_payment', $ordpay_arr);
                //     if (!empty($data['member'])) {
                //         $mdata = array('member_id' => $data['member_id'], 'member' => $data['member'], 'order_id' => $direct_id, 'bv' => $total_profit, 'price' => $data['total'], 'payment_method' => $data['payment_method'],'shop_id' => $data['shop_id'],'shop_purchase'=>'1');
                //         $d = json_encode($mdata);
                //         $curl = curl_init();
                //         $base_url = API_URL . '/purchase';
                //         curl_setopt_array($curl, array(
                //             CURLOPT_URL => $base_url,
                //             CURLOPT_RETURNTRANSFER => true,
                //             CURLOPT_ENCODING => "",
                //             CURLOPT_MAXREDIRS => 10,
                //             CURLOPT_TIMEOUT => 30,
                //             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                //             CURLOPT_CUSTOMREQUEST => "POST",
                //             CURLOPT_POSTFIELDS => $d,
                //             CURLOPT_HTTPHEADER => array(
                //                 "Cache-Control: no-cache",
                //                 "Content-Type: application/json"
                //             ),
                //         ));
                //         $response = curl_exec($curl);
                //         $err = curl_error($curl);
                //         curl_close($curl);
                //     }
                //     $this->session->set_flashdata('msg', "Success !!");
                //     $this->db->delete('directorder_temp', array('shop_id' => $data['shop_id']));
                //     redirect('admin/shop/directprint/'.$direct_id);
                // }
            } else {
                $this->session->set_flashdata('err_msg', "Something Went Wrong !!");
                $this->db->delete('directorder', array('id' => $direct_id));
                $this->db->delete('directorder_detail', array('direct_id' => $direct_id));
                $this->db->delete('directorder_payment', array('direct_id' => $direct_id));
            }
        } else {
            $this->session->set_flashdata('err_msg', "Please Try Again !!");
            redirect('admin/shop/directorder');
        }
    }
    public function directprint()
    {
        $data['title']="Print Invoice";
        $id = $this->uri->segment('4');
        $data['order_product'] = $this->Shop_model->getall_directorderdetail(array('t1.direct_id' => $id), 'all');
        $data['order'] = $this->Shop_model->getall_directorder(array('t1.id' => $id), 'single');
        $data['order_id'] = $id;
        // echo PRE;print_r($data);
			$this->load->view('includes/top-section', $data);
        $this->load->view('adminpanel/shop/directprint', $data);
    }
    public function deletetemp()
	{
		$id = $this->input->post('id');
		$table = $this->input->post('table');
		$delete = $this->db->delete($table, array('id' => $id));
		if ($delete) {
			echo "1";
		} else {
			echo "0";
		}
	}
    public function checktemqty()
	{
		$pid = $this->input->post('pid');
		$attr = $this->input->post('attr');
		$batch_no = $this->input->post('batch_no');
		$shop_id = $this->input->post('shop_id');
		$avl_qty = $this->input->post('avl_qty');

        $checkqty=$this->db->get_where('directorder_temp',array('product_id'=>$pid,'attr_value'=>$attr,'batch_no'=>$batch_no,'shop_id'=>$shop_id,'qty'=>$avl_qty));
         if($checkqty){
             echo $checkqty->num_rows();
         }else{
             echo '';
         }
	}
    
}