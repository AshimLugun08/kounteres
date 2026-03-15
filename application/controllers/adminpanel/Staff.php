<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Staff extends CI_controller
{
	public function __construct()
	{
		parent::__construct();
		// checklogin();
		$this->load->model('Staff_model');
	}

	public function add_staff()
	{
		$data['title'] = "Add Delivery Boy";
		$data['statelist']=$this->Master_model->getall_state(array('type'=>'state','status'=>'1'),'all');
		$data['districtlist']=$this->Master_model->getall_district(array('type'=>'district','status'=>'1'),'all');
		$data['desg'] = $this->Inv_model->getdata('designation');
		$this->template->load('adminpanel/staff', 'add_staff', $data);
	}

	public function add_staff_op(){
		$data = $this->input->post();
        $upload_path = './assets/uploads/staff/';   
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if($_FILES['upload_aadhaar_front']['name'] !=''){  
        $upload_aadhaar_front = upload_file("upload_aadhaar_front", $upload_path, $allowed_types, time());
        if ($upload_aadhaar_front !='') {
          $data['upload_aadhaar_front'] = $upload_aadhaar_front['path'];
        }
      }
     
       if($_FILES['upload_aadhaar_back']['name'] !=''){
        $upload_aadhaar_back = upload_file("upload_aadhaar_back", $upload_path, $allowed_types, time());
        if ($upload_aadhaar_back !='') {
          $data['upload_aadhaar_back'] = $upload_aadhaar_back['path'];
        }
      }
      if($_FILES['upload_licence']['name'] !=''){
        $upload_licence = upload_file("upload_licence", $upload_path, $allowed_types, time());
        if ($upload_licence !='') {
          $data['upload_licence'] = $upload_licence['path'];
              }
            }
      if($_FILES['picture']['name'] !=''){
        $picture = upload_file("picture", $upload_path, $allowed_types, time());
        if ($picture !='') {
          $data['picture'] = $picture['path'];
              }
            }
      if($_FILES['upload_vechicle_card']['name'] !=''){
        $upload_vechicle_card = upload_file("upload_vechicle_card", $upload_path, $allowed_types, time());
        if ($upload_vechicle_card !='') {
          $data['upload_vechicle_card'] = $upload_vechicle_card['path'];
              }
            }

		$userid = $this->session->userdata('user');
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));

		$shop_id = $shopdetails['id'];
		$data['shop_id'] = $shop_id;
		unset($data['addstaff']);
			$run = $this->db->insert('staff', $data);
			 $insertid = $this->db->insert_id();
     
    $password = $data['password'];
    $role=3;
    $salt = random_string('alnum', 16);
    $data['salt'] = $salt;
    $date = date('Y-m-d H:i:s');
    $enc_password = md5($password . SITE_SALT . $salt);
 $userInsertData = array(
                    'username' => $data['name'], 'mobile' => $data['mobile'], 'name' => $data['name'], 'email' => $data['email'],
                    'password' => $enc_password, 'vp' => $password, 'role' => $role, 'salt' => $salt, 'refer_table' => 'staff', 'row_id' => $insertid, 'created_on' => $date, 'status' => '1');
                     $finalstatus = $this->db->insert('users', $userInsertData);
      $notice = $this->db->insert('notice',array('shop_id'=>$data['shop_id'],'role'=>'deliveryboy','message'=>'New Delivery Boy Added'));
		
		if($run == true && $finalstatus == true && $notice == true){
			$this->session->set_flashdata('msg', "Staff Added Successfully");
		} else {
			$this->session->set_flashdata('err_msg', "Error");
		}
		redirect('/admin/staff/stafflist');
	}
  public function approve_shop(){
		$id=$this->uri->segment('4');
		$status=$this->db->update('staff',array('block'=>'0'),array('id'=>$id));
		if($status){
			$this->session->set_flashdata("msg","Delivery boy Block Successfully !!");
			redirect('/admin/staff/stafflist');
		}else{
			$this->session->set_flashdata("err_msg","Delivery boy Not block Approved !!");
		    redirect('/admin/staff/stafflist');
		}
	}
	public function block_shop(){
		$id=$this->uri->segment('4');
		$status=$this->db->update('staff',array('block'=>'1'),array('id'=>$id));
		if($status){
			$this->session->set_flashdata("msg","Delivery boy active Successfully !!");
			redirect('/admin/staff/stafflist');
		}else{
			$this->session->set_flashdata("err_msg","staff Not active !!");
		    redirect('/admin/staff/stafflist');
		}
	}
	public function unblock_staff()
	{
		$data['datatable'] = true;
		$data['title'] = "Unblock Staff List";
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id =	 $shopdetails['id'];
		$data['details'] = $this->Staff_model->staff_details(array('t1.shop_id' => $shop_id,'t1.status'=>'0'));
		$this->template->load('adminpanel/staff', 'unblock_list', $data);
		
	}
	public function stafflist()
	{
		$data['datatable'] = true;
		$data['title'] = "Delivery Boy List";
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['details'] = $this->Staff_model->staff_details(array('t1.shop_id' => $shop_id,'t1.status'=>'1'));
		$this->template->load('adminpanel/staff', 'staff_list', $data);
		
	}

	public function edit_staff()
	{
		$data['title'] = "Edit Delivery Boy";
		$id = $this->uri->segment(4);
		$data['desg'] = $this->Inv_model->getdata('designation');
		$data['record'] = $this->Inv_model->selectbyquery1('staff', "`id`='$id'");
		$this->template->load('adminpanel/staff', 'edit_staff', $data);
		//echo PRE;print_r($record);die;	
	}
	public function update_staff(){
		$id = $this->uri->segment(4);
		$data = $this->input->post();
		unset($data['update_staff']);
     $upload_path = './assets/uploads/staff/';   
        $allowed_types = 'gif|jpg|jpeg|png|pdf|GIF|JPG|JPEG|PNG|PDF';
      if($_FILES['upload_aadhaar_front']['name'] !=''){  
        $upload_aadhaar_front = upload_file("upload_aadhaar_front", $upload_path, $allowed_types, time());
        if ($upload_aadhaar_front !='') {
          $data['upload_aadhaar_front'] = $upload_aadhaar_front['path'];
        }
      }
     
       if($_FILES['upload_aadhaar_back']['name'] !=''){
        $upload_aadhaar_back = upload_file("upload_aadhaar_back", $upload_path, $allowed_types, time());
        if ($upload_aadhaar_back !='') {
          $data['upload_aadhaar_back'] = $upload_aadhaar_back['path'];
        }
      }
      if($_FILES['upload_licence']['name'] !=''){
        $upload_licence = upload_file("upload_licence", $upload_path, $allowed_types, time());
        if ($upload_licence !='') {
          $data['upload_licence'] = $upload_licence['path'];
              }
            }
      if($_FILES['picture']['name'] !=''){
        $picture = upload_file("picture", $upload_path, $allowed_types, time());
        if ($picture !='') {
          $data['picture'] = $picture['path'];
              }
            }
      if($_FILES['upload_vechicle_card']['name'] !=''){
        $upload_vechicle_card = upload_file("upload_vechicle_card", $upload_path, $allowed_types, time());
        if ($upload_vechicle_card !='') {
          $data['upload_vechicle_card'] = $upload_vechicle_card['path'];
              }
            }
			$upload = $this->Inv_model->update('staff', $data, "`id`=$id");
		if ($upload == true) {
			$this->session->set_flashdata('msg', "Updated Successfully");
		} else {
			$this->session->set_flashdata('err_msg', "ERROR");
		}
		redirect('admin/staff/stafflist');
	}
	public function delete_staffstatus()
    {
        $postdata = $this->input->post();
        if (!empty($postdata)) {
            $status = $this->Staff_model->delete_staffstatus($postdata);
            echo $status;
        } else {
            echo false;
        }
    }

	public function delete_rec()
	{
		$id = $this->input->post('id');
		$delete = $this->db->delete('staff', "`id`='$id'");
		if ($delete) {
			echo "Deleted Successfully";
		} else {
			echo "Error";
		}
	}
	 public function deletestaff($id){
	 	  $id = $this->uri->segment('4');
        $result = $this->Staff_model->delete_staff($id);
        if($result){
            $this->session->set_flashdata('msg',"Shop Deleted Successfully !!");
        }else{
            $this->session->set_flashdata('msg',"Please Try Again !!");
        }
        redirect('admin/staff/stafflist');
    }
     public function unblockstaff($id){
       $id = $this->uri->segment('4');
        $result = $this->Staff_model->unblock_staff($id);
        if($result){
            $this->session->set_flashdata('msg',"Shop Unblock Successfully !!");
        }else{
            $this->session->set_flashdata('msg',"Please Try Again !!");
        }
        redirect('admin/staff/unblock_staff');
    }
	public function pay_staff()
	{
		$data['title'] = "Salary Pay Staff";
		$id = $this->uri->segment(4);
		$this->template->load('adminpanel/staff', 'pay_staff', $data);
	}
	public function checkvalidation($mobile = false)
	{
		if ($this->input->post('mobile')) {
			$mobile = $this->input->post('mobile');
		}
		$count = strlen($mobile);
		$this->db->where('mobile', $mobile);
		$query = $this->db->get('staff')->num_rows();

		if ($query > 0 || $count!=10) {
			echo "true";
		} else {
			echo "false";

		}
	}

	public function chkemail($email = false)
	{
		if ($this->input->post('email')) {
			$email = $this->input->post('email');
		}
		$this->db->where('email', $email);
		$query = $this->db->get('staff')->num_rows();

		if ($query > 0) {
			echo "true";

		} else {
			echo "false";

		}
	}
	public function chkaadhar($aadhar = false)
	{
		if ($this->input->post('aadhar')) {
			$aadhar = $this->input->post('aadhar');
		}
		$count = strlen($aadhar);

		$this->db->where('aadhar', $aadhar);
		$query = $this->db->get('staff')->num_rows();


		if ($query >0 || $count != 12) {
			echo "true";

		} else {
			echo "false";

		}
	}
	public function checkbank($bank_ac = false)
	{
		if ($this->input->post('bank_ac')) {
			$bank_ac = $this->input->post('bank_ac');
		}
		$count = strlen($bank_ac);

		$this->db->where('bank_ac', $bank_ac);
		$query = $this->db->get('staff')->num_rows();


		if ($query >0 || $count >= 16) {
			echo "true";

		} else {
			echo "false";

		}
	}
}
