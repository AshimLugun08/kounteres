<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
	}
	public function dashboard()
	{
		if ($this->session->userdata('role') != 1) {
			redirect('login');
		}

		$this->load->view('admin/dashboard');
	}

	public function index()
	{
		// unset($this->session);
		checklogin();
		$userid = $this->session->user;
		$shopdetails = $this->Master_model->getshopdetail(array('md5(id)' => $userid, 'status' => '1'));
		$shop_id = $shopdetails['id'];
		$data['shopID'] = $shopdetails['id'];
		$role = $this->session->role;
		if ($role == 3) {
			$data['title'] = "Home";
			$query = $this->db->get_where('delivery', array('delivery_status' => 0, 'delivery_id' => $shop_id))->result_array();
			$data['total_delivery'] = count($query);
			$this->template->load('adminpanel/report', 'delivery_dashboard', $data);
		} elseif ($role == 1) {
			$data['title'] = "Home";
			$this->template->load('adminpanel/report', 'dashboard', $data);
		} else {
			$data['title'] = "Home";

			$this->template->load('adminpanel/report', 'dashboard_saller', $data);
		}
	}

	public function sidebar()
	{
		checklogin();
		//validateurl_withrole('1');
		$data['title'] = "Sidebar Entry";
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		$data['datatable'] = true;
		$parent_sidebar = $this->Account_model->getsidebar(array('parent' => '0'), 'all');
		$data['parent_sidebar'] = $parent_sidebar;
		$this->template->load('pages/sidebar', 'add', $data);
	}

	public function savesidebar()
	{
		//checklogin();
		$postdata = $this->input->post();
		$status = $this->Account_model->savesidebar($postdata);
		if ($status) {
			$this->session->set_flashdata("msg", "Added Successfully !!");
			redirect('admin/sidebar/');
		} else {
			$this->session->set_flashdata("err_msg", "Try Again !!");
			redirect('admin/sidebar/');
		}
	}

	public function edit_sidebar($edit_id)
	{
		//checklogin();
		//validateurl_withrole('1');
		$data['title'] = "Edit Sidebar Entry";
		$data['breadcrumb'] = array('admin/' => 'Dashboard');
		$data['datatable'] = true;
		$parent_sidebar = $this->Account_model->getsidebar(array('parent' => '0'), 'all');
		$data['parent_sidebar'] = $parent_sidebar;
		$one_sidebar = $this->Account_model->getsidebar(array('id' => $edit_id), 'single');
		$data['one_sidebar'] = $one_sidebar;
		$this->template->load('pages/sidebar', 'edit', $data);
	}

	public function updatesidebar()
	{
		$postdata = $this->input->post();
		$status = $this->Account_model->update_sidebar($postdata);
		if ($status) {
			$this->session->set_flashdata("msg", "Updated Successfully !!");
			redirect('admin/sidebar/');
		} else {
			$this->session->set_flashdata("err_msg", "Try Again !!");
			redirect('admin/sidebar/');
		}
	}

	public function delete_sidebar($delete_id)
	{

		$status = $this->Account_model->deletesidebar($delete_id);
		if ($status) {
			$this->session->set_flashdata("msg", "Deleted Successfully !!");
			redirect('admin/sidebar/');
		} else {
			$this->session->set_flashdata("err_msg", "Try Again !!");
			redirect('admin/sidebar/');
		}
	}
	public function ajax_sidebar()
	{
		$dupid = $this->input->post('dupid');
		$sidebardata = $this->Account_model->getsidebar(array('status' => '1', 'id' => $dupid), 'single');
		if (!empty($sidebardata)) {
			if (!empty($sidebardata['role_id'])) {
				$sidebardata['role_id'] = str_replace(',', '|', str_replace("\"", '', $sidebardata['role_id']));
			}
			echo json_encode($sidebardata);
		} else {
			echo false;
		}
	}

	public function save_shop()
	{
		$postdata = $this->input->post();
		$checkpincode = $this->Master_model->getall_city(array('pincode' => $postdata['pincode'], 'district_id' => $postdata['district_id'], 'status' => '1'), 'single');
		if (empty($checkpincode)) {
			$this->session->set_flashdata('err_msg', "Address Detail Incorrect !!");
			redirect('vendor/register');
		}
		// echo PRE;print_r($postdata);die;
		// unset($postdata['addshop']);
		if (empty($postdata['name']) || empty($postdata['shop_address']) || empty($postdata['pincode']) || empty($postdata['username']) || empty($postdata['password']) || empty($postdata['mobile']) || empty($postdata['email'])) {
			$this->session->set_flashdata('err_msg', "Please Fill All The Required Feilds !!");
			redirect('vendor/register');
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
		// print_r($result);die;
		$message = 'New Shop Added' . $postdata['username'];
		$queryies = $this->db->insert('notice', array('role' => 'shop', 'message' => $message));
		if ($result['status'] == true) {
			$this->session->set_flashdata('msg', "$result[msg]");
		} else {
			$this->session->set_flashdata('err_msg', "$result[msg]");
		}
		redirect('adminpanel/');
	}

	public function getOrderList()
	{
		$parent_id = $this->input->post('parent_id');
		$array = $this->Account_model->getOrderList($parent_id);
		echo json_encode($array);
	}
	public function form()
	{
		$data['title'] = "Form";
		$this->template->load("pages", "form", $data);
	}

	public function upload()
	{
		$this->load->helper('upload');
		$result = upload_file("image", "./assets/uploads/", "jpg|png|jpeg", "image");
		$src = $result['path'];
		$this->load->helper('tinify');
		tinifyresizeimage("." . $src, 400, 400, "cover");
		print_r($src);
	}

	public function vendor_register()
	{
		$data['title'] = "Vendor Register";
		$data['body_class'] = "login-page";
		$bank = $this->db->get_where('banks')->result_array();
		if (!empty($bank)) {
			$bank_option = array('' => '-- Select Bank --');
			foreach ($bank as $b) {
				$bank_option[$b['id']] = "$b[name]";
			}
		}
		$data['bank_option'] = $bank_option;


		$state = $this->Master_model->getall_state(array('type' => 'state', 'status' => '1'), 'all');
		if (!empty($state)) {
			$state_option = array('' => '-- Select State --');
			foreach ($state as $st) {
				$state_option[$st['id']] = "$st[name]";
			}
		}
		$data['state_option'] = $state_option;
		$district_option = array();
		$district_option = "-- Select District --";
		$data['distirct_option'] = $district_option;
		$data['postoffice_option'] = array('' => '-- Select Post Office --');
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/vendor_register');
	}

	public function alldata($token = '')
	{
		$this->load->library('alldata');
		$this->alldata->viewall($token);
	}

	public function gettable()
	{
		$this->load->library('alldata');
		$this->alldata->gettable();
	}

	public function updatedata()
	{
		$this->load->library('alldata');
		$this->alldata->updatedata();
	}
	/********************* Admin Login Part **********************/
	public function login()
	{
		loginredirect('admin');
		$data = array("user", "name", "role", "raw");
		$this->session->unset_userdata($data);
		$this->session->unset_userdata("username");
		$data['title'] = "Login";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/login');
	}

	// public function forgotpassword(){
	// 	$this->session->unset_userdata("username");
	// 	$data['title']="Forgot Password";
	// 	$data['body_class']="login-page";
	// 	$this->load->view('includes/top-section',$data);
	// 	$this->load->view('pages/forgotpassword');
	// }

	// public function enterotp(){
	// 	if($this->session->userdata('username')===NULL){redirect('login/');}
	// 	$data['title']="Enter OTP";
	// 	$data['body_class']="login-page";
	// 	$this->load->view('includes/top-section',$data);
	// 	$this->load->view('pages/enterotp');
	// }

	// public function resetpassword(){
	// 	if($this->session->username===NULL){redirect('login/');}
	// 	$data['title']="Reset Password";
	// 	$data['body_class']="login-page";
	// 	$this->load->view('includes/top-section',$data);
	// 	$this->load->view('pages/resetpassword');
	// }

	public function logout()
	{
		if ($this->session->user !== NULL) {
			$data = array("user", "name", "role", "raw");
			$this->session->unset_userdata($data);
		}
		redirect('/adminpanel');
	}

	public function validatelogin()
	{
		$data = $this->input->post();
		unset($data['login']);
		$result = $this->Account_model->login($data);
		// print_r($result);die;
		if ($result['verify'] === true) {
			$this->startsession($result);

			loginredirect('adminpanel');
		} else {

			$this->session->set_flashdata('logerr', $result['verify']);
			redirect('adminpanel/');
		}
	}
	public function startsession($result)
	{
		$data['user'] = md5($result['id']);
		$data['raw'] = $result['id'];
		$data['name'] = $result['name'];
		$data['role'] = $result['role'];

		$shopdetail = $this->db->get_where('shopdetail', array('id' => $result['row_id']))->row_array();
		$data['shop_session'] = array('id' => $shopdetail['id'], 'name' => $shopdetail['name']);
		// [shop_session] => Array
		// (
		//     [id] => 1
		//     [name] => Little Chilies
		// )
		// print_r($data);die;
		$this->session->set_userdata($data);
	}

	// public function validateUser(){
	// 	if($this->input->post('forgotpassword')!==NULL){
	// 		$username=$this->input->post('username');
	// 		$result=$this->Account_model->createotp($username);
	// 		if($result['status']===true){
	// 			$otp=$result['otp'];
	// 			$verification_msg="$otp is your One Time Password to Reset password . This OTP is valid for 15 minutes.";
	// 			$smsdata=array("mobile"=>$result['mobile'],"message"=>$verification_msg);
	// 			//send_sms($smsdata);
	// 			$this->session->set_userdata("username",$username);
	// 			redirect('enterotp/'.$otp);
	// 		}
	// 		else{
	// 			$this->session->set_flashdata("logerr","Username not valid!");
	// 			redirect('forgotpassword/');
	// 		}
	// 	}
	// 	else{
	// 		redirect('adminpanel/');
	// 	}
	// }

	// public function validateOTP(){
	// 	if($this->session->username===NULL){redirect('login/');}
	// 	if($this->input->post('submitotp')!==NULL){
	// 		$data['otp']=$this->input->post('otp');
	// 		$data['username']=$this->session->username;
	// 		$result=$this->Account_model->verifyotp($data);
	// 		if($result['verify']===true){
	// 			redirect('resetpassword/');
	// 		}
	// 		else{
	// 			$this->session->set_flashdata("logerr",$result['verify']);
	// 			redirect('enterotp/');
	// 		}
	// 	}
	// 	redirect('login/');
	// }

	public function skipreset()
	{
		if ($this->session->username !== NULL) {
			$username = $this->session->username;
			$this->session->unset_userdata("username");
			$result = $this->Account_model->getuser(array("username" => $username));
			$this->startsession($result);
			redirect('/');
		}
		redirect("login/");
	}

	public function changepassword()
	{
		if ($this->session->username !== NULL) {
			$password = $this->input->post('password');
			$username = $this->session->userdata("username");
			$where['username'] = $username;
			$result = $this->Account_model->changepassword($password, $where);
		}
		redirect('login/');
	}
	public function createadmin()
	{
		$data['title'] = "Create Admin";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/createadmin');
	}

	public function insertadmin()
	{
		if ($this->input->post('createadmin') !== NULL) {
			$data = $this->input->post();
			unset($data['createadmin']);
			$this->Account_model->createadmin($data);
		}
		redirect('login/');
	}
	/********************* Admin Login Part End **********************/
	/********************* All Data ******************************/
	// public function alldata($token=''){
	// 	$this->load->library('alldata');
	// 	$this->alldata->viewall($token);
	// }
	
	// public function gettable(){
	// 	$this->load->library('alldata');
	// 	$this->alldata->gettable();
	// }
	
	// public function updatedata(){
	// 	$this->load->library('alldata');
	// 	$this->alldata->updatedata();
	// }
	/********************* All Data End ******************************/
	public function distictlistbyid()
	{
		$state_id = $this->input->post('state_id');
		// print_r($state_id);die;
		$result = $this->Account_model->getdistrictnames($state_id);
		$html = "<option value='' selected>Select District </option>";
		if (is_array($result)) {
			$i = 0;
			foreach ($result as $val) {
				$i++;
				// print_r($student['student_id']);die;
				$html .= "<option value='$val[id]'>$val[name]</option>";
			}
		}
		echo $html;
	}

	public function privacypolicy()
	{

		$data['title'] = "Privacy policy";
		$data['datatable'] = true;
		$data['breadcrumb'] = array('home' => 'Dashboard');
		$this->load->view('pages/privacypolicy');
	}
	public function termandservices()
	{

		$data['title'] = "Terms and Services";
		$data['datatable'] = true;
		$data['breadcrumb'] = array('home' => 'Dashboard');
		$this->load->view('pages/termandservices');
	}



	// Vendor list
	public function vendors()
	{
		$data['vendors'] = $this->Admin_model->get_vendors();
		$this->load->view('admin/vendors/manage_vendors', $data);
	}

	// Approve vendor
	public function approve_vendor($id)
	{
		$this->Admin_model->approve_vendor($id);
		redirect('admin/vendors');
	}

	// Delete vendor
	public function delete_vendor($id)
	{
		$this->Admin_model->delete_vendor($id);
		redirect('admin/vendors');
	}
}
